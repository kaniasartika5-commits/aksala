<?php

use App\Http\Controllers\AksalaController;
use App\Http\Controllers\GamePracticeController;
use App\Http\Controllers\StudentVoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/login', function () {
    if (view()->exists('login')) {
        return view('login');
    }

    if (view()->exists('auth.login')) {
        return view('auth.login');
    }

    abort(404, 'View halaman login belum ditemukan.');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'password' => ['required', 'string'],
    ]);

    $loginValue = trim((string) ($request->input('nis') ?? $request->input('login') ?? ''));

    if ($loginValue === '') {
        return back()->withErrors([
            'nis' => 'NIS atau email wajib diisi.',
            'login' => 'NIS atau email wajib diisi.',
        ])->withInput();
    }

    $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL)
        ? 'email'
        : (Schema::hasColumn('users', 'nis') ? 'nis' : 'email');

    if (Auth::attempt([$field => $loginValue, 'password' => $request->string('password')->toString()], $request->boolean('remember'))) {
        $request->session()->regenerate();

        auth()->user()->update([
            'last_seen_at' => now(),
            'login_count' => (int) (auth()->user()->login_count ?? 0) + 1,
        ]);

        return redirect()->intended(route('dashboard'));
    }

    return back()->withErrors([
        'nis' => 'NIS/email atau kata sandi tidak sesuai.',
        'login' => 'NIS/email atau kata sandi tidak sesuai.',
    ])->withInput();
})->name('login.attempt');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AksalaController::class, 'homeDashboard'])->name('dashboard');
    Route::get('/pilih-kelas', [AksalaController::class, 'pickClass'])->name('class.pick');
    Route::post('/pilih-kelas', [AksalaController::class, 'selectClass'])->name('class.select');

    Route::prefix('guru')->name('guru.')->group(function () {
        Route::get('/academic', [AksalaController::class, 'guruAcademic'])->name('academic');
        Route::post('/attendance/save', [AksalaController::class, 'saveAttendanceSession'])->name('attendance.save');
        Route::get('/attendance/export', [AksalaController::class, 'exportAttendanceCsv'])->name('attendance.export');
        Route::post('/meetings', [AksalaController::class, 'storeMeeting'])->name('meetings.store');
        Route::put('/meetings/{meeting}', [AksalaController::class, 'updateMeeting'])->name('meetings.update');
        Route::delete('/meetings/{meeting}/file', [AksalaController::class, 'deleteMeetingFile'])->name('meetings.file.destroy');
        Route::delete('/meetings/{meeting}', [AksalaController::class, 'destroyMeeting'])->name('meetings.destroy');
        Route::post('/submissions/{submission}/grade', [AksalaController::class, 'gradeSubmission'])->name('submissions.grade');
        Route::get('/grades/export', [AksalaController::class, 'exportGradesCsv'])->name('grades.export');

        Route::get('/learning', [AksalaController::class, 'guruLearning'])->name('learning');
        Route::post('/materials', [AksalaController::class, 'storeMaterial'])->name('materials.store');
        Route::put('/materials/{material}', [AksalaController::class, 'updateMaterial'])->name('materials.update');
        Route::delete('/materials/{material}/file', [AksalaController::class, 'deleteMaterialFile'])->name('materials.file.destroy');
        Route::delete('/materials/{material}', [AksalaController::class, 'destroyMaterial'])->name('materials.destroy');
        Route::delete('/chapters/{chapter}', [AksalaController::class, 'destroyChapter'])->name('chapters.destroy');
        Route::post('/material-comments/{comment}/reply', [AksalaController::class, 'replyMaterialComment'])->name('material-comments.reply');

        Route::get('/voice', [StudentVoiceController::class, 'guruVoice'])->name('voice');
        Route::post('/voice/sessions', [StudentVoiceController::class, 'storeSession'])->name('voice.sessions.store');
        Route::put('/voice/sessions/{session}', [StudentVoiceController::class, 'updateSession'])->name('voice.sessions.update');
        Route::post('/voice/sessions/{session}/close', [StudentVoiceController::class, 'closeSession'])->name('voice.sessions.close');
        Route::post('/voice/sessions/{session}/reopen', [StudentVoiceController::class, 'reopenSession'])->name('voice.sessions.reopen');
        Route::delete('/voice/sessions/{session}', [StudentVoiceController::class, 'destroySession'])->name('voice.sessions.destroy');

        Route::post('/voice/sessions/{session}/messages', [StudentVoiceController::class, 'storeForumMessage'])->name('voice.messages.store');
        Route::put('/voice/messages/{message}', [StudentVoiceController::class, 'updateForumMessage'])->name('voice.messages.update');
        Route::delete('/voice/messages/{message}', [StudentVoiceController::class, 'destroyForumMessage'])->name('voice.messages.destroy');

        Route::post('/voice/private', [StudentVoiceController::class, 'storePrivateVoice'])->name('voice.private.store');
        Route::put('/voice/private/{voice}', [StudentVoiceController::class, 'updatePrivateVoice'])->name('voice.private.update');
        Route::post('/voice/private/{voice}/reply', [StudentVoiceController::class, 'replyPrivateVoice'])->name('voice.private.reply');
        Route::delete('/voice/private/{voice}', [StudentVoiceController::class, 'destroyPrivateVoice'])->name('voice.private.destroy');

        Route::post('/voice', [StudentVoiceController::class, 'storeSession'])->name('voice.store');
        Route::post('/voice/class', [StudentVoiceController::class, 'storeSession'])->name('voice.class.store');
        Route::post('/voice/{voice}/reply', [StudentVoiceController::class, 'replyPrivateVoice'])->name('voice.reply');

        Route::get('/progress', [AksalaController::class, 'guruProgress'])->name('progress');
        Route::post('/classes', [AksalaController::class, 'storeClass'])->name('classes.store');
        Route::delete('/classes/{schoolClass}', [AksalaController::class, 'destroyClass'])->name('classes.destroy');
        Route::post('/classes/assign', [AksalaController::class, 'assignStudentClass'])->name('classes.assign');
        Route::post('/journals', [AksalaController::class, 'storeJournal'])->name('journals.store');

        Route::get('/games', [GamePracticeController::class, 'guruGames'])->name('games');
        Route::post('/games', [GamePracticeController::class, 'storeGame'])->name('games.store');
        Route::post('/games/{game}/finish', [GamePracticeController::class, 'finishGame'])->name('games.finish');
        Route::post('/games/{game}/reopen', [GamePracticeController::class, 'reopenGame'])->name('games.reopen');
        Route::delete('/games/{game}', [GamePracticeController::class, 'destroyGame'])->name('games.destroy');
        Route::post('/games/{game}/questions', [GamePracticeController::class, 'storeQuestion'])->name('games.questions.store');
        Route::delete('/games/questions/{question}', [GamePracticeController::class, 'destroyQuestion'])->name('games.questions.destroy');
    });

    Route::prefix('murid')->name('murid.')->group(function () {
        Route::get('/academic', [AksalaController::class, 'muridAcademic'])->name('academic');
        Route::post('/meetings/{meeting}/submit', [AksalaController::class, 'submitAssignment'])->name('meetings.submit');

        Route::get('/learning', [AksalaController::class, 'muridLearning'])->name('learning');
        Route::get('/materials/{material}/open', [AksalaController::class, 'recordMaterialOpen'])->name('materials.open');
        Route::post('/materials/{material}/comments', [AksalaController::class, 'storeMaterialComment'])->name('materials.comments.store');
        Route::post('/materials/{material}/comment', [AksalaController::class, 'storeMaterialComment'])->name('materials.comment');

        Route::get('/voice', [StudentVoiceController::class, 'muridVoice'])->name('voice');
        Route::post('/voice/sessions/{session}/messages', [StudentVoiceController::class, 'storeForumMessage'])->name('voice.messages.store');
        Route::put('/voice/messages/{message}', [StudentVoiceController::class, 'updateForumMessage'])->name('voice.messages.update');
        Route::delete('/voice/messages/{message}', [StudentVoiceController::class, 'destroyForumMessage'])->name('voice.messages.destroy');

        Route::post('/voice/private', [StudentVoiceController::class, 'storePrivateVoice'])->name('voice.private.store');
        Route::put('/voice/private/{voice}', [StudentVoiceController::class, 'updatePrivateVoice'])->name('voice.private.update');
        Route::delete('/voice/private/{voice}', [StudentVoiceController::class, 'destroyPrivateVoice'])->name('voice.private.destroy');
        Route::post('/voice', [StudentVoiceController::class, 'storePrivateVoice'])->name('voice.store');

        Route::get('/games', [GamePracticeController::class, 'muridGames'])->name('games');
        Route::post('/games/{game}/submit', [GamePracticeController::class, 'submitAttempt'])->name('games.submit');
    });

    Route::get('/games', [GamePracticeController::class, 'muridGames'])->name('games');
});
