@extends('layouts.dashboard')
@section('page_title', 'Pesanan')
@section('content')
<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <select name="status" class="form-select w-auto" aria-label="Status">
        <option value="">Semua status</option>
        @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected($status === $s->value)>{{ $s->label() }}</option>@endforeach
    </select>
    <input type="date" name="date" value="{{ $date }}" class="form-control w-auto" aria-label="Tanggal">
    <button class="btn btn-outline-dark">Filter</button>
</form>
@include('partials.order-rows', ['showRoute' => $area . '.orders.show'])
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
