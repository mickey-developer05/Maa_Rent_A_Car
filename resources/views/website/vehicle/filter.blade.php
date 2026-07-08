@php
    $active_category = request()->route()->parameter('category');
    $route_queries = request()->query();
    $route_queries = collect($route_queries)->except('page')->all();
@endphp

<div class="car-wrap rounded p-3">
    <div>
        <p class="pb-1 border-bottom d-flex justify-content-between">
            <span>{{ translate('Filter') }}</span>
            @if (!empty(request()->query()))
                <a href="{{ route('browse.vehicles') }}">{{ translate('Clear') }}</a>
            @endif
        </p>
    </div>
    <div class="row">
        <div class="col-12">

            <div class="filter mb-2">
                <p class="mb-1 text-dark fw-medium fs-14 border-bottom pb-1">{{ translate('Brands') }}</p>

                <ul>
                    @php
                        $active = request()->route()->parameter('param');
                        $route_queries = request()->query();
                        $route_queries = collect($route_queries)->except('page')->all();
                    @endphp
                    @foreach ($brands as $brand)
                        @php $route_queries['param'] = $brand->slug; @endphp

                        <li class="brand pb-1 @if ($brand->slug == $active) active @endif" id="{{ $brand->slug }}">
                            <a href="{{ route('browse.vehicles', $route_queries) }}" class="d-flex align-items-center justify-content-between">
                                <span>{{ $brand->title }}</span>
                                <span>({{ $brand->vehicles->count() }})</span>
                            </a>
                        </li>

                        <ul>
                            @foreach ($brand->models as $model)
                                @php $route_queries['param'] = $model->slug; @endphp

                                <li class="pb-1 ps-3 model @if ($model->slug == $active) active @endif" id="{{ $model->slug }}">
                                    <a href="{{ route('browse.vehicles', $route_queries) }}" class="d-flex align-items-center justify-content-between">
                                        <span>{{ $model->title }}</span>
                                        <span>({{ $model->vehicles->count() }})</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </ul>
            </div>

            <form action="{{ route('browse.vehicles', request()->route()->parameter('param')) }}" class="mt-3" method="get" id="filter-courses">
                <div class="filter mb-2" id="rent-type">
                    <p class="mb-1 text-dark fw-medium fs-14 border-bottom pb-1">{{ translate('Rent Type') }}</p>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="rent" value="all" @checked(!request()->has('rent') || request()->query('rent') == 'all') id="rent-all" />
                        <label class="form-check-label" for="rent-all">{{ translate('All') }}</label>
                    </div>

                    @foreach ($rents as $key => $rent)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="rent" value="{{ $rent->period }}" @checked(request()->has('rent') && request()->query('rent') == $rent->period) id="{{ $key }}" />
                            <label class="form-check-label" for="{{ $key }}">{{ $rent->period }}</label>
                        </div>
                    @endforeach
                </div>


                <div class="filter mb-2" id="rent-type">
                    <p class="mb-1 text-dark fw-medium fs-14 border-bottom pb-1">{{ translate('Features') }}</p>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="feature" value="all" @checked(!request()->has('feature') || request()->query('feature') == 'all') id="feature-all" />
                        <label class="form-check-label" for="feature-all">{{ translate('All') }}</label>
                    </div>

                    @foreach (['gps', 'roof_rack', 'air_condition', 'sound_system'] as $feature)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="feature" value="{{ $feature }}" @checked(request()->has('feature') && request()->query('feature') == $feature) id="{{ $feature }}" />
                            <label class="form-check-label" for="{{ $feature }}">{{ translate(str_replace('_', ' ', $feature)) }}</label>
                        </div>
                    @endforeach

                </div>
            </form>
        </div>
    </div>
</div>

@push('js')
    <script>
        $(document).ready(function() {
            $('input').change(function() {
                $('#filter-courses').trigger('submit');
            });
        });
    </script>
@endpush
