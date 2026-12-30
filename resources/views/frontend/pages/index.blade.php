@extends('frontend.layouts.app')

@section('content')

<!-- Header Carousel Start -->
<div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

    <div class="carousel-inner">

        <div class="carousel-item active">
            <img class="w-100"
                 src="{{ asset('frontend/img/cs6.jpg') }}"
                 alt="Genius Institute coaching classroom in Ratnagiri">

            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                <div class="p-3" style="max-width: 900px;">
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <img class="w-100"
                 src="{{ asset('frontend/img/cs3.jpg') }}"
                 alt="Genius Institute coaching classroom in Ratnagiri">

            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                <div class="p-3" style="max-width: 900px;">
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <img class="w-100"
                 src="{{ asset('frontend/img/cs5.jpg') }}"
                 alt="Genius Institute students learning in Ratnagiri">

            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                <div class="p-3" style="max-width: 900px;">
                </div>
            </div>
        </div>

    </div>

    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#header-carousel"
            data-bs-slide="prev">

        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>

    </button>

    <button class="carousel-control-next"
            type="button"
            data-bs-target="#header-carousel"
            data-bs-slide="next">

        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>

    </button>

</div>
<!-- Header Carousel End -->


<!-- Facts Start -->
<div class="container-fluid facts py-1 pt-lg-0">

    <div class="container py-5 pt-lg-0">

        <div class="row gx-0">

            <!-- Students -->
            <div class="col-lg-4 wow zoomIn" data-wow-delay="0.1s">

                <div class="bg-primary shadow d-flex align-items-center justify-content-center p-4"
                     style="height: 150px;">

                    <div class="bg-white d-flex align-items-center justify-content-center rounded mb-2"
                         style="width: 60px; height: 60px;">

                        <i class="fa fa-users text-primary"></i>

                    </div>

                    <div class="ps-4">

                        <h5 class="text-white mb-0">
                            Students Enrolled
                        </h5>

                        <h3 class="text-white mb-0">
                            <span data-toggle="counter-up">1000</span>+
                        </h3>

                    </div>

                </div>

            </div>


            <!-- Years -->
            <div class="col-lg-4 wow zoomIn" data-wow-delay="0.3s">

                <div class="bg-light shadow d-flex align-items-center justify-content-center p-4"
                     style="height: 150px;">

                    <div class="bg-primary d-flex align-items-center justify-content-center rounded mb-2"
                         style="width: 60px; height: 60px;">

                        <i class="fa fa-check text-white"></i>

                    </div>

                    <div class="ps-4">

                        <h5 class="text-primary mb-0">
                            Years of Commitment
                        </h5>

                        <h3 class="mb-0">
                            <span data-toggle="counter-up">6</span>+
                        </h3>

                    </div>

                </div>

            </div>


            <!-- Google Rating -->
            <div class="col-lg-4 wow zoomIn" data-wow-delay="0.6s">

                <div class="bg-primary shadow d-flex align-items-center justify-content-center p-4"
                     style="height: 150px;">

                    <div class="bg-white d-flex align-items-center justify-content-center rounded mb-2"
                         style="width: 60px; height: 60px;">

                        <i class="fa fa-award text-primary"></i>

                    </div>

                    <div class="ps-4">

                        <h5 class="text-white mb-0">
                            Google Ratings
                        </h5>

                        <h3 class="text-white mb-0">
                            <span data-toggle="counter-up">4.7</span>+
                        </h3>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- Facts End -->


