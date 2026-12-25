<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameAttempt;
use App\Models\GameQuestion;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GamePracticeController extends Controller
{
    public function guruGames(Request $request): View
    {
        $this->ensureGuru();

        $classes = $this->availableClasses();
        $selectedClassId = $this->resolveSelectedClassId($request, $classes);

        $games = Game::query()
            ->when($selectedClassId, fn($q) => $q->where('school_class_id', $selectedClassId))
            ->with(['schoolClass', 'questions', 'attempts.user'])
            ->orderByDesc('id')
            ->get();

        $selectedGameId = (int) $request->input('game_id', 0);
        $activeGame = $games->firstWhere('id', $selectedGameId) ?? $games->first();

        $editMode = (bool) $request->boolean('edit_questions', false);
        $showQuestionForm = $activeGame && $activeGame->isInteractive() && (!$activeGame->is_finished || $editMode);

        $students = $this->studentsForClass($selectedClassId);
        $attempts = GameAttempt::query()
            ->when($selectedClassId, function ($q) use ($selectedClassId, $students) {
                $ids = $students->pluck('id')->all();
                $q->where(function ($sub) use ($selectedClassId, $ids) {
                    $sub->where('school_class_id', $selectedClassId);
                    if (!empty($ids)) {
                        $sub->orWhereIn('user_id', $ids);
                    }
                });
            })
            ->with(['user', 'game'])
            ->orderByDesc('submitted_at')
            ->get();

        $activeGameAttempts = $activeGame
            ? $attempts->where('game_id', $activeGame->id)->values()
            : collect();

        $rekapMurid = $students->map(function (User $student) use ($attempts) {
            $userAttempts = $attempts->where('user_id', $student->id);
            $totalPoints = (int) $userAttempts->sum('score');
            $totalMax = (int) $userAttempts->sum('max_score');
            $count = $userAttempts->count();
            $avgScore = $count > 0 ? round($userAttempts->avg('score'), 1) : 0;
            $totalExits = (int) $userAttempts->sum('exit_count');

            return [
                'student' => $student,
                'attempts_count' => $count,
                'total_points' => $totalPoints,
                'total_max' => $totalMax,
                'avg_score' => $avgScore,
                'total_exits' => $totalExits,
            ];
        })->sortByDesc('total_points')->values();

        return view('guru.games', [
            'classes' => $classes,
            'selectedClassId' => $selectedClassId,
            'games' => $games,
            'activeGame' => $activeGame,
            'showQuestionForm' => $showQuestionForm,
            'activeGameAttempts' => $activeGameAttempts,
            'rekapMurid' => $rekapMurid,
            'recentAttempts' => $attempts->take(25),
        ]);
    }

    public function muridGames(Request $request): View
    {
        $user = $request->user();
        $classes = $this->availableClasses();
        $selectedClassId = $this->resolveSelectedClassId($request, $classes);

        $games = Game::query()
            ->when($selectedClassId, fn($q) => $q->where('school_class_id', $selectedClassId))
            ->with(['questions'])
            ->orderByDesc('id')
            ->get();

        $selectedGameId = (int) $request->input('game_id', 0);
        $activeGame = $selectedGameId > 0 ? $games->firstWhere('id', $selectedGameId) : null;

        $myAttempts = GameAttempt::query()
            ->where('user_id', $user->id)
            ->when($selectedClassId, function ($q) use ($selectedClassId, $games) {
                $gameIds = $games->pluck('id')->all();
                $q->where(function ($sub) use ($selectedClassId, $gameIds) {
                    $sub->where('school_class_id', $selectedClassId);
                    if (!empty($gameIds)) {
                        $sub->orWhereIn('game_id', $gameIds);
                    }
                });
            })
            ->with('game')
            ->orderByDesc('submitted_at')
            ->get();

        $accumulatedPoints = (int) $myAttempts->sum('score');
        $totalAttemptsCount = $myAttempts->count();
        $avgScore = $totalAttemptsCount > 0 ? round($myAttempts->avg('score'), 1) : 0;

        $lastAttemptResult = null;
        if ($request->session()->has('last_game_attempt_id')) {
            $lastAttemptResult = GameAttempt::with('game')->find((int) $request->session()->get('last_game_attempt_id'));
        }

        return view('murid.games', [
            'classes' => $classes,
            'selectedClassId' => $selectedClassId,
            'games' => $games,
            'activeGame' => $activeGame,
            'myAttempts' => $myAttempts,
            'accumulatedPoints' => $accumulatedPoints,
            'totalAttemptsCount' => $totalAttemptsCount,
            'avgScore' => $avgScore,
            'lastAttemptResult' => $lastAttemptResult,
        ]);
    }

    public function storeGame(Request $request): RedirectResponse
    {
        $this->ensureGuru();

        $validated = $request->validate([
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'title' => ['required', 'string', 'max:200'],
            'mode' => ['required', 'in:interactive_quiz,external_link'],
            'description' => ['nullable', 'string', 'max:2000'],
            'game_url' => ['nullable', 'url', 'max:500', 'required_if:mode,external_link'],
            'points_per_question' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'has_timer' => ['nullable', 'boolean'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
        ]);

        $hasTimer = $request->boolean('has_timer');
        $durationMinutes = $hasTimer ? max(1, (int) ($validated['duration_minutes'] ?? 10)) : null;

        $game = Game::create([
            'school_class_id' => (int) $validated['school_class_id'],
            'created_by' => (int) $request->user()->id,
            'title' => trim($validated['title']),
            'mode' => $validated['mode'],
            'description' => $validated['description'] ?? null,
            'game_url' => $validated['mode'] === 'external_link' ? ($validated['game_url'] ?? null) : null,
            'points_per_question' => (int) ($validated['points_per_question'] ?? 10),
            'is_finished' => false,
            'has_timer' => $hasTimer,
            'duration_minutes' => $durationMinutes,
        ]);

        return redirect()->route('guru.games', [
            'class_id' => $game->school_class_id,
            'game_id' => $game->id,
            'edit_questions' => 1,
        ])->with('status', 'Games "' . $game->title . '" dibuat. Tambahkan soal lalu klik Selesai di paling bawah jika sudah rampung.');
    }

    public function finishGame(Request $request, Game $game): RedirectResponse
    {
        $this->ensureGuru();

        $game->update(['is_finished' => true]);

        return redirect()->route('guru.games', [
            'class_id' => $game->school_class_id,
            'game_id' => $game->id,
        ])->with('status', 'Penyusunan soal untuk "' . $game->title . '" ditandai Selesai.');
    }

    public function reopenGame(Request $request, Game $game): RedirectResponse
    {
        $this->ensureGuru();

        $game->update(['is_finished' => false]);

        return redirect()->route('guru.games', [
            'class_id' => $game->school_class_id,
            'game_id' => $game->id,
            'edit_questions' => 1,
        ])->with('status', 'Penyusunan soal "' . $game->title . '" dibuka kembali.');
    }

    public function destroyGame(Request $request, Game $game): RedirectResponse
    {
        $this->ensureGuru();

        $classId = $game->school_class_id;

        foreach ($game->questions as $question) {
            if ($question->question_image && Storage::disk('public')->exists($question->question_image)) {
                Storage::disk('public')->delete($question->question_image);
            }
        }

        $game->delete();

        return redirect()->route('guru.games', [
            'class_id' => $classId,
        ])->with('status', 'Games berhasil dihapus.');
    }

    public function storeQuestion(Request $request, Game $game): RedirectResponse
    {
        $this->ensureGuru();

        if (!$game->isInteractive()) {
            return back()->withErrors([
                'question_text' => 'Paket ber-mode Link Eksternal tidak menggunakan bank soal bernilai di dalam Games.',
            ]);
        }

        $validated = $request->validate([
            'question_type' => ['required', 'in:multiple_choice,essay'],
            'question_text' => ['nullable', 'string', 'max:3000'],
            'question_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'option_a' => ['nullable', 'string', 'max:1000'],
            'option_b' => ['nullable', 'string', 'max:1000'],
            'option_c' => ['nullable', 'string', 'max:1000'],
            'option_d' => ['nullable', 'string', 'max:1000'],
            'correct_mc' => ['nullable', 'in:A,B,C,D'],
            'correct_essay' => ['nullable', 'string', 'max:2000'],
            'points' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        if (blank($validated['question_text'] ?? null) && !$request->hasFile('question_image')) {
            return back()->withErrors([
                'question_text' => 'Isi kalimat soal atau unggah foto soal terlebih dahulu.',
            ])->withInput();
        }

        $imagePath = $request->hasFile('question_image')
            ? $request->file('question_image')->store('games/questions', 'public')
            : null;

        $options = null;
        $correctAnswer = null;

        if ($validated['question_type'] === 'multiple_choice') {
            $options = [
                'A' => trim((string) ($validated['option_a'] ?? '')),
                'B' => trim((string) ($validated['option_b'] ?? '')),
                'C' => trim((string) ($validated['option_c'] ?? '')),
                'D' => trim((string) ($validated['option_d'] ?? '')),
            ];
            $correctAnswer = $validated['correct_mc'] ?? 'A';
        } else {
            $correctAnswer = trim((string) ($validated['correct_essay'] ?? ''));
        }

        GameQuestion::create([
            'game_id' => $game->id,
            'question_text' => filled($validated['question_text'] ?? null) ? trim($validated['question_text']) : null,
            'question_image' => $imagePath,
            'question_type' => $validated['question_type'],
            'options' => $options,
            'correct_answer' => $correctAnswer,
            'points' => !empty($validated['points']) ? (int) $validated['points'] : null,
        ]);

        return redirect()->route('guru.games', [
            'class_id' => $game->school_class_id,
            'game_id' => $game->id,
            'edit_questions' => 1,
        ])->with('status', 'Soal berhasil ditambahkan ke "' . $game->title . '".');
    }

    public function destroyQuestion(Request $request, GameQuestion $question): RedirectResponse
    {
        $this->ensureGuru();

        $game = $question->game;
        if ($question->question_image && Storage::disk('public')->exists($question->question_image)) {
            Storage::disk('public')->delete($question->question_image);
        }

        $question->delete();

        return redirect()->route('guru.games', [
            'class_id' => $game->school_class_id,
            'game_id' => $game->id,
            'edit_questions' => 1,
        ])->with('status', 'Soal berhasil dihapus.');
    }

    public function submitAttempt(Request $request, Game $game): RedirectResponse
    {
        $user = $request->user();

        if (!$game->isInteractive()) {
            return back()->withErrors([
                'answers' => 'Games ini menggunakan tautan eksternal tanpa penilaian otomatis di dalam Games.',
            ]);
        }

        $questions = $game->questions;
        if ($questions->isEmpty()) {
            return back()->withErrors([
                'answers' => 'Belum ada soal pada games ini.',
            ]);
        }

        $submittedAnswers = $request->input('answers', []);
        $exitCount = max(0, (int) $request->input('exit_count', 0));
        $antiCheatLog = trim((string) $request->input('anti_cheat_log', ''));

        $score = 0;
        $maxScore = 0;
        $correctCount = 0;
        $savedAnswers = [];

        foreach ($questions as $q) {
            $qPoints = $q->effectivePoints();
            $maxScore += $qPoints;

            $rawAns = $submittedAnswers[$q->id] ?? '';
            $ansStr = is_string($rawAns) ? trim($rawAns) : '';
            $savedAnswers[$q->id] = $ansStr;

            $isCorrect = false;
            if ($q->question_type === 'multiple_choice') {
                $isCorrect = strtoupper($ansStr) === strtoupper((string) $q->correct_answer);
            } else {
                $keyAns = strtolower(trim((string) $q->correct_answer));
                $stuAns = strtolower($ansStr);
                if ($keyAns !== '' && $stuAns !== '') {
                    $isCorrect = ($stuAns === $keyAns) || str_contains($stuAns, $keyAns);
                }
            }

            if ($isCorrect) {
                $score += $qPoints;
                $correctCount++;
            }
        }

        $attempt = GameAttempt::create([
            'game_id' => $game->id,
            'user_id' => $user->id,
            'school_class_id' => $game->school_class_id ?? ($user->school_class_id ?? null),
            'answers' => $savedAnswers,
            'correct_count' => $correctCount,
            'total_questions' => $questions->count(),
            'score' => $score,
            'max_score' => $maxScore,
            'exit_count' => $exitCount,
            'anti_cheat_log' => $antiCheatLog !== '' ? $antiCheatLog : null,
            'submitted_at' => now(),
        ]);

        $request->session()->put('last_game_attempt_id', $attempt->id);

        $exitNote = $exitCount > 0 ? " (Tercatat {$exitCount}x keluar/pindah halaman)" : '';

        return redirect()->route('murid.games', [
            'class_id' => $game->school_class_id,
            'game_id' => $game->id,
        ])->with('status', "Selesai! Nilai kamu di \"{$game->title}\": {$score} dari {$maxScore} poin ({$correctCount}/{$questions->count()} benar){$exitNote}.");
    }

    private function ensureGuru(): void
    {
        if ((auth()->user()->role ?? '') !== 'guru') {
            abort(403, 'Akses khusus guru.');
        }
    }

    private function availableClasses()
    {
        if (!Schema::hasTable('school_classes')) {
            return collect();
        }

        return SchoolClass::query()->orderBy('name')->get();
    }

    private function studentsForClass(?int $classId)
    {
        $query = User::query()->where('role', 'murid')->orderBy('name');

        if ($classId && Schema::hasColumn('users', 'school_class_id')) {
            $query->where('school_class_id', $classId);
        }

        return $query->get();
    }

    private function resolveSelectedClassId(Request $request, $classes): ?int
    {
        $requested = (int) $request->input('class_id', 0);
        if ($requested > 0 && $classes->contains('id', $requested)) {
            $request->session()->put('selected_class_id', $requested);
            return $requested;
        }

        $sessionClass = (int) $request->session()->get('selected_class_id', 0);
        if ($sessionClass > 0 && $classes->contains('id', $sessionClass)) {
            return $sessionClass;
        }

        $userClass = (int) ($request->user()->school_class_id ?? 0);
        if ($userClass > 0 && $classes->contains('id', $userClass)) {
            return $userClass;
        }

        return $classes->first()?->id ? (int) $classes->first()->id : null;
    }
}