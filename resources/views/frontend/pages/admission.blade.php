@extends('frontend.layouts.app')

@section('content')	

@php
    $currentYear = date('Y');
    $academicYear = $currentYear . '-' . substr($currentYear + 1, -2);
@endphp

<!-- About Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="section-title position-relative pb-3 mb-5">
                    <h5 class="fw-bold text-primary text-uppercase">Admissions Open {{ $academicYear }}</h5>
                    <h1 class="mb-0">Unlock Your True Potential with Expert Mentors for JEE & NEET.</h1>
                </div>
                <p class="mb-4">Learn smarter, not harder. Get mentor-led sessions, in-depth concept breakdowns, and daily progress tracking designed for serious achievers.</p>
                <div class="row g-0 mb-3">
                    <div class="col-sm-6 wow zoomIn" data-wow-delay="0.2s">
                        <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>Expert Faculty</h5>
                        <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>Small Batches</h5>
                    </div>
                    <div class="col-sm-6 wow zoomIn" data-wow-delay="0.4s">
                        <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>85% Success rate</h5>
                        <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>Student Success</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s">
                    <a href="/admission" class="btn btn-primary py-2 px-4 ms-3">Apply Now</a>
                </div>
            </div>
            <div class="col-lg-5" style="min-height: 500px;">
                <div class="position-relative h-100">
                    <img class="position-absolute w-100 h-100 rounded wow zoomIn"
                    data-wow-delay="0.9s"
                    src="{{ asset('frontend/img/admission1.jpeg') }}"
                    alt="Genius Institute Ratnagiri admission and coaching"
                    style="object-fit: cover;"> 
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->



@endsection 