@extends('layouts.panel')
@section('title', 'لوحة الطالب')

@section('content')
    <h1>أهلاً يا {{ $user->name }}</h1>
    <p class="pn-sub">ده تقدّمك في NexBit.</p>

    {{-- الأرقام --}}
    <div class="pn-grid pn-stats">
        <div class="pn-card pn-stat"><div class="num">{{ $stats['courses'] }}</div><div class="lbl">كورساتي</div></div>
        <div class="pn-card pn-stat"><div class="num">{{ $stats['average'] }}%</div><div class="lbl">متوسط التقدّم</div></div>
        <div class="pn-card pn-stat"><div class="num">{{ $stats['modules_done'] }}</div><div class="lbl">موديولات خلّصتها</div></div>
        <div class="pn-card pn-stat"><div class="num">{{ $stats['certificates'] }}</div><div class="lbl">شهاداتي</div></div>
    </div>

    {{-- كمّل من حيث وقفت --}}
    <h2>كمّل من حيث وقفت</h2>
    @if ($continue)
        <div class="pn-card pn-resume">
            <div class="pn-row" style="flex-wrap: wrap;">
                <div>
                    <div class="pn-muted">{{ $continue['course']?->title }} · السيشن {{ $continue['session']->number }}</div>
                    <div style="font-size: 20px; font-weight: 700;">{{ $continue['module']->title }}</div>
                    @if ($continue['state'] === 'resume')
                        <div class="pn-muted">وقفت عند {{ sprintf('%02d:%02d', intdiv($continue['position'], 60), $continue['position'] % 60) }} · {{ $continue['percentage'] }}%</div>
                    @else
                        <div class="pn-muted">لسه ما بدأتهوش</div>
                    @endif
                </div>
                <a class="btn" href="{{ route('learn.show', $continue['module']) }}">{{ $continue['state'] === 'resume' ? 'كمّل' : 'ابدأ' }}</a>
            </div>
            <div class="pn-bar"><i style="width: {{ $continue['percentage'] }}%"></i></div>
        </div>
    @else
        <div class="pn-empty">مفيش موديول متاح دلوقتي. لما تنضم لمجموعة وتتنشر سيشن، هتظهر هنا.</div>
    @endif

    {{-- كورساتي --}}
    <h2>كورساتي</h2>
    @forelse ($courses as $item)
        <div class="pn-card" style="margin-bottom: 12px;">
            <div class="pn-row">
                <strong>{{ $item['course']->title }}</strong>
                <span class="pn-tag">{{ $item['progress']['done'] }} / {{ $item['progress']['total'] }} موديول أساسي</span>
            </div>
            <div class="pn-bar"><i style="width: {{ $item['progress']['percentage'] }}%"></i></div>
            <div class="pn-muted">{{ $item['progress']['percentage'] }}% مكتمل</div>
        </div>
    @empty
        <div class="pn-empty">لسه مش مسجّلة في كورس. الانضمام بكود الكوهورت بيسجّلك في كورسه.</div>
    @endforelse

    <div class="pn-grid pn-cols">
        <div>
            <h2>مفاهيم محتاجة مراجعة</h2>
            @forelse ($review as $item)
                @if ($loop->first)<ul class="pn-list">@endif
                    <li>
                        <a href="{{ route('learn.show', $item->module) }}">
                            <span class="pn-warn">●</span> {{ $item->module->title }}
                            <div class="pn-muted">السيشن {{ $item->module->session->number }} · راجعي الموديول</div>
                        </a>
                    </li>
                @if ($loop->last)</ul>@endif
            @empty
                <div class="pn-empty">مفيش حاجة محتاجة مراجعة. كمّلي كده!</div>
            @endforelse
        </div>

        <div>
            <h2>مجموعاتي</h2>
            @forelse ($cohorts as $cohort)
                @if ($loop->first)<ul class="pn-list">@endif
                    <li>
                        <strong>{{ $cohort->name }}</strong>
                        <div class="pn-muted">
                            {{ $cohort->course?->title }}
                            @if ($cohort->teacher) · المدرّس: {{ $cohort->teacher->name }} @endif
                        </div>
                    </li>
                @if ($loop->last)</ul>@endif
            @empty
                <div class="pn-empty">مفيش مجموعات.</div>
            @endforelse
        </div>

        <div>
            <h2>شهاداتي</h2>
            @forelse ($certificates as $certificate)
                @if ($loop->first)<ul class="pn-list">@endif
                    <li>
                        <strong>{{ $certificate->course?->title }}</strong>
                        <div class="pn-muted">{{ $certificate->certificate_number }} · {{ $certificate->issued_at?->format('Y-m-d') }}</div>
                    </li>
                @if ($loop->last)</ul>@endif
            @empty
                <div class="pn-empty">هتظهر شهادتك هنا لما تخلّصي كورس.</div>
            @endforelse
        </div>
    </div>
@endsection
