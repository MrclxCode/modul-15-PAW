@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h4>{{ $pageTitle }}</h4>
    <hr>
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label fw-bold">Nama</label>
                <p class="form-control-plaintext">{{ Auth::user()->name }}</p>
            </div>
            <div class="mb-0">
                <label class="form-label fw-bold">Email</label>
                <p class="form-control-plaintext">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
</div>

    {{-- @include('default') --}}
@endsection
