@extends(WEBSITE)
@push('title', "{$vehicle->model->brand->title} {$vehicle->model->title} {$vehicle->year}")

@section('content')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="" width="100%">

        <div class="ftco-animate pb-3">
            <p class="breadcrumbs">
                <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                <span class="mr-2">{{ translate('Cars') }} <i class="ion-ios-arrow-forward"></i></span>
                <span>{{ "{$vehicle->model->brand->title} {$vehicle->model->title} {$vehicle->year}" }}</span>
            </p>

            <h1 class="bread">{{ translate('Choose Your Vehicle') }}</h1>
        </div>
    </section>


    <section class="ftco-section ftco-car-details">
        <div class="container-lg">


            <div class="row">
                <div class="col-md-9 ">
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            <div class="car-details">
                                <div class="img rounded overflow-hidden">
                                    <img src="{{ get_image($vehicle->thumbnail) }}" width="100%" alt="">
                                </div>
                                <div class="text text-center">
                                    <span class="subheading">{{ $vehicle->model->brand->title }}</span>
                                    <h2>{{ "{$vehicle->model->title} {$vehicle->year}" }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!--<div class="pills py-5 d-md-none">-->
                    <!--    <div class="rating-wrap">-->
                    <!--        <h3 class="head text-center">{{ translate('Customer Reviews') }}</h3>-->
                    <!--        <div class="wrap">-->
                    <!--            <p class="star">-->
                    <!--                <span>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    (98%)-->
                    <!--                </span>-->
                    <!--                <span>20 Reviews</span>-->
                    <!--            </p>-->
                    <!--            <p class="star">-->
                    <!--                <span>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    (85%)-->
                    <!--                </span>-->
                    <!--                <span>10 Reviews</span>-->
                    <!--            </p>-->
                    <!--            <p class="star">-->
                    <!--                <span>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    (70%)-->
                    <!--                </span>-->
                    <!--                <span>5 Reviews</span>-->
                    <!--            </p>-->
                    <!--            <p class="star">-->
                    <!--                <span>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    (10%)-->
                    <!--                </span>-->
                    <!--                <span>0 Reviews</span>-->
                    <!--            </p>-->
                    <!--            <p class="star">-->
                    <!--                <span>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    <i class="ion-ios-star"></i>-->
                    <!--                    (0%)-->
                    <!--                </span>-->
                    <!--                <span>0 Reviews</span>-->
                    <!--            </p>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->

                    @include('website::vehicle.features')
                    @include('website::vehicle.description')
                    @include('website::vehicle.gallery')
                    <!--@include('website::vehicle.reviews')-->
                </div>

                <!--@include('website::vehicle.user_rating')-->
            </div>
        </div>
    </section>
@endsection
