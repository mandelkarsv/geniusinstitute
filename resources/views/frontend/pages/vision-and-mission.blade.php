@extends('frontend.layouts.app')

@section('content')	


<!-- About Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="section-title position-relative pb-3 mb-5">
                    <h5 class="fw-bold text-primary text-uppercase">Vision & Mission</h5>
                   
                </div>
                <h1 class="mb-0">Vision</h1>
                <p class="mb-4">We are committed to using innovative teaching methods to offer the best IIT-JEE, NEET & MHT-CET coaching in Ratnagiri. Our goal is to ensure every student flourishes and experiences education that creates a lasting impact on their success.</p>
                <h1 class="mb-0">Mission</h1>
                <p class="mb-4">Each student is different, and we focus on providing personalized attention and guidance to their uniqueness. Through the best IIT-JEE, NEET & MHT-CET classes in Ratnagiri, we aim to strengthen individual skills and help students reach their academic goals.</p>
                <h1 class="mb-0">Values</h1>
                <p class="mb-4">Our commitment to excellence, integrity, and dedication shapes everything we do. One of the top institutes in Ratnagiri, we strive to empower students and guide them toward a successful future.</p>

            </div>
            <div class="col-lg-5" style="min-height: 500px;">
                <div class="position-relative h-100">
                    <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="{{ asset('frontend/img/visionmission.jpg') }}" style="object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->



@endsection 