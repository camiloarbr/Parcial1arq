@extends('layouts.app')
@section('title', 'Create')
@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Create an Order Item</div>
                    <div class="card-body">
                        @if ($errors->any())
                            <ul id="errors" class="alert alert-danger list-unstyled">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <form method="POST" action="{{ route('orderItem.save') }}">
                            @csrf
                            <input type="text" class="form-control mb-2" placeholder="Enter item quntity" name="quantity"
                                value="{{ old('quantity') }}" />
                            <input type="text" class="form-control mb-2" placeholder="Enter unit price" name="unitPrice"
                                value="{{ old('unitPrice') }}" />
                            <input type="submit" class="btn btn-primary" value="Send" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
