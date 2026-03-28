@props([
    'action',
    'method' => 'DELETE',
    'message' => 'Are you sure you want to delete this item?',
    'buttonClass' => 'btn btn-ghost btn-icon btn-sm text-danger',
    'icon' => 'fas fa-trash',
    'label' => '',
])

<form method="POST" action="{{ $action }}" style="display:inline;"
      onsubmit="return confirm('{{ $message }}')">
    @csrf
    @method($method)
    <button type="submit" class="{{ $buttonClass }}" title="{{ $label ?: 'Delete' }}">
        <i class="{{ $icon }}"></i>
        @if($label) {{ $label }} @endif
    </button>
</form>