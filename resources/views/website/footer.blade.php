<footer class="ftco-footer ftco-bg-dark ftco-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2 mb-3">
                        <a href="{{ route('home') }}" class="logo logo-container">
                            <img src="{{ get_image(get_settings('logo')) }}" alt="logo">
                        </a>
                    </h2>
                    <p>{{ get_settings('footer_text') }}</p>
                    <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-4">
                        <li class="ftco-animate"><a href="{{ get_settings('twitter') }}"><span class="icon-twitter"></span></a></li>
                        <li class="ftco-animate"><a href="{{ get_settings('facebook') }}"><span class="icon-facebook"></span></a></li>
                        <li class="ftco-animate"><a href="{{ get_settings('instagram') }}"><span class="icon-instagram"></span></a></li>
                        <li class="ftco-animate">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', get_settings('whatsapp')) }}" target="_blank" rel="noopener">
                                <span class="icon-whatsapp"></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-md">
                <div class="ftco-footer-widget mb-4 ml-md-5">
                    <h2 class="ftco-heading-2">{{ translate('Explore') }}</h2>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('profile') }}" class="py-2 d-block">{{ translate('Profile') }}</a></li>
                        <li><a class="py-2 d-block" href="{{ route('browse.blogs') }}">{{ translate('Our Blogs') }}</a></li>
                        <li><a class="py-2 d-block" href="{{ route('payment.options') }}">{{ translate('Payment Options') }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-md">
                <div class="ftco-footer-widget mb-4 ml-md-5">
                    <h2 class="ftco-heading-2">{{ translate('Official Sites') }}</h2>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('about.us') }}" class="py-2 d-block">{{ translate('About') }}</a></li>
                        <li><a href="{{ route('privacy.policy') }}" class="py-2 d-block">{{ translate('Privacy Policy') }}</a></li>
                        <li><a href="{{ route('terms.and.conditions') }}" class="py-2 d-block">{{ translate('Terms & Conditions') }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">{{ translate('Have a Questions?') }}</h2>
                    <div class="block-23 mb-3">
                        <ul>
                            <li><span class="icon icon-map-marker"></span><span class="text">{{ get_settings('address') }}</span></li>
                            <li><a href="#"><span class="icon icon-phone"></span><span class="text">{{ get_settings('system_phone') }}</span></a></li>
                            <li><a href="#"><span class="icon icon-envelope"></span><span class="text">{{ get_settings('system_email') }}</span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <p>
                    {{ translate('Copyright') }} &copy;
                    <script>
                        document.write(new Date().getFullYear());
                    </script> {{ translate('All rights reserved to') }} <a href="{{ route('home') }}" class="text-decoration-underline" target="_blank">{{ translate(config('app.name')) }}</a>
                </p>
            </div>
        </div>
    </div>
</footer>
