@extends('layouts.app')
@section('title', 'Order Item')
@section('subtitle', 'Items')
@section('content')

    <div class="row">
        @if (isset($viewData['success']))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ $viewData['success'] }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @foreach ($viewData['orderItems'] as $orderItem)
            <div class="col-md-4 col-lg-3 mb-2">
                <div class="card">
                    <img src="https://laravel.com/img/logotype.min.svg" class="card-img-top img-card">
                    <div class="card-body text-center">
                        <a href="{{ route('orderItem.show', $viewData['orderItem']['id']) }}"
                            class="btn bg-primary text-white">{{ $orderItem['id'] }}</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
