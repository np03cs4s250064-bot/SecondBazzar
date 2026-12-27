{{-- $bars = [[label, value], ...], $hi = highlighted label, $unit = y-axis suffix --}}
@php($max = max(array_column($bars, 1)))
<div class="chart">
    <div class="y">@foreach ([1, .75, .5, .25, 0] as $f)<span>{{ $f ? round($max * $f).$unit : 0 }}</span>@endforeach</div>
    <div class="bars">
        @foreach ($bars as [$label, $v])
            <div class="bar-col">
                <div class="bar {{ $label === $hi ? 'hi' : '' }}" style="height: {{ round($v / $max * 100) }}%">
                    @if ($label === $hi)<em>{{ $tip }}</em>@endif
                </div>
                <small>{{ $label }}</small>
            </div>
        @endforeach
    </div>
</div>
