@php
    $reviews = App\Models\Review::where('vehicle_id', $vehicle->id)->get();
@endphp

<div class="col-md-3 pills mt-0">
    <div class="rating-wrap sticky-top-80">

        <h3 class="head mb-3">{{ translate('Vehicle Rents') }}</h3>
        <div class="vehicle-rents mb-3">
            @foreach ($vehicle->rents as $rent)
                <div class="d-flex">
                    <span class="cat fs-6 fw-semibold">{{ $rent->period }}</span>
                    <p class="price ml-auto fs-6 fw-semibold mb-1">{{ currency($rent->rent) }}</p>
                </div>
            @endforeach
        </div>
        <a href="{{ route('vehicle.reservations', ['vehicle' => $vehicle->code]) }}" class="btn btn-primary w-100 mb-4 py-2 mr-1">{{ translate('Book now') }}</a>


        <h3 class="head mb-3">{{ translate('User Reviews') }}</h3>
        <div class="wrap shadow-sm rounded-3">
            @for ($i = 5; $i > 0; $i--)
                <p class="star">
                    <span>({{ $i }})
                        @for ($j = 1; $j <= $i; $j++)
                            <i class="ion-ios-star"></i>
                        @endfor
                    </span>
                    <span>{{ $reviews->where('rating', $i)->count() }} {{ translate('Review') }}</span>
                </p>
            @endfor
        </div>


        <h3 class="head mt-4 mb-3">{{ translate('Payment Options') }}</h3>
        <div class="row">
            @foreach (App\Models\PaymentOption::get() as $payment_option)
                <div class="col-12 mb-3">
                    <div class="gateway shadow-sm">
                        <div class="banner">
                            <img src="{{ get_image($payment_option->banner) }}" alt="{{ $payment_option->title }}">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>
