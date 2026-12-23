@props(['status'])
@php $s = $status instanceof \App\Enums\OrderStatus ? $status : \App\Enums\OrderStatus::from($status); @endphp
<span class="badge {{ $s->badge() }}">{{ $s->label() }}</span>
