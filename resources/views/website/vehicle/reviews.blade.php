<div class="row justify-content-center mb-5">

    @php
        $instant_review = ['Poor', 'Average', 'Good', 'Better', 'Best'];
    @endphp

    @for ($i = 1; $i <= count($instant_review); $i++)
        <div class="col-6 col-sm-4 col-md px-2">
            <div class="review-btn mb-2 d-flex flex-column align-items-center" data-instant-rating="{{ $i }}">
                <span>
                    @for ($j = 1; $j <= count($instant_review); $j++)
                        <i class="ion-ios-star"></i>
                    @endfor
                </span>
                <p>{{ translate($instant_review[$i - 1]) }}</p>
            </div>
        </div>
    @endfor
</div>

<div class="row">
    <div class="col-sm-12 col-md-8">
        <h3 class="head mb-3">{{ count($reviews) }} {{ translate('review on this vehicle.') }}</h3>

        <form action="{{ route('customer.vehicles.reviews.store') }}" method="post" id="review-form">@csrf
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h4 class="fs-6 fw-semibold">{{ translate('Your Review') }}</h4>
                <select name="rating">
                    <option value="">{{ translate('Select your rating') }}</option>

                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }} {{ translate('star') }}</option>
                    @endfor
                </select>
            </div>
            <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
            <textarea type="text" name="comment" class="form-control mb-3" rows="5" required></textarea>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">{{ translate('Submit') }}</button>
            </div>
        </form>
    </div>


    @auth
        <div class="col-12 pills">
            <h3 class="head">{{ count($reviews) }} {{ translate('review on this vehicle.') }}</h3>
            @foreach ($reviews as $review)
                <div class="review d-flex">
                    <div class="user-img">
                        <img src="{{ get_image($review->user->photo) }}" alt="user-photo">
                    </div>
                    <div class="desc">
                        <h4>
                            <span class="text-left">{{ $review->user->name }}</span>
                            <span class="text-right">{{ date('d M Y h:i A', strtotime($review->created_at)) }}</span>
                        </h4>


                        <div class="d-flex justify-content-between">
                            <p class="star">
                                <span>
                                    @for ($i = 1; $i <= $review->rating; $i++)
                                        <i class="ion-ios-star"></i>
                                    @endfor
                                </span>
                            </p>

                            @if ($review->user_id == auth()->user()->id)
                                <div class="d-flex align-items-center">
                                    <button type="button" class="btn p-1" onclick="modal('{{ route('customer.vehicles.reviews.edit', $review->id) }}', 'Edit Review')">
                                        <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" width="20" height="20">
                                            <path fill="#999999"
                                                d="m18.813,10c.309,0,.601-.143.79-.387s.255-.562.179-.861c-.311-1.217-.945-2.329-1.833-3.217l-3.485-3.485c-1.322-1.322-3.08-2.05-4.95-2.05h-4.515C2.243,0,0,2.243,0,5v14c0,2.757,2.243,5,5,5h3c.552,0,1-.448,1-1s-.448-1-1-1h-3c-1.654,0-3-1.346-3-3V5c0-1.654,1.346-3,3-3h4.515c.163,0,.325.008.485.023v4.977c0,1.654,1.346,3,3,3h5.813Zm-6.813-3V2.659c.379.218.732.488,1.05.806l3.485,3.485c.314.314.583.668.803,1.05h-4.338c-.551,0-1-.449-1-1Zm11.122,4.879c-1.134-1.134-3.11-1.134-4.243,0l-6.707,6.707c-.755.755-1.172,1.76-1.172,2.829v1.586c0,.552.448,1,1,1h1.586c1.069,0,2.073-.417,2.828-1.172l6.707-6.707c.567-.567.879-1.32.879-2.122s-.312-1.555-.878-2.121Zm-1.415,2.828l-6.708,6.707c-.377.378-.879.586-1.414.586h-.586v-.586c0-.534.208-1.036.586-1.414l6.708-6.707c.377-.378,1.036-.378,1.414,0,.189.188.293.439.293.707s-.104.518-.293.707Z" />
                                        </svg>
                                    </button>

                                    <button type="button" class="btn p-1" onclick="confirmModal('{{ route('customer.vehicles.reviews.delete', $review->id) }}')">
                                        <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" width="20" height="20">
                                            <path fill="#999999"
                                                d="M21,4H17.9A5.009,5.009,0,0,0,13,0H11A5.009,5.009,0,0,0,6.1,4H3A1,1,0,0,0,3,6H4V19a5.006,5.006,0,0,0,5,5h6a5.006,5.006,0,0,0,5-5V6h1a1,1,0,0,0,0-2ZM11,2h2a3.006,3.006,0,0,1,2.829,2H8.171A3.006,3.006,0,0,1,11,2Zm7,17a3,3,0,0,1-3,3H9a3,3,0,0,1-3-3V6H18Z" />
                                            <path fill="#999999" d="M10,18a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,10,18Z" />
                                            <path fill="#999999" d="M14,18a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,14,18Z" />
                                        </svg>
                                    </button>
                                </div>
                            @endif
                        </div>

                        <p>{{ $review->comment }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endauth
</div>

@push('js')
    <script>
        $(document).ready(function() {
            $('.review-btn').on('click', function() {
                if ($(this).hasClass('clicked')) {
                    return;
                }

                let rating = $(this).data('instant-rating');
                let review = $(this).find('p').text();

                $('#review-form select[name="rating"]').val(rating);
                $('#review-form textarea[name="comment"]').val(review);
                $(this).addClass('clicked');
                $(this).css('opacity', '0.5');
                $('#review-form').trigger('submit');
            });
        });
    </script>
@endpush
