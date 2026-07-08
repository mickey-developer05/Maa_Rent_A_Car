@extends(WEBSITE)
@push('title', translate('Home'))


@section('content')
    <div class="hero-wrap ftco-degree-bg position-relative" data-stellar-background-ratio="0.5">
        <div class="slider owl-carousel">

            @if ($sliders->count() > 0)
                @foreach ($sliders as $key => $slider)
                    <div class="item">
                        <div class="ftco-animate">
                            <div class="img-container d-flex align-items-end">
                                <img src="{{ get_image($slider->img) }}" alt="vehicle-thumbnail-{{ $key }}">
                            </div>
                        </div>
                        <p class="car-details">{{ $slider->title }}</p>
                    </div>
                @endforeach
            @else
                @for ($i = 1; $i <= 10; $i++)
                    <div class="item">
                        <div class="ftco-animate">
                            <div class="img-container d-flex align-items-end">
                                <img src="{{ asset("website/images/car-{$i}.jpg") }}" alt="vehicle-thumbnail">
                            </div>
                        </div>
                        <p class="car-details">This is car {{ $i }}</p>
                    </div>
                @endfor
            @endif
        </div>
    </div>


    @include('website::home.reservation')
    @include('website::home.features')
    @include('website::home.about')
    @include('website::home.services')
    {{-- @include('website::home.testimonial') --}}
    @include('website::home.recent_blogs')
    @include('website::home.reviews')
    @include('website::home.site_owner')
@endsection
