<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <span class="subheading">{{ translate('Services') }}</span>
                <h2 class="mb-3">{{ translate('Our Latest Services') }}</h2>
            </div>
        </div>

        <div class="row justify-content-center">

            @foreach (App\Models\OurService::orderByDesc('id')->get() as $service)
                <div class="col-md-3">
                    <div class="services services-2 w-100 text-center">

                        <div class="icon rounded-circle overflow-hidden border">
                            <img src="{{ get_image($service->thumbnail) }}" class="img-fit" alt="{{ $service->title }}">
                        </div>

                        <div class="text w-100">
                            <h3 class="heading mb-2">{{ $service->title }}</h3>
                            <p>{{ $service->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach


        </div>
    </div>
</section>
