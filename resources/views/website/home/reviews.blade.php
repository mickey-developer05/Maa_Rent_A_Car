<section class="ftco-counter ftco-section img bg-light" id="section-counter">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                <div class="block-18">
                    <div class="text text-border d-flex align-items-center">
                        <strong class="number" data-number="60">0</strong>
                        <span>{{ translate('Year') }} <br>{{ translate('Experienced') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                <div class="block-18">
                    <div class="text text-border d-flex align-items-center">
                        <strong class="number" data-number="{{ App\Models\Vehicle::count() }}">0</strong>
                        <span>{{ translate('Total') }} <br>{{ translate('Cars') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                <div class="block-18">
                    <div class="text text-border d-flex align-items-center">
                        <strong class="number" data-number="{{ App\Models\Review::count() }}">0</strong>
                        <span>{{ translate('Customer') }} <br>{{ translate('Reviews') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                <div class="block-18">
                    <div class="text d-flex align-items-center">
                        <strong class="number" data-number="{{ App\Models\User::whereNot('role', 'admin')->count() }}">0</strong>
                        <span>{{ translate('Happy') }} <br>{{ translate('Customers') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
