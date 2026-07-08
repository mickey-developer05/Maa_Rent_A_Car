@extends(ADMIN)
@push('title', translate('All Vehicles'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('All Vehicles') }}</span>
            <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary">{{ translate('New Vehicle') }}</a>
        </h5>
    </div>


    <div class="row">
        <div class="col-12">
            <div class="table-responsive">
                <table class="table text-nowrap customize-table mb-0 align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th>#</th>
                            <th>{{ translate('Vehicle') }}</th>
                            <th>{{ translate('Info') }}</th>
                            <th>{{ translate('Capacity') }}</th>
                            <th>{{ translate('Status') }}</th>
                            <th class="text-center">{{ translate('Option') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($vehicles) > 0)
                            @foreach ($vehicles as $key => $vehicle)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ get_image($vehicle->thumbnail) }}" class="rounded-2" width="50" height="42">
                                            <div class="ms-3">
                                                <h6 class="f-w-500 mb-1">
                                                    <a href="{{ route('admin.vehicles.edit', $vehicle->code) }}">
                                                        {{ "{$vehicle->model?->brand?->title} {$vehicle->model?->title} {$vehicle->year}" }}
                                                    </a>
                                                </h6>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <p>
                                            <span class="text-sm">{{ translate('License') }}: </span>
                                            {{ $vehicle->license_plate }}
                                        </p>

                                        <p>
                                            <span class="text-sm">{{ translate('Chassis') }}: </span>
                                            {{ $vehicle->chassis_number }}
                                        </p>
                                    </td>

                                    <td>
                                        <p><i class="ti ti-users me-1"></i>{{ $vehicle->seating_capacity }}</p>
                                    </td>


                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if (!$vehicle->reservation()->exists())
                                                <span class="badge bg-light-success text-success rounded-3">{{ translate('Available') }}</span>
                                            @else
                                                @if ($vehicle->reservation->status == 1)
                                                    <span class="badge bg-light-primary text-primary rounded-3">{{ translate('On Trip') }}</span>
                                                @elseif ($vehicle->reservation->status == 2)
                                                    <span class="badge bg-light-success text-success rounded-3">{{ translate('Available') }}</span>
                                                @else
                                                    <span class="badge bg-light-danger text-danger rounded-3">{{ translate('Pending') }}</span>
                                                @endif
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <div class="dropdown d-flex justify-content-center">
                                            <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ti ti-dots-vertical fs-5"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a href="{{ route('admin.vehicles.edit', $vehicle->code) }}" class="dropdown-item">
                                                    <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                                </a>

                                                <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.vehicles.delete', $vehicle->code) }}')">
                                                    <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="" colspan="6">@include('admin::empty')</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