<!-- About Start -->
<div class="container-fluid py-5 wow fadeInUp"
     data-wow-delay="0.1s">

    <div class="container py-5">

        <div class="row g-5">

            <div class="col-lg-7">

                <div class="section-title position-relative pb-3 mb-5">

                    <h5 class="fw-bold text-primary text-uppercase">
                        About Us
                    </h5>

                    <!-- ONLY H1 ON THIS PAGE -->
                    <h1 class="mb-0">
                        Genius Institute - JEE, NEET & MHT-CET Coaching in Ratnagiri
                    </h1>

                </div>

                <p class="mb-4">
                    Genius Institute was established in 2021 with a vision to provide
                    quality education and comprehensive coaching for competitive exams
                    like IIT-JEE, NEET, and MHT-CET. Our focus is to nurture students'
                    potential through personalized attention and innovative teaching.
                </p>

                <p class="mb-4">
                    With experienced faculty, interactive learning methods, and
                    continuous performance tracking, we ensure each student is guided
                    towards success with confidence and clarity.
                </p>


                <div class="row g-0 mb-3">

                    <div class="col-sm-6 wow zoomIn"
                         data-wow-delay="0.2s">

                        <h5 class="mb-3">
                            <i class="fa fa-check text-primary me-3"></i>
                            Excellence
                        </h5>

                        <h5 class="mb-3">
                            <i class="fa fa-check text-primary me-3"></i>
                            Innovation
                        </h5>

                    </div>


                    <div class="col-sm-6 wow zoomIn"
                         data-wow-delay="0.4s">

                        <h5 class="mb-3">
                            <i class="fa fa-check text-primary me-3"></i>
                            Personalized Mentorship
                        </h5>

                        <h5 class="mb-3">
                            <i class="fa fa-check text-primary me-3"></i>
                            Student Success
                        </h5>

                    </div>

                </div>


                <div class="d-flex align-items-center mb-4 wow fadeIn"
                     data-wow-delay="0.6s">

                    <div class="bg-primary d-flex align-items-center justify-content-center rounded"
                         style="width: 60px; height: 60px;">

                        <i class="bi bi-telephone text-white"></i>

                    </div>

                    <div class="ps-4">

                        <h5 class="mb-2">
                            Call to ask any question
                        </h5>

                        <h4 class="text-primary mb-0">
                            +91 9657202326
                        </h4>

                    </div>

                </div>


                <a href="/about-us"
                   class="btn btn-primary py-3 px-5 mt-3 wow zoomIn"
                   data-wow-delay="0.9s">

                    Know More

                </a>

            </div>


            <div class="col-lg-5"
                 style="min-height: 500px;">

                <div class="position-relative h-100">

                    <img class="position-absolute w-100 h-100 rounded wow zoomIn"
                         data-wow-delay="0.9s"
                         src="{{ asset('frontend/img/about.jpg') }}"
                         alt="Genius Institute coaching institute in Ratnagiri"
                         style="object-fit: cover;">

                </div>

            </div>

        </div>

    </div>

</div>
<!-- About End -->


<!-- Features Start -->
<div class="container-fluid py-5 wow fadeInUp"
     data-wow-delay="0.1s">

    <div class="container py-5">

        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto"
             style="max-width: 600px;">

            <h5 class="fw-bold text-primary text-uppercase">
                Unique Approach
            </h5>

            <h2 class="mb-0">
                What Makes Us Different?
            </h2>

            <h4>
                A learning experience that goes beyond books, focused on growth,
                values, and lifelong success.
            </h4>

        </div>


        <div class="row g-5">

            <!-- Left -->
            <div class="col-lg-4">

                <div class="row g-5">

                    <div class="col-12 wow zoomIn"
                         data-wow-delay="0.2s">

                        <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3"
                             style="width: 60px; height: 60px;">

                            <i class="fa fa-bullseye text-white"></i>

                        </div>

                        <h3>Career Counseling</h3>

                        <p class="mb-0">
                            Personalized guidance to help students and parents
                            plan successful career paths.
                        </p>

                    </div>


                    <div class="col-12 wow zoomIn"
                         data-wow-delay="0.6s">

                        <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3"
                             style="width: 60px; height: 60px;">

                            <i class="fa fa-graduation-cap text-white"></i>

                        </div>

                        <h3>Knowledge with Values</h3>

                        <p class="mb-0">
                            We blend academics with moral values, shaping
                            disciplined and responsible individuals.
                        </p>

                    </div>

                </div>

            </div>


            <!-- Feature Image -->
            <div class="col-lg-4 wow zoomIn"
                 data-wow-delay="0.9s"
                 style="min-height: 350px;">

                <div class="position-relative h-100">

                    <img class="position-absolute w-100 h-100 rounded wow zoomIn"
                         data-wow-delay="0.1s"
                         src="{{ asset('frontend/img/feature.jpg') }}"
                         alt="Genius Institute learning and teaching approach"
                         style="object-fit: cover;">

                </div>

            </div>


            <!-- Right -->
            <div class="col-lg-4">

                <div class="row g-5">

                    <div class="col-12 wow zoomIn"
                         data-wow-delay="0.4s">

                        <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3"
                             style="width: 60px; height: 60px;">

                            <i class="fa fa-users-cog text-white"></i>

                        </div>

                        <h3>Experienced Faculties</h3>

                        <p class="mb-0">
                            Guidance from IIT and NIT experts who inspire
                            and mentor every student personally.
                        </p>

                    </div>


                    <div class="col-12 wow zoomIn"
                         data-wow-delay="0.8s">

                        <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3"
                             style="width: 60px; height: 60px;">

                            <i class="fa fa-chalkboard-teacher text-white"></i>

                        </div>

                        <h3>Expert Monthly Sessions</h3>

                        <p class="mb-0">
                            Free monthly expert sessions to expose students
                            to real-world insights and inspiration.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- Features End -->


