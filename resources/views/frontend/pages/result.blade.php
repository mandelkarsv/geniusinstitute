@extends('frontend.layouts.app')

@section('content')	


<!-- About Start -->
<div class="container-fluid wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-12">
                <div class="section-title position-relative pb-3 mb-5">
                    <h5 class="fw-bold text-primary text-uppercase">Our Shining Stars</h5>
                    <h1 class="mb-0">Excellence in  CET, JEE, NEET & State Board Results</h1>
                </div>
                @foreach($results as $result)
                    <a href="{{ route('frontend.result-detail', $result->id) }}" class="text-decoration-none">
                        <div class="year-box">{{ $result->year }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
<!-- About End -->





@endsection 