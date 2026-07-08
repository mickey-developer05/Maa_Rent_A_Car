@extends(WEBSITE)
@push('title', translate('Profile'))


@section('content')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="" width="100%">

        <div class="ftco-animate pb-3">
            <p class="breadcrumbs">
                <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                <span>{{ translate('Profile') }} <i class="ion-ios-arrow-forward"></i></span>
            </p>

            <h1 class="bread">{{ translate('Profile') }}</h1>
        </div>
    </section>


    @include('website::home.site_owner')
@endsection
