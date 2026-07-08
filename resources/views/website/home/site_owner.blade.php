<style>
    .gateway .banner {
        height: 250px;
    }
</style>

<section class="ftco-section bg-light pt-0">
    <div class="container-lg">
        <div class="row justify-content-center">

            <h3 class="head mt-4 mb-3 text-center fs-4 fw-semibold">{{ translate('Site Owner Information') }}</h3>

            <div class="col-sm-6 col-md-4 mb-3">
                <div class="gateway shadow-sm">
                    <div class="banner">
                        <img src="{{ get_image(get_settings('owner_one_photo')) }}" alt="owner_one_photo">
                    </div>
                    <h4 class="fs-6 text-dark fw-medium text-center mt-3">
                        @foreach (explode(',', get_settings('owner_one_info') ?? []) as $info)
                            <span class="d-block">{{ $info }}</span>
                        @endforeach
                    </h4>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 mb-3">
                <div class="gateway shadow-sm">
                    <div class="banner">
                        <img src="{{ get_image(get_settings('owner_two_photo')) }}" alt="owner_two_photo">
                    </div>
                    <h4 class="fs-6 text-dark fw-medium text-center mt-3">
                        @foreach (explode(',', get_settings('owner_two_info') ?? []) as $info)
                            <span class="d-block">{{ $info }}</span>
                        @endforeach
                    </h4>
                </div>
            </div>

        </div>
    </div>
</section>
