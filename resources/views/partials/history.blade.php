<h2 class="h6 mt-4">Riwayat status</h2>
<ul class="list-unstyled small mb-0">
    @foreach ($order->histories as $h)
        <li class="mb-1">
            {{ $h->created_at?->format('d/m H:i') }} —
            {{ $h->old_status ? \App\Enums\OrderStatus::from($h->old_status)->label() . ' → ' : '' }}<strong>{{ \App\Enums\OrderStatus::from($h->new_status)->label() }}</strong>
            oleh {{ $h->changer?->name ?? 'sistem' }}@if ($h->notes) <span class="text-secondary">({{ $h->notes }})</span>@endif
        </li>
    @endforeach
</ul>
