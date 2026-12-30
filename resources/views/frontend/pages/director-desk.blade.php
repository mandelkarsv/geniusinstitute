@extends('frontend.layouts.app')

@section('content')	

<!-- About Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="section-title position-relative pb-3 mb-5">
                    <h5 class="fw-bold text-primary text-uppercase">From the Director’s Desk</h5>
                    <h1 class="mb-0">Leadership Insight</h1>
                </div>
                <h1 class="mb-0">Dr.Ajit Harishchandra Palkar</h1>
                <h2 class="mb-0">Founder & Director of Genius Institute</h2>
                <p class="mb-4">“At Genius Institute, we believe that education goes beyond textbooks and examinations. Our purpose is to nurture curiosity, develop strong fundamentals, and build a mindset that empowers students to think independently and grow confidently. Every learner is unique, and our aim is to guide them toward discovering their true potential through consistent support, structured learning, and a value-driven environment.”

“We strive to make learning a joyful and transformative journey, where passion meets purpose and effort leads to excellence.”</p>
            
            </div>
            <div class="col-lg-5" style="min-height: 500px;">
                <div class="position-relative h-100">
                    <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="{{ asset('frontend/img/director.jpg') }}" style="object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->



@endsection 