@extends(WEBSITE)
@push('title', translate('Terms & Conditions'))

@section('content')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="" width="100%">

        <div class="ftco-animate pb-3">
            <p class="breadcrumbs">
                <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                <span>{{ translate('Terms & Conditions') }} <i class="ion-ios-arrow-forward"></i></span>
            </p>

            <h1 class="bread">{{ translate('Terms & Conditions') }}</h1>
        </div>
    </section>

    <section class="ftco-section bg-light pt-0">
        <div class="container-lg">
            <div class="row justify-content-center">

                <h3 class="head mt-4 mb-3 text-center fs-4 fw-semibold">{{ translate('Our Company Terms & Conditions') }}</h3>

                {!! get_settings('terms_and_conditions') !!}
            </div>
        </div>
    </section>
@endsection
