@extends('layouts.panel')
@section('title', $module->title)

@section('content')
<style>
    .lr { display: grid; grid-template-columns: 290px 1fr; gap: 24px; align-items: start; }
    @media (max-width: 860px) { .lr { grid-template-columns: 1fr; } }
    .lr-side { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 18px; position: sticky; top: 16px; }
    .lr-side h3 { margin: 10px 0 6px; font-size: 16px; }
    .lr-side h4 { margin: 18px 0 8px; font-size: 13px; color: var(--muted); font-weight: 600; }
    .lr-mod { display: flex; gap: 10px; align-items: center; padding: 9px 10px; border-radius: 10px; font-size: 14px; border: 1px solid transparent; }
    .lr-mod:hover { background: var(--surface-2); }
    .lr-mod.on { background: var(--surface-2); border-color: var(--blue); }
    .lr-dot { width: 18px; text-align: center; color: var(--muted); }
    .lr-dot.done { color: var(--teal); }
    .lr-dot.prog { color: var(--blue); }
    .lr-main { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 28px; min-width: 0; }
    .lr-main h1 { margin: 4px 0 6px; font-size: 28px; }
    .lr-h2 { font-size: 22px; margin: 28px 0 10px; }
    .lr-h3 { font-size: 18px; margin: 22px 0 8px; }
    .lr-text p, .lr-list li { line-height: 1.9; }
    .lr-text a { color: var(--teal); text-decoration: underline; }
    .lr-text code { background: var(--surface-2); padding: 2px 6px; border-radius: 6px; direction: ltr; unicode-bidi: embed; }
    .lr-code { background: #070612; border: 1px solid var(--border); border-radius: 12px; padding: 16px; overflow-x: auto; text-align: left; font-size: 14px; line-height: 1.7; }
    .lr-fig { margin: 18px 0; }
    .lr-fig img, .lr-fig video { max-width: 100%; border-radius: 12px; border: 1px solid var(--border); background: #000; }
    .lr-fig figcaption { color: var(--muted); font-size: 13px; margin-top: 6px; }
    .lr-callout, .lr-summary { border-radius: 12px; padding: 14px 18px; margin: 16px 0; border: 1px solid var(--border); background: var(--surface-2); }
    .lr-callout p, .lr-summary p { margin: 6px 0 0; }
    .lr-note { border-inline-start: 4px solid var(--blue); }
    .lr-tip { border-inline-start: 4px solid var(--teal); }
    .lr-warning { border-inline-start: 4px solid var(--warn); }
    .lr-summary { border-inline-start: 4px solid var(--purple); }
    .lr-box { margin-top: 28px; padding-top: 22px; border-top: 1px solid var(--border); }
    .lr-box h2 { font-size: 18px; margin: 0 0 10px; }
    .lr-ta { width: 100%; box-sizing: border-box; min-height: 120px; padding: 12px 14px; border-radius: 10px; border: 1px solid #2E2950; background: #070612; color: var(--text); font: 400 15px 'Cairo', sans-serif; }
    .lr-actions { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin-top: 24px; }
    .lr-ghost { display: inline-flex; align-items: center; min-height: 44px; padding: 0 20px; border-radius: 10px; background: var(--surface-2); border: 1px solid var(--border); font-weight: 600; }
    .lr-ok { background: rgba(42,243,201,.08); border: 1px solid rgba(42,243,201,.35); color: var(--teal); padding: 10px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 14px; }
    .lr-err { color: #FF7A7A; font-size: 13px; margin: 6px 0 0; }
</style>

<div id="room" class="lr"
     data-student="{{ $isStudent ? '1' : '0' }}"
     data-token="{{ csrf_token() }}"
     data-progress-url="{{ route('learn.progress', $module) }}">

    <aside class="lr-side">
        <a class="pn-muted" href="{{ route('dashboard') }}">← رجوع للوحتك</a>
        <h3>{{ $course?->title }} · السيشن {{ $session->number }}</h3>
        <div class="pn-muted">{{ $session->title }}</div>
        @if ($isStudent)
            <div class="pn-bar"><i style="width: {{ $sessionPercent }}%"></i></div>
            <div class="pn-muted">{{ $sessionPercent }}% من الأساسي</div>
        @endif

        @foreach (['core' => 'الأساسي', 'extended' => 'الإضافي'] as $kind => $label)
            @php $group = $modules->where('kind', $kind); @endphp
            @if ($group->isNotEmpty())
                <h4>{{ $label }}</h4>
                @foreach ($group as $m)
                    @php $state = $progress[$m->id]->status ?? 'not_started'; @endphp
                    <a href="{{ route('learn.show', $m) }}" class="lr-mod {{ $m->id === $module->id ? 'on' : '' }}">
                        <span class="lr-dot {{ $state === 'completed' ? 'done' : ($state === 'in_progress' ? 'prog' : '') }}">{{ $state === 'completed' ? '✓' : ($state === 'in_progress' ? '●' : '○') }}</span>
                        <span>{{ $m->title }}</span>
                    </a>
                @endforeach
            @endif
        @endforeach
    </aside>

    <article class="lr-main">
        @if (session('status'))<div class="lr-ok">{{ session('status') }}</div>@endif

        <span class="pn-tag">{{ $module->kind === 'core' ? 'أساسي' : 'إضافي' }}@if ($module->minutes) · {{ $module->minutes }} دقيقة @endif</span>
        <h1>{{ $module->title }}</h1>

        @include('learn.blocks', ['blocks' => $module->blocks(), 'isStudent' => $isStudent, 'current' => $current])

        @if ($module->blocks() === [])
            <div class="pn-empty">المحتوى لسه بيتجهّز.</div>
        @endif

        @if ($attachments->isNotEmpty())
            <div class="lr-box">
                <h2>الملفات</h2>
                <ul class="pn-list">
                    @foreach ($attachments as $file)
                        <li class="pn-row">
                            <span>{{ $file->title }} <span class="pn-tag">{{ $file->kind === 'summary' ? 'ملخص' : strtoupper($file->kind) }}</span></span>
                            <a class="lr-ghost" href="{{ route('learn.attachments.download', $file) }}">تحميل</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($isStudent)
            <div class="lr-box">
                <h2>ملاحظاتي</h2>
                <form method="POST" action="{{ route('learn.note', $module) }}">
                    @csrf @method('PUT')
                    <textarea name="body" class="lr-ta" maxlength="10000" placeholder="اكتبي ملاحظاتك على الموديول ده...">{{ old('body', $note?->body) }}</textarea>
                    @error('body')<p class="lr-err">{{ $message }}</p>@enderror
                    <div class="lr-actions"><button type="submit" class="lr-ghost">حفظ الملاحظات</button></div>
                </form>
            </div>
        @endif

        <div class="lr-actions">
            @if ($previous)<a class="lr-ghost" href="{{ route('learn.show', $previous) }}">→ السابق</a>@endif
            @if ($isStudent && ($current?->status !== 'completed'))
                <form method="POST" action="{{ route('learn.complete', $module) }}">@csrf<button type="submit" class="btn">خلّصت الموديول ✓</button></form>
            @elseif ($isStudent)
                <span class="pn-tag">اتخلّص ✓</span>
            @endif
            @if ($next)<a class="lr-ghost" href="{{ route('learn.show', $next) }}">التالي ←</a>@endif
        </div>
    </article>
</div>

<script>
(function () {
    var root = document.getElementById('room');
    if (!root || root.dataset.student !== '1') return;

    var video = document.querySelector('video[data-track]');
    if (!video) return;

    var url = root.dataset.progressUrl, token = root.dataset.token, lastSent = 0;

    function send(position, duration, event) {
        var pct = duration ? Math.min(100, Math.round(position / duration * 100)) : 0;
        fetch(url, {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json'},
            body: JSON.stringify({position: Math.floor(position), percentage: pct, event: event}),
            keepalive: true
        }).catch(function () {});
    }

    var resume = parseInt(video.dataset.resume || '0', 10);
    video.addEventListener('loadedmetadata', function () {
        if (resume > 0 && resume < video.duration - 3) video.currentTime = resume;
    });
    video.addEventListener('timeupdate', function () {
        var now = Date.now();
        if (now - lastSent > 10000) { lastSent = now; send(video.currentTime, video.duration, 'progress'); }
    });
    video.addEventListener('pause', function () { if (!video.ended) send(video.currentTime, video.duration, 'pause'); });
    video.addEventListener('seeked', function () { send(video.currentTime, video.duration, 'seek'); });
    video.addEventListener('ended', function () {
        send(video.duration, video.duration, 'ended');
        setTimeout(function () { window.location.reload(); }, 800);
    });
})();
</script>
@endsection
