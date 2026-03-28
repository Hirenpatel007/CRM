@props([
    'src' => null,
    'name' => '',
    'size' => 36,
    'class' => '',
])

@if($src)
    <img src="{{ $src }}"
         alt="{{ $name }}"
         style="width:{{ $size }}px;height:{{ $size }}px;border-radius:50%;object-fit:cover;"
         class="{{ $class }}"
         loading="lazy">
@else
    <div style="width:{{ $size }}px;height:{{ $size }}px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:{{ $size * 0.4 }}px;font-weight:600;"
         class="{{ $class }}">
        {{ get_initials($name) }}
    </div>
@endif