<!DOCTYPE html>
<html lang="en">
<head>

  <!-- Basic Page Needs
================================================== -->
  <meta charset="utf-8">
  <title>{{ config('app.name') }}</title>

  <!-- Mobile Specific Metas
================================================== -->
<meta name="description" content="Genius Institute Ratnagiri offers JEE, NEET, MHT-CET and IISER coaching with expert faculty, regular tests and personalized guidance.">

<meta name="robots" content="index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large">

<link rel="canonical" href="{{ rtrim(config('app.url'), '/') . '/' . ltrim(request()->path(), '/') }}">

<meta property="og:locale" content="en_IN">
<meta property="og:type" content="website">
<meta property="og:title" content="Genius Institute Ratnagiri | JEE, NEET, MHT-CET & IISER Coaching">
<meta property="og:description" content="Genius Institute Ratnagiri provides expert coaching for JEE, NEET, MHT-CET and IISER with experienced faculty, regular tests and personalized guidance.">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Genius Institute Ratnagiri">

<meta name="author" content="Genius Institute Ratnagiri">
<meta name="language" content="English">
<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="google-site-verification" content="uFepAUTMGGXEI_VVhIIE8ooALcNNiqqeW1niGNoHIKU">
	<!-- Favicon -->
  <link href="{{ asset('frontend/img/logo.png') }}" rel="icon">

  <!-- Google Web Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Icon Font Stylesheet -->
  <link href="{{ asset('frontend/fontawesome/css/all.min.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/bootstrap-icons-1.4.1/bootstrap-icons.css') }}" rel="stylesheet">

  <!-- Libraries Stylesheet -->
  <link href="{{ asset('frontend/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/lib/animate/animate.min.css') }}" rel="stylesheet">

  <!-- Customized Bootstrap Stylesheet -->
  <link href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet">

  <!-- LightGallery CSS -->
  <link rel="stylesheet" href="{{ asset('frontend/lightgallery/css/lightgallery-bundle.min.css') }}">
  

  <!-- Template Stylesheet -->
  <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/css/mystyle.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner"></div>
    </div>
    <!-- Spinner End -->
    
    @include('frontend.partials.menu')

    <!--====== HEADER PART ENDS ======-->
    @yield("content")
    
    @include('frontend.partials.footer')

  </body>

  </html>