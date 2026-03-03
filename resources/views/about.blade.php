@extends('maindesign')
@section('content')
<div class="page-banner overlay-dark bg-image" style="background-image: url(Frontend/assets/img/bg_image_1.jpg);">
    <div class="banner-section">
        <div class="container text-center wow fadeInUp">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb breadcrumb-dark bg-transparent justify-content-center py-0 mb-2">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About</li>
                </ol>
            </nav>
            <h1 class="font-weight-normal">About Us</h1>
        </div> <!-- .container -->
    </div> <!-- .banner-section -->
</div> <!-- .page-banner -->

<div class="page-section bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-4 py-3 wow zoomIn">
                <div class="card-service">
                    <div class="circle-shape bg-secondary text-white">
                        <span class="mai-happy-outline"></span>
                    </div>
                    <p><span>Beauty</span> Consultation</p>
                </div>
            </div>

            <div class="col-md-4 py-3 wow zoomIn">
                <div class="card-service">
                    <div class="circle-shape bg-primary text-white">
                        <span class="mai-star-outline"></span>
                    </div>
                    <p><span>Advanced</span> Aesthetic Treatments</p>
                </div>
            </div>

            <div class="col-md-4 py-3 wow zoomIn">
                <div class="card-service">
                    <div class="circle-shape bg-accent text-white">
                        <span class="mai-flower-outline"></span>
                    </div>
                    <p><span>Laser</span> & Skin Care</p>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="page-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 wow fadeInUp">
                <h1 class="text-center mb-3">Welcome to Our Aesthetic Clinic</h1>
                <div class="text-lg">
                    <p>
                        Our clinic specializes in advanced aesthetic and cosmetic treatments designed to enhance your natural beauty.
                        We offer personalized skin care solutions, non-surgical procedures, and modern laser treatments using the
                        latest medical technologies in a safe and comfortable environment.
                    </p>
                    <p>
                        Our experienced medical team is committed to delivering high-quality results with a focus on patient care,
                        safety, and satisfaction. Whether you are looking to refresh your skin or improve your appearance, we are
                        here to help you look and feel your best.
                    </p>
                </div>
            </div>

            <div class="col-lg-10 mt-5">
                <h1 class="text-center mb-5 wow fadeInUp">Our Doctors</h1>
                <div class="row justify-content-center">
                    @foreach($doctors as $doctor)
                        <div class="col-md-6 col-lg-4 py-3 wow zoomIn">
                            <div class="card-doctor">
                                <div class="header">
                                    <img src="{{asset('project_img/'.$doctor->doctor_image)}}" alt="{{$doctor->doctor_image}}">
                                    <div class="meta">
                                        <a href="#"><span class="mai-call"></span></a>
                                        <a href="#"><span class="mai-logo-whatsapp"></span></a>
                                    </div>
                                </div>
                                <div class="body">
                                    <p class="text-xl mb-0">Dr. {{$doctor->doctors_name}}</p>
                                    <span class="text-sm text-grey">{{$doctor->speciality}}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
