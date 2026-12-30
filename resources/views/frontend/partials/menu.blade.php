<!-- Topbar Start -->
    <!-- <div class="container-fluid bg-dark px-5 d-none d-lg-block">
        <div class="row gx-0">
            <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <small class="me-3 text-light"><i class="fa fa-map-marker-alt me-2"></i>Mh Sh4, Rajiwada, Ratnagiri-415612, Maharashtra</small>
                    <small class="me-3 text-light"><i class="fa fa-phone-alt me-2"></i>+91 9657202326</small>
                    <small class="text-light"><i class="fa fa-envelope-open me-2"></i>geniusinstituteratnagiri@gmail.com</small>
                </div>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.facebook.com/p/Genius-Institute-Ratnagiri-100066845341112/" target="_blank"><i class="fab fa-facebook-f fw-normal"></i></a>
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.instagram.com/p/DYV7R94iAK4/" target="_blank"><i class="fab fa-instagram fw-normal"></i></a>
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href=""><i class="fab fa-youtube fw-normal"></i></a>
                </div>
            </div>
        </div>
    </div> -->
    <!-- Topbar End -->


    <!-- Navbar & Carousel Start -->
    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
            <a href="/" class="navbar-brand p-0">
                <img src="{{ asset('frontend/img/logo.png') }}" class="logo" alt="genius institute logo"/>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="/" class="nav-item nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ request()->is('about-us') || request()->is('vision-and-mission') || request()->is('director-desk') ? 'active' : ''}}" data-bs-toggle="dropdown">About Us</a>
                        <div class="dropdown-menu m-0">
                            <a href="/about-us" class="dropdown-item {{ request()->is('/') ? 'active' : '' }}">About Us</a>
                            <a href="/vision-and-mission" class="dropdown-item">Vision & Mission</a>
                            <a href="/director-desk" class="dropdown-item">Director’s Desk</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ request()->is('iit-jee') || request()->is('neet-ug') || request()->is('mht-cet') || request()->is('state-board') || request()->is('foundation')? 'active' : ''}}" data-bs-toggle="dropdown">Courses</a>
                        <div class="dropdown-menu m-0">
                            <a href="/iit-jee" class="dropdown-item">IIT JEE</a>
                            <a href="/neet-ug" class="dropdown-item">NEET</a>
                            <a href="/mht-cet" class="dropdown-item">MHT-CET</a>
                            <a href="/state-board" class="dropdown-item">State Board</a>
                            <a href="/foundation" class="dropdown-item">Foundation Course</a>
                        </div>
                    </div>
                    <a href="/result" class="nav-item nav-link {{ request()->is('result') || request()->is('result/*') || request()->is('result-detail') || request()->is('result-detail/*') ? 'active' : '' }}">
                        Result
                    </a>
                    <!-- <a href="/blog" class="nav-item nav-link {{ request()->is('blog') ? 'active' : '' }}">Blogs</a> -->
                    <a href="/gallery" class="nav-item nav-link {{ request()->is('gallery') ? 'active' : '' }}">
                        Gallery
                    </a>
                    <a href="/contact-us" class="nav-item nav-link {{ request()->is('contact-us') ? 'active' : '' }}">Contact Us</a>
                </div>
                <a href="/admission" class="btn btn-primary py-2 px-4 ms-3 {{ request()->is('admission') ? 'active' : '' }}">Admission Open Apply Now</a>
            </div>
        </nav>
    </div>
