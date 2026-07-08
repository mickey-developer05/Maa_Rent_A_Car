<section class="ftco-section ftco-about">
    <div class="container">
        <div class="row no-gutters">
            <div class="col-md-6 p-md-5 img d-flex justify-content-center align-items-center">
                <img src="{{ get_settings('about_thumb') ? get_image(get_settings('about_thumb')) : asset('website/images/about.jpg') }}" alt="" width="100%">
            </div>
            <div class="col-md-6 wrap-about ftco-animate mt-md-4">
                <div class="heading-section heading-section-white pl-md-5">
                    <span class="subheading">{{ translate('About us') }}</span>

                    @if (get_settings('about_title'))
                        <h2 class="mb-4">{{ get_settings('about_title') }}</h2>
                    @else
                        <h2 class="mb-4">{{ translate('Welcome to') }} {{ translate(config('app.name')) }}</h2>
                    @endif

                    @if (get_settings('about_description'))
                        <p>{{ get_settings('about_description') }}</p>
                    @else
                        <p>{{ translate('A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.') }}</p>
                        <p>
                            {{ translate('On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times and everything that was left from its origin would be the word "and" and the Little Blind Text should turn around and return to its own, safe country. A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.') }}
                        </p>
                    @endif

                    <p><a href="{{ route('browse.vehicles') }}" class="btn btn-primary py-3 px-4">{{ translate('Search Vehicle') }}</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
