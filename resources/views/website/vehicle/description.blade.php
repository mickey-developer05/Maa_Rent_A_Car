<div class="row">
    @isset($vehicle->description)
        <div class="col-12">
            <h4 class="">{{ translate('Description') }}</h4>
            <p>{{ $vehicle->description }}</p>
        </div>
    @endisset


    @if (isset($vehicle->features) && count($vehicle->features) > 0)
        <div class="col-12 pills">
            <h4 class="">{{ translate('Features') }}</h4>

            <ul class="features row">
                @foreach ($vehicle->features as $key => $feature)
                    @if (!in_array($key, ['transmission', 'fuel']))
                        <div class="col-sm-6 col-md-4">
                            <li class="check text-capitalize"><span class="ion-ios-checkmark"></span>{{ str_replace('_', ' ', $key) }}</li>
                        </div>
                    @endif
                @endforeach
            </ul>
        </div>
    @endif
</div>
