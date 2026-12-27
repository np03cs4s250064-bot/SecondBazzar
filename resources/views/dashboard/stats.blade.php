<div class="stats">
    @foreach ($stats as [$label, $value, $icon, $note, $kind])
        <div class="stat">
            <div class="stat-top"><small>{{ $label }}</small><span class="stat-ico">@include('dashboard.icon', ['n' => $icon])</span></div>
            <strong>{{ $value }}</strong>
            <div class="stat-note">
                @if ($kind !== 'plain')<span class="delta {{ $kind }}">{{ $kind === 'up' ? '↗' : '↘' }} {{ $note[0] }}</span> {{ $note[1] }}@else{{ $note }}@endif
            </div>
        </div>
    @endforeach
</div>