<!-- Courses Start -->
<div class="container-fluid py-5 wow fadeInUp"
     data-wow-delay="0.1s">

    <div class="container py-5">

        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto"
             style="max-width: 600px;">

            <h5 class="fw-bold text-primary text-uppercase">
                Our Courses
            </h5>

            <h2 class="mb-0">
                JEE, NEET & MHT-CET Coaching Courses
            </h2>

        </div>


        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-4">


            <!-- IIT-JEE -->
            <div class="col">

                <div class="blog-item bg-light rounded overflow-hidden h-100">

                    <div class="p-3">

                        <h3 class="mb-2">
                            IIT-JEE
                        </h3>

                        <p class="small">
                            The IIT-JEE course equips students with the problem-solving
                            skills and foundational knowledge required for JEE Advanced.
                            Join one of the best coaching programs in Ratnagiri!
                        </p>

                        <a class="text-uppercase small" href="">
                            Read More
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>


            <!-- NEET -->
            <div class="col">

                <div class="blog-item bg-light rounded overflow-hidden h-100">

                    <div class="p-3">

                        <h3 class="mb-2">
                            NEET
                        </h3>

                        <p class="small">
                            The NEET course thoroughly prepares students for the
                            NEET-UG exam by emphasizing essential concepts and
                            developing strong understanding of the prescribed syllabus.
                        </p>

                        <a class="text-uppercase small" href="">
                            Read More
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>


            <!-- MHT-CET -->
            <div class="col">

                <div class="blog-item bg-light rounded overflow-hidden h-100">

                    <div class="p-3">

                        <h3 class="mb-2">
                            MHT-CET
                        </h3>

                        <p class="small">
                            MHT-CET course provides extensive preparation in Physics,
                            Chemistry, and Mathematics or Biology, closely aligned
                            with the Maharashtra State Board syllabus for optimal success.
                        </p>

                        <a class="text-uppercase small" href="">
                            Read More
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>


            <!-- State Board -->
            <div class="col">

                <div class="blog-item bg-light rounded overflow-hidden h-100">

                    <div class="p-3">

                        <h3 class="mb-2">
                            State Board
                        </h3>

                        <p class="small">
                            The Maharashtra State Board course is designed to provide
                            in-depth subject knowledge, systematic learning, and
                            exam-oriented preparation, helping students excel
                            academically and confidently face board examinations.
                        </p>

                        <a class="text-uppercase small" href="">
                            Read More
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>


            <!-- Foundation -->
            <div class="col">

                <div class="blog-item bg-light rounded overflow-hidden h-100">

                    <div class="p-3">

                        <h3 class="mb-2">
                            Foundation
                        </h3>

                        <p class="small">
                            A preparatory program focused on building a strong
                            academic base for 7th, 8th, 9th and 10th Std students,
                            blending school curriculum support with exposure
                            to advanced concepts.
                        </p>

                        <a class="text-uppercase small" href="">
                            Read More
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- Courses End -->


