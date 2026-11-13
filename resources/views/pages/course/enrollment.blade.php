@extends('layouts.app')

@section('title', 'Kelas Saya')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Kelas Saya</h1>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>
                <h2 class="section-title">Semua Kelas</h2>
                <p class="section-lead">
                    Daftar semua kelas yang telah anda miliki.
                </p>


                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">

                        </div>
                    </div>
                </div>
        </section>

        @forelse ($enrolledCourses as $course)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="course-card">
                    <h3>{{ $course->title }}</h3>
                    <p>{!! nl2br(e(Str::limit($course->description, 150, ' ...', true))) !!}</p>
                    <div class="course-progress mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small">Progress belajar</span>
                            <span class="small font-weight-bold">{{ $course->progress_percentage }}%</span>
                        </div>
                        <div class="progress" role="progressbar" style="height: 10px;"
                            aria-label="Progress kursus {{ $course->title }}"
                            aria-valuenow="{{ $course->progress_percentage }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-success" style="width: {{ $course->progress_percentage }}%"></div>
                        </div>
                        <small class="text-muted">
                            {{ $course->completed_lessons_count }} dari {{ $course->lessons_count }} pelajaran selesai
                        </small>
                    </div>
                    <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-primary btn-block">Lanjutkan
                        Belajar</a>
                </div>
            </div>
        @empty
            <section id="kelas-kursus" class="py-5">
                <div class="text-center homepage-section-header">
                    <h2 class="homepage-section-title">Kelas masih kosong</h2>
                    <p class="homepage-section-lead">
                        Pilih program belajar yang sesuai dengan minat Anda.
                    </p>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">Cari kelas</a>
                </div>
            </section>
        @endforelse
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    <script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>


    <!-- Page Specific JS File -->
@endpush
