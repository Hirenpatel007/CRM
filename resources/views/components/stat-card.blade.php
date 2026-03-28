@props([
    'title',
    'value',
    'icon' => 'fas fa-chart-bar',
    'color' => 'primary',
    'change' => null,
    'changeDirection' => 'up',
    'changeText' => '',
])

<div class="stat-card">
    <div class="stat-card-info">
        <h3>{{ $title }}</h3>
        <div class="stat-card-value">{{ $value }}</div>
        @if($change !== null)
            <div class="stat-card-change {{ $changeDirection === 'up' ? 'positive' : 'negative' }}">
                <i class="fas fa-arrow-{{ $changeDirection }}"></i>
                {{ $change }}{{ $changeText ? ' ' . $changeText : '' }}
            </div>
        @endif
    </div>
    <div class="stat-card-icon icon-{{ $color }}">
        <i class="{{ $icon }}"></i>
    </div>
</div>