<!-- Testimonials Start -->
<div class="container-fluid py-5 wow fadeInUp"
     data-wow-delay="0.1s">

    <div class="container py-5">

        <div class="section-title text-center position-relative pb-3 mb-4 mx-auto"
             style="max-width: 600px;">

            <h5 class="fw-bold text-primary text-uppercase">
                Our Alumni
            </h5>

            <h2 class="mb-0">
                Inspiring Journeys of Success
            </h2>

        </div>


        <div class="owl-carousel testimonial-carousel wow fadeInUp"
             data-wow-delay="0.6s">


            <!-- Kaustubh -->
            <div class="testimonial-item bg-light my-4">

                <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">

                    <img class="img-fluid rounded"
                         src="{{ asset('frontend/img/kaustubh_dharwalkar.png') }}"
                         alt="Kaustubh Dhalwalkar, Genius Institute JEE student"
                         style="width: 120px; height: 120px;">

                    <div class="ps-4">

                        <h3 class="text-primary mb-1">
                            KAUSTUBH DHALWALKAR
                        </h3>

                        <small class="text-uppercase">
                            MIT Alandi, Pune Branch E & TC
                        </small>

                    </div>

                </div>

                <div class="pt-4 pb-5 px-5">
                    Genius Institute helped me build a strong foundation,
                    stay focused, and prepare confidently throughout my JEE journey.
                </div>

            </div>


            <!-- Rudra -->
            <div class="testimonial-item bg-light my-4">

                <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">

                    <img class="img-fluid rounded"
                         src="{{ asset('frontend/img/rudra_keshrani.png') }}"
                         alt="Rudra Chandu Keshrani, Genius Institute JEE student"
                         style="width: 120px; height: 120px;">

                    <div class="ps-4">

                        <h3 class="text-primary mb-1">
                            RUDRA CHANDU KESHRANI
                        </h3>

                        <small class="text-uppercase">
                            D.J. Sangvi's Mumbai Branch E & TC
                        </small>

                    </div>

                </div>

                <div class="pt-4 pb-5 px-5">
                    Genius Institute provided the right guidance and support
                    that helped me improve my understanding, stay motivated,
                    and give my best throughout my JEE preparation.
                </div>

            </div>


            <!-- Meet -->
            <div class="testimonial-item bg-light my-4">

                <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">

                    <img class="img-fluid rounded"
                         src="{{ asset('frontend/img/meet_solankhi.png') }}"
                         alt="Meet Ashok Solanki, Genius Institute JEE student"
                         style="width: 120px; height: 120px;">

                    <div class="ps-4">

                        <h3 class="text-primary mb-1">
                            MEET ASHOK SOLANKI
                        </h3>

                        <small class="text-uppercase">
                            JSPM, Tathawade, Pune Branch E & TC
                        </small>

                    </div>

                </div>

                <div class="pt-4 pb-5 px-5">
                    Genius Institute made my JEE preparation more structured
                    and effective, helping me clear my concepts, improve my
                    problem-solving skills, and stay confident.
                </div>

            </div>


            <!-- Atharv -->
            <div class="testimonial-item bg-light my-4">

                <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">

                    <img class="img-fluid rounded"
                         src="{{ asset('frontend/img/atharva_dhage.png') }}"
                         alt="Atharv Ramesh Dhage, Genius Institute JEE student"
                         style="width: 120px; height: 120px;">

                    <div class="ps-4">

                        <h3 class="text-primary mb-1">
                            ATHARV RAMESH DHAGE
                        </h3>

                        <small class="text-uppercase">
                            SPIT Mumbai Branch E & TC
                        </small>

                    </div>

                </div>

                <div class="pt-4 pb-5 px-5">
                    Genius Institute helped me develop a clear approach
                    to JEE preparation, sharpen my problem-solving skills,
                    and stay focused on my goals.
                </div>

            </div>


            <!-- Rutuja -->
            <div class="testimonial-item bg-light my-4">

                <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">

                    <img class="img-fluid rounded"
                         src="{{ asset('frontend/img/rutuja_jog.png') }}"
                         alt="Rutuja Milind Jog, Genius Institute student"
                         style="width: 120px; height: 120px;">

                    <div class="ps-4">

                        <h3 class="text-primary mb-1">
                            RUTUJA MILIND JOG
                        </h3>

                        <small class="text-uppercase">
                            D Y Patil, Pune AI+DS BAMS
                        </small>

                    </div>

                </div>

                <div class="pt-4 pb-5 px-5">
                    Genius Institute gave me strong academic guidance,
                    helped me understand concepts clearly, and built the
                    confidence I needed to move forward toward my career goals.
                </div>

            </div>


            <!-- Sayali -->
            <div class="testimonial-item bg-light my-4">

                <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">

                    <img class="img-fluid rounded"
                         src="{{ asset('frontend/img/sayali_nawale.png') }}"
                         alt="Sayali Sunil Nawale, Genius Institute student"
                         style="width: 120px; height: 120px;">

                    <div class="ps-4">

                        <h3 class="text-primary mb-1">
                            SAYALI SUNIL NAVALE
                        </h3>

                        <small class="text-uppercase">
                            BAMS
                        </small>

                    </div>

                </div>

                <div class="pt-4 pb-5 px-5">
                    Genius Institute helped me understand concepts better,
                    stay disciplined in my preparation, and build the confidence
                    to pursue my dream of becoming a doctor.
                </div>

            </div>

        </div>

    </div>

</div>
<!-- Testimonials End -->


@endsection