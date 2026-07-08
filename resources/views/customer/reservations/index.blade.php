@extends(CUSTOMER)
@push('title', translate('Reservations'))

@section('content')
    <div class="page-header p-0 m-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="row align-items-center">
                        <div class="col-sm-12 col-md-4 col-xxl-5">
                            <div class="page-header-title">
                                <h5 class="d-flex justify-content-between align-items-center mb-3 mb-md-0">
                                    <span>{{ translate('Reservations') }}</span>
                                    @if (request()->query())
                                        <a href="{{ route('customer.vehicle.reservations') }}" class="d-inline-block d-md-none">{{ translate('Clear') }}</a>
                                    @endif
                                </h5>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-8 col-xxl-7 mb-sm-3">
                            <form action="{{ route('customer.vehicle.reservations') }}" id="date-filter">
                                <div class="row">
                                    <div class="col-sm-6 col-xxl-4 offset-xxl-2">
                                        <select class="form-control" name="status">
                                            <option value="all">{{ translate('All reservations') }}</option>
                                            <option value="pending" @selected(request()->query('status') == 'pending')>{{ translate('Pending') }}</option>
                                            <option value="on-trip" @selected(request()->query('status') == 'on-trip')>{{ translate('On-trip') }}</option>
                                            <option value="complete" @selected(request()->query('status') == 'complete')>{{ translate('Complete') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 col-xxl-6 mb-2 mb-md-0 d-inline-flex gap-3 align-item-center">
                                        <input type="text" class="form-control" name="date" value="{{ date('d-m-Y', strtotime($s_date)) }} - {{ date('d-m-Y', strtotime($e_date)) }}" id="date-range">

                                        @if (request()->query())
                                            <a href="{{ route('customer.vehicle.reservations') }}" class="btn btn-primary d-none d-md-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ translate('Cancel Filter') }}">
                                                <i class="fi fi-rr-circle-xmark"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row g-3">
        <div class="col-12">
            <div class="table-responsive">
                <table class="table text-nowrap customize-table mb-0 align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th>#</th>
                            <th>{{ translate('Vehicle') }}</th>
                            <th>{{ translate('Journey') }}</th>
                            <th>{{ translate('Pick-Up Time') }}</th>
                            <th>{{ translate('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($reservations) > 0)
                            @foreach ($reservations as $key => $reservation)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ get_image($reservation->vehicle->thumbnail) }}" class="rounded-2" width="50" height="42">
                                            <div class="ms-3">
                                                <h6 class="f-w-500">
                                                    <p>
                                                        {{ $reservation->vehicle?->model?->brand?->title }}
                                                        {{ $reservation->vehicle?->model?->title }}
                                                        {{ $reservation->vehicle?->year }}
                                                    </p>
                                                    <span class="d-block">
                                                        {{ $reservation->rent?->period }}
                                                        {{ currency($reservation->rent?->rent ?? 0) }}
                                                    </span>
                                                </h6>
                                            </div>
                                        </div>
                                    </td>


                                    <td>
                                        <p>{{ $reservation->pick_up_location }} -- {{ $reservation->drop_off_location }}</p>
                                    </td>


                                    <td>{{ date('d M, Y - h:i: A', strtotime($reservation->pick_up_time)) }}</td>

                                    <td>
                                        @if ($reservation->status == 1)
                                            <span class="badge bg-light-primary text-primary rounded-3">{{ translate('On Trip') }}</span>
                                        @elseif ($reservation->status == 2)
                                            <span class="badge bg-light-success text-success rounded-3">{{ translate('Complete') }}</span>
                                        @else
                                            <span class="badge bg-light-danger text-danger rounded-3">{{ translate('Pending') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7">@include('customer::empty')</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="col-12 mt-3">
                <div class="d-flex justify-content-end">
                    {{ $reservations->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('.applyBtn').on('click', function() {
                setTimeout(() => {
                    $('#date-filter').trigger('submit');
                }, 500);
            });

            $('#date-filter select').on('change', function() {
                $('#date-filter').trigger('submit');
            });
        });
    </script>
@endpush
