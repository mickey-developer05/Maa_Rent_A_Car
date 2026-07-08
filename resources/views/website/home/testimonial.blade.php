<section class="ftco-section testimony-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <span class="subheading">{{ translate('Testimonial') }}</span>
                <h2 class="mb-3">{{ translate('Our Customer Experience') }}</h2>
            </div>
        </div>
        <div class="row ftco-animate">
            <div class="col-md-12">
                <div class="carousel-testimony owl-carousel ftco-owl">
                    @foreach ($reviews as $review)
                        <div class="item">
                            <div class="testimony-wrap rounded text-center py-4 pb-5">
                                <div class="user-img mb-2">
                                    <img src="{{ get_image($review->user->photo) }}" alt="user-photo">
                                </div>
                                <div class="text pt-4">
                                    <p class="mb-4">{{ $review->comment }}</p>
                                    <p class="name">{{ $review->user->name }}</p>
                                    <span class="position">
                                        {{ $review->vehicle->model->brand->title }}
                                        {{ $review->vehicle->model->title }}
                                        {{ $review->vehicle->year }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
