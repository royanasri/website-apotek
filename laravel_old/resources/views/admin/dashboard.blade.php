@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title">Total Products</h5>
                <h2 class="display-4">{{ $stats['total_products'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title">Categories</h5>
                <h2 class="display-4">{{ $stats['total_categories'] }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection
