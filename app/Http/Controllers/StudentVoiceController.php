<?php

namespace App\Http\Controllers;

use App\Models\ForumMessage;
use App\Models\ForumSession;
use App\Models\PrivateVoice;
use App\Models\SchoolClass;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentVoiceController extends Controller
{
    public function guruVoice(Request $request): View
    {
        $this->ensureGuru();

        $classes = $this->availableClasses($request->user());
        $selectedClassId = $this->resolveSelectedClassId($request, $classes);

        $tab = $request->input('tab', 'class');
        if (!in_array($tab, ['class', 'private'], true)) {
            $tab = 'class';
        }

        $sessions = ForumSession::query()
            ->when($selectedClassId, fn($q) => $q->where('school_class_id', $selectedClassId))
            ->with([
                'schoolClass',
                'creator',
                'messages' => fn($q) => $q->with('user')->orderBy('created_at'),
            ])
            ->orderByDesc('starts_at')
            ->get();

        $selectedSessionId = (int) $request->input('session_id', 0);
        $activeSession = $sessions->firstWhere('id', $selectedSessionId)
            ?? $sessions->first(fn(ForumSession $s) => $s->isCurrentlyActive())
            ?? $sessions->first(fn(ForumSession $s) => $s->is_open)
            ?? $sessions->first();

        $students = $this->studentsForClass($selectedClassId);

        $allPrivateForClass = PrivateVoice::query()
            ->when($selectedClassId, function ($q) use ($selectedClassId, $students) {
                $studentIds = $students->pluck('id')->all();
                $q->where(function ($sub) use ($selectedClassId, $studentIds) {
                    $sub->where('school_class_id', $selectedClassId);
                    if (!empty($studentIds)) {
                        $sub->orWhereIn('user_id', $studentIds);
                    }
                });
            })
            ->with(['user', 'schoolClass', 'replier'])
            ->orderBy('created_at')
            ->get();

        foreach ($allPrivateForClass as $pv) {
            if ($pv->user && !$students->contains('id', $pv->user->id)) {
                $students->push($pv->user);
            }
        }

        $unreadByStudent = $allPrivateForClass
            ->filter(fn(PrivateVoice $pv) => is_null($pv->read_by_teacher_at))
            ->groupBy('user_id')
            ->map->count();

        $totalUnreadPrivate = (int) $unreadByStudent->sum();

        // Hanya buka percakapan murid jika student_id eksplisit dipilih di URL
        $selectedStudentId = (int) $request->input('student_id', 0);
        $selectedStudent = $selectedStudentId > 0
            ? $students->firstWhere('id', $selectedStudentId)
            : null;

        $selectedPrivateVoices = collect();
        if ($selectedStudent) {
            PrivateVoice::query()
                ->where('user_id', $selectedStudent->id)
                ->whereNull('read_by_teacher_at')
                ->update(['read_by_teacher_at' => now()]);

            $unreadByStudent->forget($selectedStudent->id);
            $totalUnreadPrivate = (int) $unreadByStudent->sum();

            $selectedPrivateVoices = PrivateVoice::query()
                ->where('user_id', $selectedStudent->id)
                ->with(['user', 'schoolClass', 'replier'])
                ->orderBy('created_at')
                ->get();
        }

        return view('guru.voice', [
            'classes' => $classes,
            'selectedClassId' => $selectedClassId,
            'tab' => $tab,
            'sessions' => $sessions,
            'activeSession' => $activeSession,
            'students' => $students,
            'selectedStudent' => $selectedStudent,
            'unreadByStudent' => $unreadByStudent,
            'totalUnreadPrivate' => $totalUnreadPrivate,
            'selectedPrivateVoices' => $selectedPrivateVoices,
        ]);
    }

    public function muridVoice(Request $request): View
    {
        $user = $request->user();
        $classes = $this->availableClasses($user);
        $selectedClassId = $this->resolveSelectedClassId($request, $classes);

        $tab = $request->input('tab', 'class');
        if (!in_array($tab, ['class', 'private'], true)) {
            $tab = 'class';
        }

        $sessions = ForumSession::query()
            ->when($selectedClassId, fn($q) => $q->where('school_class_id', $selectedClassId))
            ->with([
                'schoolClass',
                'creator',
                'messages' => fn($q) => $q->with('user')->orderBy('created_at'),
            ])
            ->orderByDesc('starts_at')
            ->get();

        $selectedSessionId = (int) $request->input('session_id', 0);
        $activeSession = $sessions->firstWhere('id', $selectedSessionId)
            ?? $sessions->first(fn(ForumSession $s) => $s->isCurrentlyActive())
            ?? $sessions->first(fn(ForumSession $s) => $s->is_open)
            ?? $sessions->first();

        $openPrivateInbox = (bool) $request->boolean('open_private', false);

        $privateVoices = PrivateVoice::query()
            ->where('user_id', $user->id)
            ->with(['schoolClass', 'replier'])
            ->orderBy('created_at')
            ->get();

        $unreadRepliesCount = $privateVoices
            ->filter(fn(PrivateVoice $pv) => !is_null($pv->replied_at) && is_null($pv->reply_read_by_student_at))
            ->count();

        if ($openPrivateInbox && $unreadRepliesCount > 0) {
            PrivateVoice::query()
                ->where('user_id', $user->id)
                ->whereNotNull('replied_at')
                ->whereNull('reply_read_by_student_at')
                ->update(['reply_read_by_student_at' => now()]);

            $unreadRepliesCount = 0;
        }

        return view('murid.voice', [
            'classes' => $classes,
            'selectedClassId' => $selectedClassId,
            'tab' => $tab,
            'sessions' => $sessions,
            'activeSession' => $activeSession,
            'privateVoices' => $privateVoices,
            'openPrivateInbox' => $openPrivateInbox,
            'unreadRepliesCount' => $unreadRepliesCount,
        ]);
    }

    public function storeSession(Request $request): RedirectResponse
    {
        $this->ensureGuru();

        $validated = $request->validate([
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'vc_link' => ['nullable', 'url', 'max:500'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
        ]);

        $startsAt = Carbon::parse($validated['starts_at']);
        $endsAt = Carbon::parse($validated['ends_at']);

        if ($endsAt->lessThanOrEqualTo($startsAt)) {
            return back()->withErrors([
                'ends_at' => 'Waktu selesai forum harus lebih akhir daripada waktu mulai.',
            ])->withInput();
        }

        $session = ForumSession::create([
            'school_class_id' => (int) $validated['school_class_id'],
            'created_by' => (int) $request->user()->id,
            'title' => trim($validated['title']),
            'description' => $validated['description'] ?? null,
            'vc_link' => $validated['vc_link'] ?? null,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'is_open' => true,
            'closed_at' => null,
        ]);

        return redirect()->route('guru.voice', [
            'class_id' => $session->school_class_id,
            'session_id' => $session->id,
            'tab' => 'class',
        ])->with('status', 'Sesi forum diskusi kelas berhasil dibuka.');
    }

    public function updateSession(Request $request, ForumSession $session): RedirectResponse
    {
        $this->ensureGuru();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'vc_link' => ['nullable', 'url', 'max:500'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'is_open' => ['nullable', 'boolean'],
        ]);

        $startsAt = Carbon::parse($validated['starts_at']);
        $endsAt = Carbon::parse($validated['ends_at']);

        if ($endsAt->lessThanOrEqualTo($startsAt)) {
            return back()->withErrors([
                'ends_at' => 'Waktu selesai forum harus lebih akhir daripada waktu mulai.',
            ])->withInput();
        }

        $isOpen = $request->has('is_open') ? (bool) $validated['is_open'] : $session->is_open;

        $session->update([
            'title' => trim($validated['title']),
            'description' => $validated['description'] ?? null,
            'vc_link' => $validated['vc_link'] ?? null,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'is_open' => $isOpen,
            'closed_at' => $isOpen ? null : ($session->closed_at ?? now()),
        ]);

        return redirect()->route('guru.voice', [
            'class_id' => $session->school_class_id,
            'session_id' => $session->id,
            'tab' => 'class',
        ])->with('status', 'Pengaturan jadwal & link VC forum berhasil diperbarui.');
    }

    public function closeSession(Request $request, ForumSession $session): RedirectResponse
    {
        $this->ensureGuru();

        $session->update([
            'is_open' => false,
            'closed_at' => now(),
        ]);

        return redirect()->route('guru.voice', [
            'class_id' => $session->school_class_id,
            'session_id' => $session->id,
            'tab' => 'class',
        ])->with('status', 'Forum diskusi kelas telah diakhiri.');
    }

    public function reopenSession(Request $request, ForumSession $session): RedirectResponse
    {
        $this->ensureGuru();

        $updates = [
            'is_open' => true,
            'closed_at' => null,
        ];

        if ($session->ends_at->lessThan(now())) {
            $updates['ends_at'] = now()->addHours(2);
        }

        $session->update($updates);

        return redirect()->route('guru.voice', [
            'class_id' => $session->school_class_id,
            'session_id' => $session->id,
            'tab' => 'class',
        ])->with('status', 'Forum diskusi kelas dibuka kembali.');
    }

    public function destroySession(Request $request, ForumSession $session): RedirectResponse
    {
        $this->ensureGuru();

        $classId = $session->school_class_id;

        foreach ($session->messages as $msg) {
            $this->deletePublicFile($msg->attachment_file);
            $this->deletePublicFile($msg->voice_file);
        }

        $session->delete();

        return redirect()->route('guru.voice', [
            'class_id' => $classId,
            'tab' => 'class',
        ])->with('status', 'Sesi forum berhasil dihapus.');
    }

    public function storeForumMessage(Request $request, ForumSession $session): RedirectResponse
    {
        $user = $request->user();
        $isGuru = ($user->role ?? '') === 'guru';

        if (!$isGuru && !$session->isCurrentlyActive()) {
            return back()->withErrors([
                'body' => 'Forum diskusi kelas sudah selesai atau berada di luar jadwal yang ditentukan guru.',
            ])->withInput();
        }

        $validated = $request->validate([
            'body' => ['nullable', 'string', 'max:5000'],
            'media_link' => ['nullable', 'url', 'max:500'],
            'attachment_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,mp4,mov,avi,webm', 'max:51200'],
            'voice_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac,webm', 'max:25600'],
        ]);

        if (
            blank($validated['body'] ?? null)
            && blank($validated['media_link'] ?? null)
            && !$request->hasFile('attachment_file')
            && !$request->hasFile('voice_file')
        ) {
            return back()->withErrors([
                'body' => 'Isi pesan, tautan, file lampiran, atau voice over terlebih dahulu.',
            ])->withInput();
        }

        $attachmentPath = $request->hasFile('attachment_file')
            ? $request->file('attachment_file')->store('voice/attachments', 'public')
            : null;

        $voicePath = $request->hasFile('voice_file')
            ? $request->file('voice_file')->store('voice/audio', 'public')
            : null;

        ForumMessage::create([
            'forum_session_id' => $session->id,
            'user_id' => $user->id,
            'body' => isset($validated['body']) ? trim($validated['body']) : null,
            'media_link' => $validated['media_link'] ?? null,
            'attachment_file' => $attachmentPath,
            'voice_file' => $voicePath,
        ]);

        return back()->with('status', 'Pesan berhasil dikirim ke forum diskusi.');
    }

    public function updateForumMessage(Request $request, ForumMessage $message): RedirectResponse
    {
        $this->authorizeMessageOwnerOrGuru($request, $message->user_id);

        $validated = $request->validate([
            'body' => ['nullable', 'string', 'max:5000'],
            'media_link' => ['nullable', 'url', 'max:500'],
            'attachment_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,mp4,mov,avi,webm', 'max:51200'],
            'voice_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac,webm', 'max:25600'],
        ]);

        $attachmentPath = $message->attachment_file;
        if ($request->hasFile('attachment_file')) {
            $this->deletePublicFile($attachmentPath);
            $attachmentPath = $request->file('attachment_file')->store('voice/attachments', 'public');
        }

        $voicePath = $message->voice_file;
        if ($request->hasFile('voice_file')) {
            $this->deletePublicFile($voicePath);
            $voicePath =$request->file('voice_file')->store('voice/audio', 'public');
        }

        $message->update([
            'body' => array_key_exists('body', $validated) ? (filled($validated['body']) ? trim($validated['body']) : null) :$message->body,
            'media_link' => array_key_exists('media_link', $validated) ? ($validated['media_link'] ?? null) : $message->media_link,
            'attachment_file' => $attachmentPath,
            'voice_file' => $voicePath,
            'edited_at' => now(),
        ]);

        return back()->with('status', 'Pesan berhasil diperbarui.');
    }

    public function destroyForumMessage(Request $request, ForumMessage$message): RedirectResponse
    {
        $this->authorizeMessageOwnerOrGuru($request,$message->user_id);

        $this->deletePublicFile($message->attachment_file);
        $this->deletePublicFile($message->voice_file);

        $message->update([
            'attachment_file' => null,
            'voice_file' => null,
        ]);$message->delete();

        return back()->with('status', 'Pesan berhasil ditarik / dihapus.');
    }

    public function storePrivateVoice(Request $request): RedirectResponse
    {
        $user =$request->user();

        $validated =$request->validate([
            'school_class_id' => ['nullable', 'integer', 'exists:school_classes,id'],
            'body' => ['nullable', 'string', 'max:5000'],
            'media_link' => ['nullable', 'url', 'max:500'],
            'attachment_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,mp4,mov,avi,webm', 'max:51200'],
            'voice_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac,webm', 'max:25600'],
        ]);

        if (
            blank($validated['body'] ?? null)
            && blank($validated['media_link'] ?? null)
            && !$request->hasFile('attachment_file')
            && !$request->hasFile('voice_file')
        ) {
            return back()->withErrors([
                'body' => 'Isi pesan aspirasi privat, tautan, file, atau voice over terlebih dahulu.',
            ])->withInput();
        }

        $attachmentPath =$request->hasFile('attachment_file')
            ? $request->file('attachment_file')->store('voice/private/attachments', 'public')
            : null;

        $voicePath =$request->hasFile('voice_file')
            ? $request->file('voice_file')->store('voice/private/audio', 'public')
            : null;

        PrivateVoice::create([
            'school_class_id' => $validated['school_class_id'] ?? ($user->school_class_id ?? null),
            'user_id' => $user->id,
            'body' => isset($validated['body']) ? trim($validated['body']) : null,
            'media_link' => $validated['media_link'] ?? null,
            'attachment_file' => $attachmentPath,
            'voice_file' => $voicePath,
            'read_by_teacher_at' => null,
        ]);

        return redirect()->route('murid.voice', [
            'tab' => 'private',
            'open_private' => 1,
        ])->with('status', 'Pesan / aspirasi privat berhasil dikirim.');
    }

    public function updatePrivateVoice(Request $request, PrivateVoice$voice): RedirectResponse
    {
        $this->authorizeMessageOwnerOrGuru($request,$voice->user_id);

        $validated =$request->validate([
            'body' => ['nullable', 'string', 'max:5000'],
            'media_link' => ['nullable', 'url', 'max:500'],
            'attachment_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,mp4,mov,avi,webm', 'max:51200'],
            'voice_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac,webm', 'max:25600'],
        ]);

        $attachmentPath =$voice->attachment_file;
        if ($request->hasFile('attachment_file')) {
            $this->deletePublicFile($attachmentPath);
            $attachmentPath =$request->file('attachment_file')->store('voice/private/attachments', 'public');
        }

        $voicePath =$voice->voice_file;
        if ($request->hasFile('voice_file')) {
            $this->deletePublicFile($voicePath);
            $voicePath =$request->file('voice_file')->store('voice/private/audio', 'public');
        }

        $voice->update([
            'body' => array_key_exists('body', $validated) ? (filled($validated['body']) ? trim($validated['body']) : null) :$voice->body,
            'media_link' => array_key_exists('media_link', $validated) ? ($validated['media_link'] ?? null) : $voice->media_link,
            'attachment_file' => $attachmentPath,
            'voice_file' => $voicePath,
            'edited_at' => now(),
            'read_by_teacher_at' => (($request->user()->role ?? '') === 'murid') ? null : $voice->read_by_teacher_at,
        ]);

        return redirect()->route('murid.voice', [
            'tab' => 'private',
            'open_private' => 1,
        ])->with('status', 'Pesan privat berhasil diperbarui.');
    }

    public function replyPrivateVoice(Request $request, PrivateVoice$voice): RedirectResponse
    {
        $this->ensureGuru();

        $validated =$request->validate([
            'teacher_reply' => ['nullable', 'string', 'max:5000'],
            'reply_attachment_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,mp4,mov,avi,webm', 'max:51200'],
            'reply_voice_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac,webm', 'max:25600'],
        ]);

        if (
            blank($validated['teacher_reply'] ?? null)
            && !$request->hasFile('reply_attachment_file')
            && !$request->hasFile('reply_voice_file')
        ) {
            return back()->withErrors([
                'teacher_reply' => 'Isi balasan teks, file, atau voice over terlebih dahulu.',
            ])->withInput();
        }

        $replyAttachment =$voice->reply_attachment_file;
        if ($request->hasFile('reply_attachment_file')) {
            $this->deletePublicFile($replyAttachment);
            $replyAttachment =$request->file('reply_attachment_file')->store('voice/private/replies', 'public');
        }

        $replyVoice =$voice->reply_voice_file;
        if ($request->hasFile('reply_voice_file')) {
            $this->deletePublicFile($replyVoice);
            $replyVoice =$request->file('reply_voice_file')->store('voice/private/replies-audio', 'public');
        }

        $voice->update([
            'teacher_reply' => array_key_exists('teacher_reply', $validated)
                ? (filled($validated['teacher_reply']) ? trim($validated['teacher_reply']) :$voice->teacher_reply)
                : $voice->teacher_reply,
            'reply_attachment_file' => $replyAttachment,
            'reply_voice_file' => $replyVoice,
            'replied_by' => (int) $request->user()->id,
            'replied_at' => now(),
            'reply_read_by_student_at' => null,
            'read_by_teacher_at' => $voice->read_by_teacher_at ?? now(),
        ]);

        return redirect()->route('guru.voice', [
            'class_id' => $voice->school_class_id,
            'student_id' => $voice->user_id,
            'tab' => 'private',
        ])->with('status', 'Balasan privat berhasil dikirim.');
    }

    public function destroyPrivateVoice(Request $request, PrivateVoice$voice): RedirectResponse
    {
        if ((int) $request->user()->id !== (int)$voice->user_id) {
            abort(403, 'Hanya murid pemilik aspirasi yang berhak menghapus pesan privat ini.');
        }

        $this->deletePublicFile($voice->attachment_file);
        $this->deletePublicFile($voice->voice_file);
        $this->deletePublicFile($voice->reply_attachment_file);
        $this->deletePublicFile($voice->reply_voice_file);

        $voice->update([
            'attachment_file' => null,
            'voice_file' => null,
            'reply_attachment_file' => null,
            'reply_voice_file' => null,
        ]);$voice->delete();

        return redirect()->route('murid.voice', [
            'tab' => 'private',
            'open_private' => 1,
        ])->with('status', 'Pesan / aspirasi privat berhasil dihapus.');
    }

    private function ensureGuru(): void
    {
        if ((auth()->user()->role ?? '') !== 'guru') {
            abort(403, 'Akses khusus guru.');
        }
    }

    private function authorizeMessageOwnerOrGuru(Request $request, int$ownerId): void
    {
        $user =$request->user();
        $isGuru = ($user->role ?? '') === 'guru';

        if (!$isGuru && (int) $user->id !==$ownerId) {
            abort(403, 'Anda tidak berhak mengubah atau menghapus pesan ini.');
        }
    }

    private function availableClasses(User $user)
    {
        if (!Schema::hasTable('school_classes')) {
            return collect();
        }

        return SchoolClass::query()->orderBy('name')->get();
    }

    private function studentsForClass(?int $classId)
    {
        $query = User::query()
            ->where('role', 'murid')
            ->orderBy('name');

        if ($classId && Schema::hasColumn('users', 'school_class_id')) {
            $query->where('school_class_id',$classId);
        }

        return $query->get();
    }

    private function resolveSelectedClassId(Request $request,$classes): ?int
    {
        $requested = (int)$request->input('class_id', 0);
        if ($requested > 0 && $classes->contains('id',$requested)) {
            $request->session()->put('selected_class_id',$requested);
            return $requested;
        }

        $sessionClass = (int)$request->session()->get('selected_class_id', 0);
        if ($sessionClass > 0 && $classes->contains('id',$sessionClass)) {
            return $sessionClass;
        }

        $userClass = (int) ($request->user()->school_class_id ?? 0);
        if ($userClass > 0 && $classes->contains('id',$userClass)) {
            return $userClass;
        }

        return $classes->first()?->id ? (int) $classes->first()->id : null;
    }

    private function deletePublicFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}