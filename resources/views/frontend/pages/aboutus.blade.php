@extends('frontend.layouts.app')

@section('content')

<!-- About Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">

            <div class="col-lg-7">
                <div class="section-title position-relative pb-3 mb-5">
                    <h5 class="fw-bold text-primary text-uppercase">About Us</h5>
                    <h1 class="mb-0">Leading Coaching Institute in Ratnagiri</h1>
                </div>

                <p class="mb-4">
                    Genius Institute was established in 2021 with a vision to provide quality education
                    and comprehensive coaching for competitive exams like IIT-JEE, NEET, and MHT-CET.
                    Our focus is to nurture students' potential through personalized attention and
                    innovative teaching.
                </p>

                <p class="mb-4">
                    With experienced faculty, interactive learning methods, and continuous performance
                    tracking, we ensure each student is guided towards success with confidence and clarity.
                </p>

                <div class="row g-0 mb-3">
                    <div class="col-sm-6 wow zoomIn" data-wow-delay="0.2s">
                        <h5 class="mb-3">
                            <i class="fa fa-check text-primary me-3"></i>Excellence
                        </h5>

                        <h5 class="mb-3">
                            <i class="fa fa-check text-primary me-3"></i>Innovation
                        </h5>
                    </div>

                    <div class="col-sm-6 wow zoomIn" data-wow-delay="0.4s">
                        <h5 class="mb-3">
                            <i class="fa fa-check text-primary me-3"></i>Personalized Mentorship
                        </h5>

                        <h5 class="mb-3">
                            <i class="fa fa-check text-primary me-3"></i>Student Success
                        </h5>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s">
                    <div class="bg-primary d-flex align-items-center justify-content-center rounded"
                        style="width: 60px; height: 60px;">
                        <i class="bi bi-telephone text-white"></i>
                    </div>

                    <div class="ps-4">
                        <h5 class="mb-2">Call to ask any question</h5>
                        <h4 class="text-primary mb-0">+91 9657202326</h4>
                    </div>
                </div>
            </div>

            <div class="col-lg-5" style="min-height: 500px;">
                <div class="position-relative h-100">
                    <img
                        class="position-absolute w-100 h-100 rounded wow zoomIn"
                        data-wow-delay="0.9s"
                        src="{{ asset('frontend/img/about.jpg') }}"
                        alt="Genius Institute Ratnagiri coaching institute campus"
                        style="object-fit: cover;">
                </div>
            </div>

        </div>
    </div>
</div>
<!-- About End -->


<!-- Campus Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">

        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto"
            style="max-width: 600px;">
            <h2 class="mb-0">Our Campus</h2>
        </div>

        <div class="row g-5">

            <!-- Library -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                <div class="team-item bg-light rounded overflow-hidden">

                    <div class="team-img position-relative overflow-hidden">
                        <img
                            class="img-fluid w-100"
                            src="{{ asset('frontend/img/library.jpg') }}"
                            alt="Study library at Genius Institute Ratnagiri">
                    </div>

                    <div class="text-center py-4">
                        <h4 class="text-primary">Study Library</h4>
                        <p class="text-uppercase m-0">
                            A calm reading space stocked with curated books to spark curiosity.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Digital Classroom -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                <div class="team-item bg-light rounded overflow-hidden">

                    <div class="team-img position-relative overflow-hidden">
                        <img
                            class="img-fluid w-100"
                            src="{{ asset('frontend/img/digital-classroom.jpg') }}"
                            alt="Digital classroom at Genius Institute Ratnagiri">
                    </div>

                    <div class="text-center py-4">
                        <h4 class="text-primary">Digital Classrooms</h4>
                        <p class="text-uppercase m-0">
                            Age-appropriate technology and interactive learning.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Hostel -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.9s">
                <div class="team-item bg-light rounded overflow-hidden">

                    <div class="team-img position-relative overflow-hidden">
                        <img
                            class="img-fluid w-100"
                            src="{{ asset('frontend/img/hostel.jpg') }}"
                            alt="Hostel facility for Genius Institute students in Ratnagiri">
                    </div>

                    <div class="text-center py-4">
                        <h4 class="text-primary">Hostel Facility</h4>
                        <p class="text-uppercase m-0">
                            Comfortable, supervised accommodation with structured routines.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
<!-- Campus End -->


<!-- Service Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">

        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto"
            style="max-width: 600px;">
            <h5 class="fw-bold text-primary text-uppercase">Our Care</h5>
            <h2 class="mb-0">Personalized Support for Every Child</h2>
        </div>

        <div class="row g-5">

            <!-- Guided Mentorship -->
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.3s">
                <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">

                    <div class="service-icon">
                        <i class="fas fa-chalkboard-teacher text-white"></i>
                    </div>

                    <h4 class="mb-3">Guided Mentorship</h4>

                    <p class="m-0">
                        Regular one-on-one time with educators to set goals and track progress.
                    </p>

                    <a class="btn btn-lg btn-primary rounded" href="#">
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>


            <!-- Personalized Attention -->
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.6s">
                <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">

                    <div class="service-icon">
                        <i class="fas fa-user text-white"></i>
                    </div>

                    <h4 class="mb-3">Personalized Attention</h4>

                    <p class="m-0">
                        Tailored learning plans that address strengths and areas for growth.
                    </p>

                    <a class="btn btn-lg btn-primary rounded" href="#">
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>


            <!-- Individualized Guidance -->
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.9s">
                <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">

                    <div class="service-icon">
                        <i class="fas fa-compass text-white"></i>
                    </div>

                    <h4 class="mb-3">Individualized Guidance</h4>

                    <p class="m-0">
                        Practical strategies for home routines, learning habits, and emotional regulation.
                    </p>

                    <a class="btn btn-lg btn-primary rounded" href="#">
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>


            <!-- Performance Assessments -->
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.3s">
                <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">

                    <div class="service-icon">
                        <i class="fas fa-clipboard-check text-white"></i>
                    </div>

                    <h4 class="mb-3">Performance Assessments</h4>

                    <p class="m-0">
                        Ongoing, constructive feedback focused on development, not comparison.
                    </p>

                    <a class="btn btn-lg btn-primary rounded" href="#">
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>


            <!-- Parent Connect -->
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.6s">
                <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">

                    <div class="service-icon">
                        <i class="fas fa-users text-white"></i>
                    </div>

                    <h4 class="mb-3">Parent Connect</h4>

                    <p class="m-0">
                        Regular updates, meetings, and practical tips so parents stay part of the learning journey.
                    </p>

                    <a class="btn btn-lg btn-primary rounded" href="#">
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>
<!-- Service End -->

@endsection