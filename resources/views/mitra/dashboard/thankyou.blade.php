@extends('layouts.main')

@section('title', 'Terima Kasih')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-center align-items-center" style="height: 70vh;">
        <div class="text-center">
            <h1 class="mb-4">🎉 Terima Kasih!</h1>
            <p class="lead">Kami menghargai partisipasi Anda dalam survei kepuasan mitra.</p>
            <a href="{{ route('survey.main') }}" class="btn btn-primary mt-4">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
