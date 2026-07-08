@extends(WEBSITE)
@push('title', translate('Payment Options'))

@section('content')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="" width="100%">

        <div class="ftco-animate pb-3">
            <p class="breadcrumbs">
                <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                <span>{{ translate('Our Payment Options') }} <i class="ion-ios-arrow-forward"></i></span>
            </p>

            <h1 class="bread">{{ translate('Our Payment Options') }}</h1>
        </div>
    </section>

    <section class="ftco-section bg-light">
        <div class="container-lg">
            <div class="row">

                @foreach ($payment_options as $payment_option)
                    <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="gateway shadow-sm">
                            <div class="banner">
                                <img src="{{ get_image($payment_option->banner) }}" alt="{{ $payment_option->title }}">
                            </div>
                            <h4 class="fs-6 text-dark fw-medium text-center mt-3">{{ $payment_option->info }}</h4>
                            <h4 class="fs-6 text-dark fw-medium text-center">{{ $payment_option->optional_info }}</h4>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
@endsection
