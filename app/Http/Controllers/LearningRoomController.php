<?php

namespace App\Http\Controllers;

use App\Actions\CompleteModule;
use App\Models\LearningEvent;
use App\Models\Module;
use App\Models\ModuleAttachment;
use App\Models\ModuleNote;
use App\Models\ModuleProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class LearningRoomController extends Controller
{
    public function show(Request $request, Module $module)
    {
        Gate::authorize('view', $module);

        $user = $request->user();
        $session = $module->session;
        $modules = $session->modules()->get();
        $isStudent = $user->isStudent();

        $progress = collect();
        $current = null;

        if ($isStudent) {
            $current = ModuleProgress::forUser($user, $module);

            // أول فتح: بيبدأ التقدّم ويتسجّل الحدث. كل فتح بيحدّث آخر مشاهدة.
            if ($current->status === 'not_started') {
                $current->forceFill(['status' => 'in_progress'])->save();
                LearningEvent::record('module.opened', [], $user->id, $session->id, $module->id);
            }

            $current->forceFill(['last_seen_at' => now()])->save();

            $progress = ModuleProgress::where('user_id', $user->id)
                ->whereIn('module_id', $modules->pluck('id'))->get()->keyBy('module_id');
        }

        $core = $modules->where('kind', 'core');
        $coreDone = $core->filter(fn ($m) => ($progress[$m->id]->status ?? null) === 'completed')->count();
        $index = $modules->search(fn ($m) => $m->id === $module->id);

        return view('learn.show', [
            'module' => $module,
            'session' => $session,
            'course' => $session->course,
            'modules' => $modules,
            'progress' => $progress,
            'current' => $current,
            'isStudent' => $isStudent,
            'previous' => $index > 0 ? $modules[$index - 1] : null,
            'next' => $modules[$index + 1] ?? null,
            'sessionPercent' => $core->isEmpty() ? 0 : intdiv($coreDone * 100, $core->count()),
            'attachments' => $module->attachments,
            'note' => $isStudent ? ModuleNote::where('user_id', $user->id)->where('module_id', $module->id)->first() : null,
        ]);
    }

    /** تحديث موضع الفيديو والنسبة (الطالب صاحب التقدّم بس، من المستخدم المسجّل مش من الطلب) */
    public function progress(Request $request, Module $module)
    {
        Gate::authorize('view', $module);

        $data = $request->validate([
            'position' => ['required', 'integer', 'min:0', 'max:86400'],
            'percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'event' => ['required', 'in:progress,pause,seek,ended'],
        ]);

        $user = $request->user();
        $record = ModuleProgress::forUser($user, $module);
        $record->recordPosition($data['position'], $data['percentage']);

        // التيك الدوري بيحدّث التقدّم بس. الأحداث المهمة بتتسجّل.
        if ($data['event'] !== 'progress') {
            LearningEvent::record('video.'.$data['event'], [
                'position' => $data['position'],
                'percentage' => $data['percentage'],
            ], $user->id, $module->workshop_session_id, $module->id);
        }

        if ($data['event'] === 'ended') {
            app(CompleteModule::class)->handle($user, $module);
        }

        return response()->json(['ok' => true]);
    }

    public function complete(Request $request, Module $module, CompleteModule $complete)
    {
        Gate::authorize('view', $module);

        $complete->handle($request->user(), $module);

        $next = $module->session->modules()->where('position', '>', $module->position)->first();

        return $next
            ? redirect()->route('learn.show', $next)->with('status', 'أحسنتي! خلّصتي الموديول.')
            : redirect()->route('learn.show', $module)->with('status', 'أحسنتي! خلّصتي آخر موديول في السيشن.');
    }

    public function saveNote(Request $request, Module $module)
    {
        Gate::authorize('view', $module);

        $data = $request->validate(['body' => ['required', 'string', 'max:10000']], [
            'body.required' => 'اكتبي الملاحظة الأول.',
        ]);

        $user = $request->user();
        $note = ModuleNote::where('user_id', $user->id)->where('module_id', $module->id)->first()
            ?? (new ModuleNote)->forceFill(['user_id' => $user->id, 'module_id' => $module->id]);

        $note->body = $data['body'];
        $note->save();

        return back()->with('status', 'اتحفظت ملاحظاتك.');
    }

    public function download(ModuleAttachment $attachment)
    {
        Gate::authorize('view', $attachment->module);

        abort_unless(Storage::disk($attachment->disk)->exists($attachment->path), 404);

        return Storage::disk($attachment->disk)->download($attachment->path, basename($attachment->path));
    }
}
