@extends('layouts.error')

@section('title', '404')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="page-error">
        <div class="page-inner">
            {{-- <img src="{{ asset('img/server-error.png') }}" alt="logo" width="300" class="mb-4"> --}}
            <h1>404</h1>
            <div class="page-description">
                Ups, Halaman tidak ditemukan.
            </div>
            <div class="page-search">
                <div class="mt-3">
                    <a href="/">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->

    <!-- Page Specific JS File -->
@endpush
