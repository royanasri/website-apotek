@extends('layouts.frontend')
@section('title', 'Login')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5" data-aos="zoom-in">
            <div class="card border-0 shadow-lg rounded-4 p-4">
                <div class="card-body">
                    <h3 class="text-center mb-4">Login Sistem</h3>
                    <form action="/login" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-lg" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg mt-3">Masuk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
