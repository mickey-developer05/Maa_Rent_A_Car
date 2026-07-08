@extends(WEBSITE)
@push('title', $blog->title)

@section('content')
    <section class="hero-wrap hero-wrap-2 js-fullheight" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs">
                        <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                        <span>{{ translate('Blogs') }} <i class="ion-ios-arrow-forward"></i></span>
                        <span>{{ $blog->title }} <i class="ion-ios-arrow-forward"></i></span>
                    </p>

                    <h1 class="mb-3 bread">{{ translate('Read Uor Blog') }}</h1>
                </div>
            </div>
        </div>
    </section>



    <section class="ftco-section ftco-car-details">
        <div class="container-lg">
            <div class="row">
                <div class="col-md-8 col-lg-9">
                    <div class="car-details">
                        <div class="img rounded overflow-hidden">
                            <img src="{{ get_image($blog->thumbnail) }}" width="100%" alt="blog-banner">
                        </div>
                        <div class="text text-center">
                            <h2>{{ $blog->title }}</h2>
                            <span class="subheading">{{ $blog->author->name }}</span>
                            <span class="subheading">{{ date('d M Y', strtotime($blog->created_at)) }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-3">
                    <div class="sidebar-box ftco-animate fadeInUp ftco-animated p-0 sticky-top-100">
                        <h3 class="fw-medium pb-2 border-bottom border-secondary-subtle">{{ translate('Sponsor Ads') }}</h3>

                        @foreach ($ads as $ad)
                            <div class="block-21 mb-3">
                                <a href="{{ $ad->link }}" class="blog-img me-2">
                                    <img src="{{ get_image($ad->thumbnail) }}" width="100%" alt="ad-thumbnail">
                                </a>
                                <div class="text w-100">
                                    <h3 class="heading mb-0"><a href="{{ $ad->link }}" class="d-block mt-1 ellipsis-2">{{ $ad->title }}</a></h3>
                                    <div class="meta">
                                        <div><a href="javascript:void(0);"><span class="icon-calendar me-1"></span>{{ date('d-M-y', strtotime($ad->created_at)) }}</a></div>
                                        <div><a href="javascript:void(0);"><span class="icon-person"></span> Admin</a></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
