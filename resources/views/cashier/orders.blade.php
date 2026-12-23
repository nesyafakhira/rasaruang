@extends('layouts.dashboard')
@section('page_title', $title)
@section('content')
<div data-live data-interval="5000">
    @include('partials.order-rows', ['showRoute' => 'cashier.orders.show'])
</div>
@endsection
