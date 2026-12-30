@extends('frontend.layouts.app')

@section('content')	

<!-- About Start -->
<div class="container-fluid wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-12">
                <div class="section-title position-relative pb-3 mb-5">
                    <h5 class="fw-bold text-primary text-uppercase">Our Gallery</h5>
                    <h1 class="mb-0">Our Memorable Moments</h1>
                </div>
                <section id="gallery">
                    <div class="container py-4">
                        <div id="lightgallery" class="row">
                            @foreach($galleries as $gallery)
                                <a class="col-md-4 mb-3"
                                href="{{ asset($gallery->photo ? 'Images/original/'.$gallery->photo : 'vc_gitem_image.png') }}"
                                target="_blank">

                                    <img class="img-fluid rounded"
                                        src="{{ asset($gallery->photo ? 'Images/thumbnail/'.$gallery->photo : 'vc_gitem_image.png') }}"
                                        alt="Gallery Image"
                                        loading="lazy">

                                </a>
                            @endforeach
                        </div>
                    </div>    
                </section>
            </div>
        </div>
    </div>
</div>
<!-- About End -->



@endsection 