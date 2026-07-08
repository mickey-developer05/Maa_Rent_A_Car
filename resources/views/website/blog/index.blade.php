@extends(WEBSITE)
@push('title', translate('Browse Blogs'))

@section('content')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="" width="100%">

        <div class="ftco-animate pb-3">
            <p class="breadcrumbs">
                <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                <span>{{ translate('Browse Blogs') }} <i class="ion-ios-arrow-forward"></i></span>
            </p>

            <h1 class="bread">{{ translate('Browse Blogs') }}</h1>
        </div>
    </section>



    <section class="ftco-section bg-light">
        <div class="container-lg">
            @if (count($blogs) > 0)
                <div class="row">
                    @foreach ($blogs as $blog)
                        <div class="col-sm-6 col-md-4 col-lg-4 col-xl-3">
                            <div class="car-wrap rounded ftco-animate fadeInUp ftco-animated">
                                <div class="img rounded d-flex align-items-end">
                                    <a href="{{ route('blog.show', $blog->slug) }}" class="d-block w-100 h-100">
                                        <img src="{{ get_image($blog->thumbnail) }}" alt="blog-thumbnail">
                                    </a>
                                </div>
                                <div class="text">
                                    <h2 class="mb-0">
                                        <a href="{{ route('blog.show', $blog->slug) }}" class="ellipsis-2">{{ $blog->title }}</a>
                                    </h2>
                                    <div class="d-flex mb-3">
                                        <span class="cat ellipsis-3">{{ $blog->short_description }}</span>
                                    </div>
                                    <a href="{{ route('blog.show', $blog->slug) }}" class="btn text-primary p-0 d-block text-end">{{ translate('Read More') }}</a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{ $blogs->links('pagination::default') }}
                </div>
            @else
                @include('website::empty')
            @endif
        </div>
    </section>
@endsection
