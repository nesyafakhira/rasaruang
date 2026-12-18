@props(['label', 'id'])

<div class="card border-0 shadow-sm h-100">
    <div class="card-body">
        <div class="text-secondary small">{{ $label }}</div>
        <div id="{{ $id }}" class="fs-3 fw-bold">-</div>
    </div>
</div>
