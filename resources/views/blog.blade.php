@extends('maindesign')
@section('content')
    <div class="page-banner overlay-dark bg-image" style="background-image: url(Frontend/assets/img/bg_image_1.jpg);">
        <div class="banner-section">
            <div class="container text-center wow fadeInUp">
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb breadcrumb-dark bg-transparent justify-content-center py-0 mb-2">
                        <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Aesthetic Blog</li>
                    </ol>
                </nav>
                <h1 class="font-weight-normal">Beauty & Aesthetic News</h1>
            </div> <!-- .container -->
        </div> <!-- .banner-section -->
    </div> <!-- .page-banner -->

    <div class="page-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-sm-6 py-3">
                            <div class="card-blog">
                                <div class="header">
                                    <div class="post-category">
                                        <a href="#">Skin Care</a>
                                    </div>
                                    <a href="{{route('blog-details')}}" class="post-thumb">
                                        <img src="Frontend/assets/img/blog/1.jpg" alt="">
                                    </a>
                                </div>
                                <div class="body">
                                    <h5 class="post-title">
                                        <a href="{{route('blog-details')}}">
                                            Daily Skin Care Routine for Glowing Skin
                                        </a>
                                    </h5>                                    <div class="site-info">
                                        <div class="avatar mr-2">
                                            <div class="avatar-img">
                                                <img src="Frontend/assets/img/person/person_1.jpg" alt="">
                                            </div>
                                            <span>Roger Adams</span>
                                        </div>
                                        <span class="mai-time"></span> 1 week ago
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 py-3">
                            <div class="card-blog">
                                <div class="header">
                                    <div class="post-category">
                                        <a href="#">Laser</a>
                                    </div>
                                    <a href="{{route('blog-details')}}" class="post-thumb">
                                        <img src="Frontend/assets/img/blog/2.jpg" alt="">
                                    </a>
                                </div>
                                <div class="body">
                                    <h5 class="post-title">
                                        <a href="{{route('blog-details')}}">
                                            Everything You Need to Know About Laser Hair Removal
                                        </a>
                                    </h5>                                    <div class="site-info">
                                        <div class="avatar mr-2">
                                            <div class="avatar-img">
                                                <img src="Frontend/assets/img/person/person_4.jpg" alt="">
                                            </div>
                                            <span>Wizdom Jack</span>
                                        </div>
                                        <span class="mai-time"></span> 2 weeks ago
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 py-3">
                            <div class="card-blog">
                                <div class="header">
                                    <div class="post-category">
                                        <a href="#">Aesthetic Treatments</a>
                                    </div>
                                    <a href="{{route('blog-details')}}" class="post-thumb">
                                        <img src="Frontend/assets/img/blog/3.jpg" alt="">
                                    </a>
                                </div>
                                <div class="body">
                                    <h5 class="post-title">
                                        <a href="{{route('blog-details')}}">
                                            Non-Surgical Facial Rejuvenation: What Are Your Options?
                                        </a>
                                    </h5>                                    <div class="site-info">
                                        <div class="avatar mr-2">
                                            <div class="avatar-img">
                                                <img src="Frontend/assets/img/person/person_3.jpg" alt="">
                                            </div>
                                            <span>Adams Collier</span>
                                        </div>
                                        <span class="mai-time"></span> 4 weeks ago
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 py-3">
                            <div class="card-blog">
                                <div class="header">
                                    <div class="post-category">
                                        <a href="#">Dermatology</a>
                                    </div>
                                    <a href="{{route('blog-details')}}" class="post-thumb">
                                        <img src="Frontend/assets/img/blog/1.jpg" alt="">
                                    </a>
                                </div>
                                <div class="body">
                                    <h5 class="post-title">
                                        <a href="{{route('blog-details')}}">
                                            How to Choose the Right Treatment for Your Skin Type
                                        </a>
                                    </h5>
                                    <div class="site-info">
                                        <div class="avatar mr-2">
                                            <div class="avatar-img">
                                                <img src="Frontend/assets/img/person/person_1.jpg" alt="">
                                            </div>
                                            <span>Roger Adams</span>
                                        </div>
                                        <span class="mai-time"></span> 4 weeks ago
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 py-3">
                            <div class="card-blog">
                                <div class="header">
                                    <div class="post-category">
                                        <a href="#">Skin Care</a>
                                    </div>
                                    <a href="{{route('blog-details')}}" class="post-thumb">
                                        <img src="Frontend/assets/img/blog/1.jpg" alt="">
                                    </a>
                                </div>
                                <div class="body">
                                    <h5 class="post-title">
                                        <a href="{{route('blog-details')}}">
                                            Daily Skin Care Routine for Healthy & Glowing Skin
                                        </a>
                                    </h5>
                                    <div class="site-info">
                                        <div class="avatar mr-2">
                                            <div class="avatar-img">
                                                <img src="Frontend/assets/img/person/person_1.jpg" alt="">
                                            </div>
                                            <span>Dr. Lina Hassan</span>
                                        </div>
                                        <span class="mai-time"></span> 1 month ago
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 py-3">
                            <div class="card-blog">
                                <div class="header">
                                    <div class="post-category">
                                        <a href="#">Aesthetic Treatments</a>
                                    </div>
                                    <a href="{{route('blog-details')}}" class="post-thumb">
                                        <img src="Frontend/assets/img/blog/2.jpg" alt="">
                                    </a>
                                </div>
                                <div class="body">
                                    <h5 class="post-title">
                                        <a href="{{route('blog-details')}}">
                                            Non-Surgical Facial Rejuvenation: What Are Your Options?
                                        </a>
                                    </h5>
                                    <div class="site-info">
                                        <div class="avatar mr-2">
                                            <div class="avatar-img">
                                                <img src="Frontend/assets/img/person/person_2.jpg" alt="">
                                            </div>
                                            <span>Dr. Sara Ahmed</span>
                                        </div>
                                        <span class="mai-time"></span> 2 weeks ago
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 py-3">
                            <div class="card-blog">
                                <div class="header">
                                    <div class="post-category">
                                        <a href="#">Laser Treatments</a>
                                    </div>
                                    <a href="{{route('blog-details')}}" class="post-thumb">
                                        <img src="Frontend/assets/img/blog/3.jpg" alt="">
                                    </a>
                                </div>
                                <div class="body">
                                    <h5 class="post-title">
                                        <a href="{{route('blog-details')}}">
                                            Laser Skin Treatments: Benefits & Aftercare Tips
                                        </a>
                                    </h5>
                                    <div class="site-info">
                                        <div class="avatar mr-2">
                                            <div class="avatar-img">
                                                <img src="Frontend/assets/img/person/person_2.jpg" alt="">
                                            </div>
                                            <span>Dr. Nour Ali</span>
                                        </div>
                                        <span class="mai-time"></span> 1 month ago
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 py-3">
                            <div class="card-blog">
                                <div class="header">
                                    <div class="post-category">
                                        <a href="#">Anti-Aging</a>
                                    </div>
                                    <a href="{{route('blog-details')}}" class="post-thumb">
                                        <img src="Frontend/assets/img/blog/1.jpg" alt="">
                                    </a>
                                </div>
                                <div class="body">
                                    <h5 class="post-title">
                                        <a href="{{route('blog-details')}}">
                                            Botox vs Fillers: Which Treatment Is Right for You?
                                        </a>
                                    </h5>
                                    <div class="site-info">
                                        <div class="avatar mr-2">
                                            <div class="avatar-img">
                                                <img src="Frontend/assets/img/person/person_1.jpg" alt="">
                                            </div>
                                            <span>Dr. Maya Khaled</span>
                                        </div>
                                        <span class="mai-time"></span> 3 weeks ago
                                    </div>
                                </div>
                            </div>
                        </div>




                        <div class="col-12 my-5">
                            <nav aria-label="Page Navigation">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                                    </li>
                                    <li class="page-item active" aria-current="page">
                                        <a class="page-link" href="#">1 <span class="sr-only">(current)</span></a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">2</a>
                                    </li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div> <!-- .row -->
                </div>
                <div class="col-lg-4">
                    <div class="sidebar">
                        <div class="sidebar-block">
                            <h3 class="sidebar-title">Search</h3>
                            <form action="#" class="search-form">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Type a keyword and hit enter">
                                    <button type="submit" class="btn"><span class="icon mai-search"></span></button>
                                </div>
                            </form>
                        </div>
                        <div class="sidebar-block">
                            <h3 class="sidebar-title">Categories</h3>
                            <ul class="categories">
                                <li><a href="#">Skin Care <span>12</span></a></li>
                                <li><a href="#">Laser Treatments <span>8</span></a></li>
                                <li><a href="#">Non-Surgical Aesthetics <span>15</span></a></li>
                                <li><a href="#">Anti-Aging <span>10</span></a></li>
                                <li><a href="#">Beauty Tips <span>20</span></a></li>
                            </ul>

                        </div>

                        <div class="sidebar-block">
                            <h3 class="sidebar-title">Recent Blog</h3>
                            <div class="blog-item">
                                <a class="post-thumb" href="">
                                    <img src="Frontend/assets/img/blog/blog_1.jpg" alt="">
                                </a>
                                <div class="content">
                                    <h5 class="post-title">
                                        <a href="#">Top Benefits of Laser Skin Treatments</a>
                                    </h5>
                                    <div class="meta">
                                        <a href="#"><span class="mai-calendar"></span> July 12, 2018</a>
                                        <a href="#"><span class="mai-person"></span> Admin</a>
                                        <a href="#"><span class="mai-chatbubbles"></span> 19</a>
                                    </div>
                                </div>
                            </div>
                            <div class="blog-item">
                                <a class="post-thumb" href="">
                                    <img src="Frontend/assets/img/blog/blog_2.jpg" alt="">
                                </a>
                                <div class="content">
                                    <h5 class="post-title">
                                        <a href="#">Botox vs Fillers: What’s the Difference?</a>
                                    </h5>
                                    <div class="meta">
                                        <a href="#"><span class="mai-calendar"></span> July 12, 2018</a>
                                        <a href="#"><span class="mai-person"></span> Admin</a>
                                        <a href="#"><span class="mai-chatbubbles"></span> 19</a>
                                    </div>
                                </div>
                            </div>
                            <div class="blog-item">
                                <a class="post-thumb" href="">
                                    <img src="Frontend/assets/img/blog/blog_3.jpg" alt="">
                                </a>
                                <div class="content">
                                    <h5 class="post-title">
                                        <a href="#">How to Maintain Healthy Skin After Treatment</a>
                                    </h5>
                                    <div class="meta">
                                        <a href="#"><span class="mai-calendar"></span> July 12, 2018</a>
                                        <a href="#"><span class="mai-person"></span> Admin</a>
                                        <a href="#"><span class="mai-chatbubbles"></span> 19</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="sidebar-block">
                            <h3 class="sidebar-title">Tag Cloud</h3>
                            <div class="tagcloud">
                                <a href="#" class="tag-cloud-link">skin care</a>
                                <a href="#" class="tag-cloud-link">laser</a>
                                <a href="#" class="tag-cloud-link">botox</a>
                                <a href="#" class="tag-cloud-link">fillers</a>
                                <a href="#" class="tag-cloud-link">anti-aging</a>
                                <a href="#" class="tag-cloud-link">beauty</a>
                                <a href="#" class="tag-cloud-link">aesthetic</a>
                            </div>

                        </div>

                        <div class="sidebar-block">
                            <h3 class="sidebar-title">Paragraph</h3>
                            <p>
                                Our blog provides expert insights, beauty tips, and the latest news in aesthetic and cosmetic treatments.
                                Stay informed about skin care, laser procedures, and non-surgical solutions to help you look and feel your best.
                            </p>
                        </div>
                    </div>
                </div>
            </div> <!-- .row -->
        </div> <!-- .container -->
    </div> <!-- .page-section -->

@endsection
