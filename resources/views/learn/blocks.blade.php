@foreach ($blocks as $block)
    @switch($block['type'] ?? null)
        @case('heading')
            @if (($block['level'] ?? 2) === 3)<h3 class="lr-h3">{{ $block['text'] }}</h3>@else<h2 class="lr-h2">{{ $block['text'] }}</h2>@endif
            @break

        @case('text')
            <div class="lr-text">{!! \Illuminate\Support\Str::markdown($block['body'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
            @break

        @case('list')
            @if (! empty($block['ordered']))
                <ol class="lr-list">@foreach ($block['items'] as $item)<li>{{ $item }}</li>@endforeach</ol>
            @else
                <ul class="lr-list">@foreach ($block['items'] as $item)<li>{{ $item }}</li>@endforeach</ul>
            @endif
            @break

        @case('code')
            <pre class="lr-code" dir="ltr"><code>{{ $block['code'] }}</code></pre>
            @break

        @case('image')
            @if (\App\Support\ModuleBlocks::isSafeUrl($block['src']))
                <figure class="lr-fig">
                    <img src="{{ $block['src'] }}" alt="{{ $block['alt'] }}" loading="lazy">
                    @if (! empty($block['caption']))<figcaption>{{ $block['caption'] }}</figcaption>@endif
                </figure>
            @endif
            @break

        @case('video')
            @if (\App\Support\ModuleBlocks::isSafeUrl($block['src']))
                <figure class="lr-fig">
                    <video controls preload="metadata" playsinline
                           @if ($isStudent) data-track data-resume="{{ $current?->last_position ?? 0 }}" @endif
                           src="{{ $block['src'] }}"></video>
                    @if (! empty($block['title']))<figcaption>{{ $block['title'] }}</figcaption>@endif
                </figure>
            @endif
            @break

        @case('callout')
            <div class="lr-callout lr-{{ $block['variant'] }}">
                <strong>{{ ['note' => 'ملحوظة', 'tip' => 'نصيحة', 'warning' => 'تنبيه'][$block['variant']] ?? '' }}</strong>
                {!! \Illuminate\Support\Str::markdown($block['body'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
            @break

        @case('summary')
            <div class="lr-summary">
                <strong>{{ $block['title'] ?? 'الملخص' }}</strong>
                {!! \Illuminate\Support\Str::markdown($block['body'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
            @break
    @endswitch
@endforeach
