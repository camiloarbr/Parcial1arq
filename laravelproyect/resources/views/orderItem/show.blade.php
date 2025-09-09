@extends('layouts.app')
@section('content')
    <div class="card mb-3">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="https://laravel.com/img/logotype.min.svg" class="img-fluid rounded-start">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title">
                        Item id: {{ $viewData['orderItem']['id'] }}
                    </h5>
                    <p class="card-text">Order Item quantity: {{ $viewData['orderItem']['quantity'] }}</p>
                    <p class="card-text">Order item unit price: {{ $viewData['orderItem']['unitPrice'] }}</p>
                    <form action="{{ route('orderItem.destroy', $viewData['orderItem']['id']) }}" method="POST"
                        style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this item?')">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
