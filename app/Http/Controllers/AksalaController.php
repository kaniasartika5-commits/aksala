<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Chapter;
use App\Models\LearningGame;
use App\Models\LearningMaterial;
use App\Models\MaterialComment;
use App\Models\Meeting;
use App\Models\SchoolClass;
use App\Models\StudentVoice;
use App\Models\Submission;
use App\Models\TeachingJournal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AksalaController extends Controller
{
    private function ensureGuru(): void
    {
        abort_unless(auth()->user()->role === 'guru', 403);
    }

    private function ensureMurid(): void
    {
        abort_unless(auth()->user()->role === 'murid', 403);
    }

    private function availableClassesForUser(User $user)
    {
        if ($user->role === 'guru') {
            return SchoolClass::with('students')
                ->where('teacher_id', $user->id)
                ->orderBy('name')
                ->get();
        }

        return $user->classes()->with('teacher')->orderBy('name')->get();
    }

    private function activeClassId(User $user): ?int
    {
        $classes = $this->availableClassesForUser($user);
        $sessionId = session('active_class_id_' . $user->id);

        if ($sessionId && $classes->contains('id', (int) $sessionId)) {
            return (int) $sessionId;
        }

        return $classes->first()?->id;
    }

    private function extractAcademicYear(string $className): string
    {
        if (preg_match('/\((\d{4}\/\d{4})\)/', $className, $matches)) {
            return $matches[1];
        }

        return 'Tanpa Tahun Ajaran';
    }

    private function cleanClassLabelForStudent(string $className): string
    {
        return trim((string) preg_replace('/\s*\(\d{4}\/\d{4}\)\s*$/', '', $className));
    }

    public function pickClass(Request $request)
    {
        $user = auth()->user();
        $classes = $this->availableClassesForUser($user);
        $activeClassId = $this->activeClassId($user);

        if ($user->role === 'murid') {
            $muridClasses = $classes->map(function ($cls) {
                $cls->display_name = $this->cleanClassLabelForStudent($cls->name);
                return $cls;
            });

            return view('pilih-kelas', [
                'user' => $user,
                'classes' => $muridClasses,
                'activeClassId' => $activeClassId,
                'academicYears' => collect(),
                'selectedYear' => null,
                'filteredClasses' => $muridClasses,
            ]);
        }

        $groupedByYear = $classes->map(function ($cls) {
            $cls->academic_year = $this->extractAcademicYear($cls->name);
            return $cls;
        })->groupBy('academic_year');

        $academicYears = $groupedByYear->keys()->sortDesc()->values();

        $selectedYear = $request->input('academic_year');
        if (!$selectedYear && $activeClassId) {
            $activeClass = $classes->firstWhere('id', $activeClassId);
            if ($activeClass) {
                $selectedYear = $this->extractAcademicYear($activeClass->name);
            }
        }
        if (!$selectedYear || !$academicYears->contains($selectedYear)) {
            $selectedYear = $academicYears->first();
        }

        $filteredClasses = $selectedYear
            ? ($groupedByYear->get($selectedYear) ?? collect())
            : collect();

        return view('pilih-kelas', [
            'user' => $user,
            'classes' => $classes,
            'activeClassId' => $activeClassId,
            'academicYears' => $academicYears,
            'selectedYear' => $selectedYear,
            'filteredClasses' => $filteredClasses,
        ]);
    }

    public function selectClass(Request $request)
    {
        $user = auth()->user();
        $classes = $this->availableClassesForUser($user);

        $data = $request->validate([
            'school_class_id' => ['required', 'integer'],
        ]);

        $chosen = $classes->firstWhere('id', (int) $data['school_class_id']);
        abort_unless($chosen, 403);

        session(['active_class_id_' . $user->id => $chosen->id]);
        $user->update(['school_class_id' => $chosen->id]);

        return redirect()->route('dashboard');
    }

    public function homeDashboard()
    {
        $user = auth()->user();
        $classes = $this->availableClassesForUser($user);

        if (!session()->has('active_class_id_' . $user->id) && $classes->count() > 1) {
            return redirect()->route('class.pick');
        }

        $activeId = $this->activeClassId($user);
        $activeClass = $classes->firstWhere('id', $activeId);

        if ($activeClass && $user->role === 'murid') {
            $activeClass->name = $this->cleanClassLabelForStudent($activeClass->name);
        }

        return view('dashboard', [
            'user' => $user,
            'activeClass' => $activeClass,
            'totalClasses' => $classes->count(),
        ]);
    }

    // ==================== GURU: ACADEMIC MANAGEMENT ====================
    public function guruAcademic(Request $request)
    {
        $this->ensureGuru();
        $user = auth()->user();

        $classes = $this->availableClassesForUser($user);
        $selectedClassId = $request->input('class_id') ?? $this->activeClassId($user);

        if ($selectedClassId && $classes->contains('id', (int) $selectedClassId)) {
            session(['active_class_id_' . $user->id => (int) $selectedClassId]);
        }

        $students = $selectedClassId
            ? User::where('role', 'murid')
                ->whereHas('classes', fn($c) => $c->where('school_classes.id', $selectedClassId))
                ->with(['submissions.meeting.chapter', 'classes'])
                ->orderBy('name')
                ->get()
            : collect();

        $sessions = $selectedClassId
            ? AttendanceSession::with('records')
                ->where('school_class_id', $selectedClassId)
                ->orderBy('meeting_number')
                ->get()
            : collect();

        $chapters = $selectedClassId
            ? Chapter::with(['schoolClass', 'meetings.submissions.user'])
                ->where('school_class_id', $selectedClassId)
                ->orderBy('id')
                ->get()
            : collect();

        $submissions = $selectedClassId
            ? Submission::with(['meeting.chapter.schoolClass', 'user'])
                ->whereHas('user.classes', fn($c) => $c->where('school_classes.id', $selectedClassId))
                ->latest()
                ->get()
            : collect();

        $selectedClassId = (int) (session('active_class_id') ?? request('class_id') ?? 0);
        $lastSession = \App\Models\AttendanceSession::query()
            ->where('school_class_id', $selectedClassId)
            ->orderByDesc('meeting_number')
            ->first();
            
        $nextMeeting = $lastSession ? ((int) $lastSession->meeting_number + 1) : 1;
        $minSessionDate = $lastSession
            ? \Illuminate\Support\Carbon::parse($lastSession->session_date)->addDay()->toDateString()
            : now()->toDateString();

        return view('guru.academic', compact(
            'classes', 'selectedClassId', 'students', 'sessions', 'chapters', 'submissions'
        ));
    }

    public function saveAttendanceSession(Request $request)
    {
        $this->ensureGuru();

        $classId = (int) ($request->input('school_class_id') ?? $request->input('class_id'));
        $lastSession = \App\Models\AttendanceSession::query()
            ->where('school_class_id', $classId)
            ->orderByDesc('meeting_number')
            ->first();
            
        $expectedMeeting = $lastSession ? ((int) $lastSession->meeting_number + 1) : 1;
        $sessionDate = \Illuminate\Support\Carbon::parse(
            $request->input('session_date', now()->toDateString())
        )->toDateString();
            
        if ($lastSession) {
            $lastDate = \Illuminate\Support\Carbon::parse($lastSession->session_date)->toDateString();
            if ($sessionDate <= $lastDate) {
                return back()
                    ->withErrors([
                        'session_date' => "Tanggal pertemuan ke-{$expectedMeeting} harus lebih besar dari pertemuan ke-{$lastSession->meeting_number} ({$lastDate}).",
                    ])
                    ->withInput();
            }
        }
                        
        $exists = \App\Models\AttendanceSession::query()
            ->where('school_class_id', $classId)
            ->where('meeting_number', $expectedMeeting)
            ->exists();
                
        if ($exists) {
            return back()
                ->withErrors([
                    'meeting_number' => "Pertemuan ke-{$expectedMeeting} sudah tercatat.",
                ])
                ->withInput();
        }

        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'meeting_number' => ['required', 'integer', 'min:1', 'max:200'],
            'session_date' => ['required', 'date'],
            'topic' => ['nullable', 'string', 'max:255'],
            'statuses' => ['nullable', 'array'],
            'statuses.*' => ['in:hadir,izin,sakit,alfa'],
        ]);

        $session = AttendanceSession::updateOrCreate(
            [
                'school_class_id' => $data['school_class_id'],
                'meeting_number' => $data['meeting_number'],
            ],
            [
                'session_date' => $data['session_date'],
                'topic' => $data['topic'] ?? null,
            ]
        );

        foreach ($data['statuses'] ?? [] as $userId => $status) {
            AttendanceRecord::updateOrCreate(
                [
                    'attendance_session_id' => $session->id,
                    'user_id' => $userId,
                ],
                ['status' => $status]
            );
        }

        return back()->with('status', 'Absensi pertemuan ' . $data['meeting_number'] . ' (' . $data['session_date'] . ') berhasil disimpan.');
    }

    public function exportAttendanceCsv(Request $request): StreamedResponse
    {
        $this->ensureGuru();

        $classId = $request->input('class_id');
        $class = $classId ? SchoolClass::find($classId) : SchoolClass::where('teacher_id', auth()->id())->first();

        $students = $class
            ? User::where('role', 'murid')
                ->whereHas('classes', fn($c) => $c->where('school_classes.id', $class->id))
                ->orderBy('name')
                ->get()
            : collect();

        $sessions = $class
            ? AttendanceSession::with('records')
                ->where('school_class_id', $class->id)
                ->orderBy('session_date')
                ->orderBy('meeting_number')
                ->get()
            : collect();

        $allRecords = $sessions->flatMap(fn($s) => $s->records);
        $filename = 'rekap-absensi-' . ($class ? str($class->name)->slug() : 'kelas') . '-' . now()->format('Y-m-d') . '.xls';

        return response()->streamDownload(function () use ($students, $sessions, $allRecords, $class) {
            $classTitle = e(strtoupper($class->name ?? 'KELAS'));

            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head><meta charset="UTF-8"><style>';
            echo 'table { border-collapse: collapse; font-family: Calibri, Arial, sans-serif; font-size: 11pt; }';
            echo 'th, td { border: 1px solid #94a3b8; padding: 6px 10px; }';
            echo 'th { background-color: #fef3c7; font-weight: bold; text-align: center; }';
            echo '.section-title { background-color: #d97706; color: #ffffff; font-weight: bold; text-align: left; }';
            echo '.num { text-align: center; }';
            echo '</style></head><body>';

            echo '<table>';
            echo '<tr><th colspan="9" class="section-title">REKAP ABSENSI PER MURID - ' . $classTitle . '</th></tr>';
            echo '<tr>';
            echo '<th>No</th><th>NIS</th><th>Nama Murid</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alfa</th><th>Total Tercatat</th><th>% Hadir</th>';
            echo '</tr>';

            foreach ($students as $i => $student) {
                $recs = $allRecords->where('user_id', $student->id);
                $h = $recs->where('status', 'hadir')->count();
                $iz = $recs->where('status', 'izin')->count();
                $s = $recs->where('status', 'sakit')->count();
                $a = $recs->where('status', 'alfa')->count();
                $tot = $recs->count();
                $pct = $tot > 0 ? round(($h / $tot) * 100, 1) . '%' : '-';

                echo '<tr>';
                echo '<td class="num">' . ($i + 1) . '</td>';
                echo '<td>' . e((string) $student->nis) . '</td>';
                echo '<td>' . e($student->name) . '</td>';
                echo '<td class="num">' . $h . '</td>';
                echo '<td class="num">' . $iz . '</td>';
                echo '<td class="num">' . $s . '</td>';
                echo '<td class="num">' . $a . '</td>';
                echo '<td class="num">' . $tot . '</td>';
                echo '<td class="num"><strong>' . e($pct) . '</strong></td>';
                echo '</tr>';
            }

            echo '<tr><td colspan="9" style="border:none;"></td></tr>';

            echo '<tr><th colspan="8" class="section-title">REKAP KEHADIRAN PER TANGGAL / PERTEMUAN</th></tr>';
            echo '<tr>';
            echo '<th>Tanggal</th><th>Pertemuan Ke-</th><th>Topik</th><th>Jumlah Hadir</th><th>Jumlah Izin</th><th>Jumlah Sakit</th><th>Jumlah Alfa</th><th>Total Tercatat</th>';
            echo '</tr>';

            foreach ($sessions as $ses) {
                $sRecs = $ses->records;
                $h = $sRecs->where('status', 'hadir')->count();
                $iz = $sRecs->where('status', 'izin')->count();
                $s = $sRecs->where('status', 'sakit')->count();
                $a = $sRecs->where('status', 'alfa')->count();
                $tot = $sRecs->count();

                echo '<tr>';
                echo '<td class="num">' . e((string) $ses->session_date) . '</td>';
                echo '<td class="num">' . e((string) $ses->meeting_number) . '</td>';
                echo '<td>' . e($ses->topic ?: '-') . '</td>';
                echo '<td class="num">' . $h . '</td>';
                echo '<td class="num">' . $iz . '</td>';
                echo '<td class="num">' . $s . '</td>';
                echo '<td class="num">' . $a . '</td>';
                echo '<td class="num">' . $tot . '</td>';
                echo '</tr>';
            }

            echo '</table></body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    public function storeMeeting(Request $request)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'chapter_title' => ['required', 'string', 'max:255'],
            'meeting_number' => ['required', 'integer', 'min:1', 'max:200'],
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['nullable', 'date'],
            'material_summary' => ['nullable', 'string'],
            'material_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,mp4,mov,avi,webm', 'max:51200'],
            'video_link' => ['nullable', 'url', 'max:255'],
            'assignment_prompt' => ['nullable', 'string'],
        ]);

        $chapter = Chapter::firstOrCreate(
            [
                'school_class_id' => $data['school_class_id'],
                'title' => $data['chapter_title'],
            ]
        );

        $filePath = $request->hasFile('material_file')
            ? $request->file('material_file')->store('assignments', 'public')
            : null;

        Meeting::create([
            'chapter_id' => $chapter->id,
            'meeting_number' => $data['meeting_number'],
            'title' => $data['title'],
            'due_date' => $data['due_date'] ?? null,
            'material_summary' => $data['material_summary'] ?? null,
            'material_file' => $filePath,
            'video_link' => $data['video_link'] ?? null,
            'assignment_prompt' => $data['assignment_prompt'] ?? null,
        ]);

        return back()->with('status', 'Tugas & materi pertemuan berhasil ditambahkan.');
    }

    public function updateMeeting(Request $request, Meeting $meeting)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'meeting_number' => ['required', 'integer', 'min:1', 'max:200'],
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['nullable', 'date'],
            'assignment_prompt' => ['nullable', 'string'],
            'material_summary' => ['nullable', 'string'],
            'material_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,mp4,mov,avi,webm', 'max:51200'],
            'video_link' => ['nullable', 'url', 'max:255'],
        ]);

        if ($request->hasFile('material_file')) {
            if ($meeting->material_file) {
                Storage::disk('public')->delete($meeting->material_file);
            }
            $data['material_file'] = $request->file('material_file')->store('assignments', 'public');
        } else {
            unset($data['material_file']);
        }

        $meeting->update($data);

        return back()->with('status', 'Detail tugas pertemuan ' . $meeting->meeting_number . ' berhasil diperbarui.');
    }

    public function deleteMeetingFile(Meeting $meeting)
    {
        $this->ensureGuru();

        if ($meeting->material_file) {
            Storage::disk('public')->delete($meeting->material_file);
            $meeting->update(['material_file' => null]);
        }

        return back()->with('status', 'File/video lampiran tugas pertemuan ' . $meeting->meeting_number . ' berhasil dihapus.');
    }

    public function destroyMeeting(Meeting $meeting)
    {
        $this->ensureGuru();

        if ($meeting->material_file) {
            Storage::disk('public')->delete($meeting->material_file);
        }

        foreach ($meeting->submissions as $sub) {
            if ($sub->submission_file) {
                Storage::disk('public')->delete($sub->submission_file);
            }
        }

        $judul = $meeting->title;
        $meeting->delete();

        return back()->with('status', 'Tugas "' . $judul . '" berhasil dihapus.');
    }

    public function gradeSubmission(Request $request, Submission $submission)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string'],
        ]);

        $submission->update($data);

        return back()->with('status', 'Nilai dan umpan balik untuk murid berhasil disimpan/diperbarui.');
    }

    public function exportGradesCsv(Request $request): StreamedResponse
    {
        $this->ensureGuru();

        $classId = $request->input('class_id');
        $class = $classId ? SchoolClass::find($classId) : SchoolClass::where('teacher_id', auth()->id())->first();

        $students = $class
            ? User::where('role', 'murid')
                ->whereHas('classes', fn($c) => $c->where('school_classes.id', $class->id))
                ->with(['submissions.meeting', 'classes'])
                ->orderBy('name')
                ->get()
            : collect();

        $meetings = $class
            ? Meeting::whereHas('chapter', fn($c) => $c->where('school_class_id', $class->id))
                ->orderBy('meeting_number')
                ->orderBy('id')
                ->get()
            : collect();

        $filename = 'rekap-nilai-' . ($class ? str($class->name)->slug() : 'kelas') . '-' . now()->format('Y-m-d') . '.xls';

        return response()->streamDownload(function () use ($students, $meetings, $class) {
            $classTitle = e(strtoupper($class->name ?? 'KELAS'));
            $colCount = 6 + $meetings->count();

            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head><meta charset="UTF-8"><style>';
            echo 'table { border-collapse: collapse; font-family: Calibri, Arial, sans-serif; font-size: 11pt; }';
            echo 'th, td { border: 1px solid #94a3b8; padding: 6px 10px; }';
            echo 'th { background-color: #fef3c7; font-weight: bold; text-align: center; }';
            echo '.section-title { background-color: #d97706; color: #ffffff; font-weight: bold; text-align: left; }';
            echo '.num { text-align: center; }';
            echo '</style></head><body>';

            echo '<table>';
            echo '<tr><th colspan="' . $colCount . '" class="section-title">REKAP NILAI TUGAS - ' . $classTitle . '</th></tr>';
            echo '<tr>';
            echo '<th>No</th><th>NIS</th><th>Nama Murid</th><th>Kelas</th>';
            foreach ($meetings as $m) {
                echo '<th>Pert. ' . e((string) $m->meeting_number) . '</th>';
            }
            echo '<th>Rata-Rata</th><th>% Ketuntasan Tugas</th>';
            echo '</tr>';

            $totalMeetings = $meetings->count();

            foreach ($students as $i => $student) {
                echo '<tr>';
                echo '<td class="num">' . ($i + 1) . '</td>';
                echo '<td>' . e((string) $student->nis) . '</td>';
                echo '<td>' . e($student->name) . '</td>';
                echo '<td>' . e($class->name ?? '-') . '</td>';

                $scores = [];
                $submittedCount = 0;
                foreach ($meetings as $m) {
                    $sub = $student->submissions->firstWhere('meeting_id', $m->id);
                    if ($sub) {
                        $submittedCount++;
                    }
                    if ($sub && !is_null($sub->score)) {
                        $val = (float) $sub->score;
                        $scores[] = $val;
                        echo '<td class="num">' . $val . '</td>';
                    } else {
                        echo '<td class="num">-</td>';
                    }
                }

                $avg = count($scores) ? round(array_sum($scores) / count($scores), 1) : '-';
                $pct = $totalMeetings > 0 ? round(($submittedCount / $totalMeetings) * 100, 1) . '%' : '-';

                echo '<td class="num"><strong>' . e((string) $avg) . '</strong></td>';
                echo '<td class="num"><strong>' . e($pct) . '</strong></td>';
                echo '</tr>';
            }

            echo '</table></body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    // ==================== GURU: LEARNING CENTER ====================
    public function guruLearning(Request $request)
    {
        $this->ensureGuru();
        $user = auth()->user();

        $classes = $this->availableClassesForUser($user);
        $selectedClassId = $request->input('class_id') ?? $this->activeClassId($user);

        $chapters = $selectedClassId
            ? Chapter::with(['schoolClass', 'materials.comments.user'])
                ->where('school_class_id', $selectedClassId)
                ->orderBy('id')
                ->get()
            : collect();

        return view('guru.learning', compact('classes', 'selectedClassId', 'chapters'));
    }

    public function storeMaterial(Request $request)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'chapter_title' => ['required', 'string', 'max:255'],
            'chapter_description' => ['nullable', 'string'],
            'subchapter_title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'attachment_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,mp4,mov,avi,webm', 'max:51200'],
            'media_link' => ['nullable', 'url', 'max:255'],
        ]);

        $chapter = Chapter::firstOrCreate(
            [
                'school_class_id' => $data['school_class_id'],
                'title' => $data['chapter_title'],
            ],
            ['description' => $data['chapter_description'] ?? null]
        );

        $attachmentPath = $request->hasFile('attachment_file')
            ? $request->file('attachment_file')->store('learning-center', 'public')
            : null;

        LearningMaterial::create([
            'chapter_id' => $chapter->id,
            'subchapter_title' => $data['subchapter_title'],
            'content' => $data['content'] ?? null,
            'attachment_file' => $attachmentPath,
            'media_link' => $data['media_link'] ?? null,
        ]);

        return back()->with('status', 'Bab & subbab materi di Learning Center berhasil ditambahkan.');
    }

    public function updateMaterial(Request $request, LearningMaterial $material)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'chapter_title' => ['nullable', 'string', 'max:255'],
            'subchapter_title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'attachment_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,mp4,mov,avi,webm', 'max:51200'],
            'media_link' => ['nullable', 'url', 'max:255'],
        ]);

        if (!empty($data['chapter_title']) && $material->chapter) {
            $material->chapter->update(['title' => $data['chapter_title']]);
        }

        $payload = [
            'subchapter_title' => $data['subchapter_title'],
            'content' => $data['content'] ?? null,
            'media_link' => $data['media_link'] ?? null,
        ];

        if ($request->hasFile('attachment_file')) {
            if ($material->attachment_file) {
                Storage::disk('public')->delete($material->attachment_file);
            }
            $payload['attachment_file'] = $request->file('attachment_file')->store('learning-center', 'public');
        }

        $material->update($payload);

        return back()->with('status', 'Subbab materi "' . $material->subchapter_title . '" berhasil diperbarui.');
    }

    public function deleteMaterialFile(LearningMaterial $material)
    {
        $this->ensureGuru();

        if ($material->attachment_file) {
            Storage::disk('public')->delete($material->attachment_file);
            $material->update(['attachment_file' => null]);
        }

        return back()->with('status', 'File/video lampiran pada subbab "' . $material->subchapter_title . '" berhasil dihapus.');
    }

    public function destroyMaterial(LearningMaterial $material)
    {
        $this->ensureGuru();

        if ($material->attachment_file) {
            Storage::disk('public')->delete($material->attachment_file);
        }

        $judul = $material->subchapter_title;
        $material->delete();

        return back()->with('status', 'Subbab materi "' . $judul . '" berhasil dihapus.');
    }

    public function destroyChapter(Chapter $chapter)
    {
        $this->ensureGuru();

        $chapter->load('materials', 'meetings.submissions');

        foreach ($chapter->materials as $mat) {
            if ($mat->attachment_file) {
                Storage::disk('public')->delete($mat->attachment_file);
            }
        }

        foreach ($chapter->meetings as $mt) {
            if ($mt->material_file) {
                Storage::disk('public')->delete($mt->material_file);
            }
            foreach ($mt->submissions as $sub) {
                if ($sub->submission_file) {
                    Storage::disk('public')->delete($sub->submission_file);
                }
            }
        }

        $judul = $chapter->title;
        $chapter->delete();

        return back()->with('status', 'Bab "' . $judul . '" beserta seluruh subbab dan isinya berhasil dihapus.');
    }

    public function replyMaterialComment(Request $request, MaterialComment $comment)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'teacher_reply' => ['required', 'string'],
        ]);

        $comment->update($data);

        return back()->with('status', 'Balasan privat ke murid berhasil dikirim.');
    }

    // ==================== GURU: STUDENT VOICE ====================
    public function guruVoice(Request $request)
    {
        $this->ensureGuru();
        $user = auth()->user();

        $classes = $this->availableClassesForUser($user);
        $selectedClassId = $request->input('class_id') ?? $this->activeClassId($user);

        $voices = $selectedClassId
            ? StudentVoice::with(['user', 'schoolClass'])
                ->where('school_class_id', $selectedClassId)
                ->latest()
                ->get()
            : collect();

        return view('guru.voice', compact('classes', 'selectedClassId', 'voices'));
    }

    public function storeGuruClassVoice(Request $request)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string'],
            'attachment_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,mp4,mov,avi,webm', 'max:51200'],
        ], [
            'message.required_without' => 'Isi pesan/catatan atau unggah foto/video/file terlebih dahulu.',
        ]);

        $request->validate([
            'message' => ['required_without:attachment_file', 'nullable', 'string'],
            'attachment_file' => ['required_without:message', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png,mp4,mov,avi,webm', 'max:51200'],
        ]);

        $class = SchoolClass::where('teacher_id', auth()->id())->findOrFail($data['school_class_id']);

        $filePath = $request->hasFile('attachment_file')
            ? $request->file('attachment_file')->store('student-voice', 'public')
            : null;

        StudentVoice::create([
            'school_class_id' => $class->id,
            'user_id' => auth()->id(),
            'visibility' => 'class',
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'] ?? '',
            'attachment_file' => $filePath,
        ]);

        return back()->with('status', 'Kiriman forum kelas dari guru berhasil dipublikasikan.');
    }

    public function replyStudentVoice(Request $request, StudentVoice $voice)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'teacher_reply' => ['required', 'string'],
        ]);

        $voice->update($data);

        return back()->with('status', 'Tanggapan pada Student Voice berhasil disimpan.');
    }

    // ==================== GURU: PROGRESS TRACKING, JURNAL GURU, & GAMES ====================
    public function guruProgress(Request $request)
    {
        $this->ensureGuru();
        $user = auth()->user();

        $classes = $this->availableClassesForUser($user);
        $selectedClassId = $request->input('class_id') ?? $this->activeClassId($user);

        $students = $selectedClassId
            ? User::where('role', 'murid')
                ->whereHas('classes', fn($c) => $c->where('school_classes.id', $selectedClassId))
                ->with(['submissions', 'classes'])
                ->orderBy('name')
                ->get()
            : collect();

        $allStudents = User::where('role', 'murid')->with('classes')->orderBy('name')->get();

        $totalMeetings = $selectedClassId
            ? Meeting::whereHas('chapter', fn($c) => $c->where('school_class_id', $selectedClassId))->count()
            : 0;

        $materialComplaints = $selectedClassId
            ? MaterialComment::with(['user', 'material.chapter'])
                ->whereHas('material.chapter', fn($c) => $c->where('school_class_id', $selectedClassId))
                ->latest()
                ->get()
            : collect();

        $assignmentNotes = $selectedClassId
            ? Submission::with(['user', 'meeting.chapter'])
                ->whereNotNull('notes')
                ->where('notes', '!=', '')
                ->whereHas('user.classes', fn($c) => $c->where('school_classes.id', $selectedClassId))
                ->latest()
                ->get()
            : collect();

        $journals = TeachingJournal::with('schoolClass')
            ->where('user_id', $user->id)
            ->orderByDesc('journal_date')
            ->orderByDesc('id')
            ->get();

        $games = $selectedClassId
            ? LearningGame::with('schoolClass')
                ->where('school_class_id', $selectedClassId)
                ->latest()
                ->get()
            : collect();

        return view('guru.progress', compact(
            'classes', 'selectedClassId', 'students', 'allStudents',
            'totalMeetings', 'materialComplaints', 'assignmentNotes', 'journals', 'games'
        ));
    }

    public function storeClass(Request $request)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'semester' => ['nullable', 'in:Semester 1,Semester 2'],
            'academic_year' => ['nullable', 'string', 'max:30'],
        ]);

        $className = trim($data['name']);
        if (!empty($data['semester']) && !str_contains(strtolower($className), strtolower($data['semester']))) {
            $className .= ' - ' . $data['semester'];
        }
        if (!empty($data['academic_year'])) {
            $yearLabel = trim($data['academic_year']);
            if (!str_contains($className, $yearLabel)) {
                $className .= ' (' . $yearLabel . ')';
            }
        }

        $class = SchoolClass::create([
            'teacher_id' => auth()->id(),
            'name' => $className,
        ]);

        session(['active_class_id_' . auth()->id() => $class->id]);

        return redirect()->route('guru.progress', ['class_id' => $class->id])
            ->with('status', 'Kelas "' . $class->name . '" berhasil dibuat. Sekarang kamu bisa menambahkan murid ke kelas ini.');
    }

    public function destroyClass(SchoolClass $schoolClass)
    {
        $this->ensureGuru();
        abort_unless((int) $schoolClass->teacher_id === (int) auth()->id(), 403);

        $className = $schoolClass->name;
        $deletedId = (int) $schoolClass->id;

        $chapters = Chapter::with('materials', 'meetings.submissions')->where('school_class_id', $deletedId)->get();
        foreach ($chapters as $ch) {
            foreach ($ch->materials as $mat) {
                if ($mat->attachment_file) {
                    Storage::disk('public')->delete($mat->attachment_file);
                }
            }
            foreach ($ch->meetings as $mt) {
                if ($mt->material_file) {
                    Storage::disk('public')->delete($mt->material_file);
                }
                foreach ($mt->submissions as $sub) {
                    if ($sub->submission_file) {
                        Storage::disk('public')->delete($sub->submission_file);
                    }
                }
            }
        }

        $voices = StudentVoice::where('school_class_id', $deletedId)->get();
        foreach ($voices as $v) {
            if ($v->attachment_file) {
                Storage::disk('public')->delete($v->attachment_file);
            }
        }

        $schoolClass->students()->detach();
        User::where('school_class_id', $deletedId)->update(['school_class_id' => null]);
        $schoolClass->delete();

        $sessionKey = 'active_class_id_' . auth()->id();
        if ((int) session($sessionKey) === $deletedId) {
            session()->forget($sessionKey);
        }

        return redirect()->route('guru.progress')
            ->with('status', 'Kelas "' . $className . '" berhasil dihapus.');
    }

    public function assignStudentClass(Request $request)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
        ]);

        $class = SchoolClass::where('teacher_id', auth()->id())->findOrFail($data['school_class_id']);
        $student = User::where('role', 'murid')->findOrFail($data['user_id']);
        $student->classes()->syncWithoutDetaching([$class->id]);
        $student->update(['school_class_id' => $class->id]);

        return back()->with('status', $student->name . ' berhasil ditambahkan ke kelas ' . $class->name . '.');
    }

    public function storeJournal(Request $request)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'journal_date' => ['required', 'date'],
            'meeting_number' => ['nullable', 'integer', 'min:1', 'max:200'],
            'material_topic' => ['required', 'string', 'max:255'],
            'file_reference' => ['nullable', 'string', 'max:255'],
            'progress_status' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $class = SchoolClass::where('teacher_id', auth()->id())->findOrFail($data['school_class_id']);

        TeachingJournal::create([
            'user_id' => auth()->id(),
            'school_class_id' => $class->id,
            'journal_date' => $data['journal_date'],
            'meeting_number' => $data['meeting_number'] ?? null,
            'material_topic' => $data['material_topic'],
            'file_reference' => $data['file_reference'] ?? null,
            'progress_status' => $data['progress_status'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('status', 'Catatan jurnal mengajar untuk kelas ' . $class->name . ' berhasil disimpan.');
    }

    public function storeGame(Request $request)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'title' => ['required', 'string', 'max:255'],
            'game_url' => ['required', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        LearningGame::create($data);

        return back()->with('status', 'Link game interaktif berhasil ditambahkan.');
    }

    // ==================== MURID: ACADEMIC MANAGEMENT ====================
    public function muridAcademic()
    {
        $this->ensureMurid();

        $user = auth()->user();
        $classId = $this->activeClassId($user);

        $attendanceRecords = AttendanceRecord::with('session')
            ->where('user_id', $user->id)
            ->when($classId, fn($q) => $q->whereHas('session', fn($s) => $s->where('school_class_id', $classId)))
            ->get()
            ->sortBy(fn($r) => $r->session->meeting_number ?? 0);

        $chapters = Chapter::with(['meetings.submissions' => function ($q) use ($user) {
            $q->where('user_id', $user->id);
        }])
            ->when($classId, fn($q) => $q->where('school_class_id', $classId))
            ->orderBy('id')
            ->get();

        $allMeetings = $chapters->flatMap(fn($c) => $c->meetings);
        $totalAssignments = $allMeetings->count();
        $completedAssignments = $allMeetings->filter(fn($m) => $m->submissions->isNotEmpty())->count();
        $completionPercent = $totalAssignments > 0 ? round(($completedAssignments / $totalAssignments) * 100) : 0;

        return view('murid.academic', compact(
            'user', 'attendanceRecords', 'chapters', 'completionPercent', 'completedAssignments', 'totalAssignments'
        ));
    }

    public function submitAssignment(Request $request, Meeting $meeting)
    {
        $this->ensureMurid();

        $data = $request->validate([
            'submission_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,mp4,mov,avi,webm', 'max:51200'],
            'notes' => ['nullable', 'string'],
        ]);

        $payload = [
            'notes' => $data['notes'] ?? null,
        ];

        if ($request->hasFile('submission_file')) {
            $payload['submission_file'] = $request->file('submission_file')->store('student-submissions', 'public');
        }

        Submission::updateOrCreate(
            [
                'meeting_id' => $meeting->id,
                'user_id' => auth()->id(),
            ],
            $payload
        );

        auth()->user()->update([
            'last_submitted_at' => now(),
            'last_seen_at' => now(),
        ]);

        return back()->with('status', 'Tugas dan catatan pemahamanmu berhasil dikirim.');
    }

    // ==================== MURID: LEARNING CENTER ====================
    public function muridLearning()
    {
        $this->ensureMurid();

        $user = auth()->user();
        $classId = $this->activeClassId($user);

        $chapters = Chapter::with(['materials.comments' => function ($q) use ($user) {
            $q->where('user_id', $user->id);
        }])
            ->when($classId, fn($q) => $q->where('school_class_id', $classId))
            ->orderBy('id')
            ->get();

        $firstMaterial = $chapters->flatMap(fn($c) => $c->materials)->first();
        if ($firstMaterial) {
            $user->update([
                'last_material_viewed_at' => now(),
                'last_viewed_material_title' => ($firstMaterial->chapter->title ?? '') . ' - ' . $firstMaterial->subchapter_title,
                'last_seen_at' => now(),
            ]);
        }

        return view('murid.learning', compact('chapters'));
    }

    public function recordMaterialOpen(LearningMaterial $material)
    {
        $this->ensureMurid();

        $material->load('chapter');
        auth()->user()->update([
            'last_material_viewed_at' => now(),
            'last_viewed_material_title' => ($material->chapter->title ?? '') . ' - ' . $material->subchapter_title,
            'last_seen_at' => now(),
        ]);

        if ($material->attachment_file) {
            return redirect()->to(asset('storage/' . $material->attachment_file));
        }

        if ($material->media_link) {
            return redirect()->away($material->media_link);
        }

        return back()->with('status', 'Pembukaan materi "' . $material->subchapter_title . '" telah tercatat.');
    }

    public function storeMaterialComment(Request $request, LearningMaterial $material)
    {
        $this->ensureMurid();

        $material->load('chapter');
        $data = $request->validate([
            'message' => ['required', 'string'],
        ]);

        MaterialComment::create([
            'learning_material_id' => $material->id,
            'user_id' => auth()->id(),
            'message' => $data['message'],
        ]);

        auth()->user()->update([
            'last_material_viewed_at' => now(),
            'last_viewed_material_title' => ($material->chapter->title ?? '') . ' - ' . $material->subchapter_title,
            'last_seen_at' => now(),
        ]);

        return back()->with('status', 'Pertanyaan/keluhan privat pada materi berhasil dikirim ke guru.');
    }

    // ==================== MURID: STUDENT VOICE ====================
    public function muridVoice()
    {
        $this->ensureMurid();

        $user = auth()->user();
        $classId = $this->activeClassId($user);

        $classVoices = StudentVoice::with('user')
            ->when($classId, fn($q) => $q->where('school_class_id', $classId))
            ->where('visibility', 'class')
            ->latest()
            ->get();

        $privateVoices = StudentVoice::with('user')
            ->where('user_id', $user->id)
            ->when($classId, fn($q) => $q->where('school_class_id', $classId))
            ->where('visibility', 'private')
            ->latest()
            ->get();

        return view('murid.voice', compact('user', 'classVoices', 'privateVoices'));
    }

    public function storeStudentVoice(Request $request)
    {
        $this->ensureMurid();

        $user = auth()->user();
        $classId = $this->activeClassId($user);
        abort_unless($classId, 422, 'Kamu belum terdaftar di kelas manapun.');

        $data = $request->validate([
            'visibility' => ['required', 'in:class,private'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required_without:attachment_file', 'nullable', 'string'],
            'attachment_file' => ['required_without:message', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png,mp4,mov,avi,webm', 'max:51200'],
        ]);

        $filePath = $request->hasFile('attachment_file')
            ? $request->file('attachment_file')->store('student-voice', 'public')
            : null;

        StudentVoice::create([
            'school_class_id' => $classId,
            'user_id' => $user->id,
            'visibility' => $data['visibility'],
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'] ?? '',
            'attachment_file' => $filePath,
        ]);

        return back()->with('status', $data['visibility'] === 'private'
            ? 'Pesan diskusi privat dengan guru berhasil dikirim.'
            : 'Aspirasi/diskusi kelas berhasil dipublikasikan ke teman sekelas.');
    }

    // ==================== MURID: GAMES ====================
    public function muridGames()
    {
        $this->ensureMurid();

        $classId = $this->activeClassId(auth()->user());

        $games = $classId
            ? LearningGame::where('school_class_id', $classId)->latest()->get()
            : collect();

        return view('murid.games', compact('games'));
    }
}