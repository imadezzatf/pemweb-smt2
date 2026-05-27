@extends('layouts.index')
@section('content')

<div class="container mt-4">
    <div class="row g-2">
        @foreach ($ar_staff as $row)
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('img/nf.png') }}" class="card-img-top" alt="...">

                <div class="card-body">
                    <h5 class="card-title">{{ $row->nama }}</h5>
                    <p class="card-text">{{ $row->nip }}</p>
                    <p class="card-text">{{ $row->gender }}</p>
                    <a href="#" class="btn btn-primary">Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection