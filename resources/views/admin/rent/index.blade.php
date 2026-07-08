@extends(ADMIN)
@push('title', translate('Vehicle Rents'))

@section('content')
    <div class="page-header p-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('Vehicle Rents') }}</span>
                            <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.vehicles.rents.create') }}', 'New Rent')">{{ translate('New Rent') }}</button>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="row g-3">
        @if (count($vehicles) > 0)
            @foreach ($vehicles as $vehicle)
                <div class="col-sm-6 col-md-4 col-lg-4 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2 text-muted border-bottom pb-1">
                                {{ $vehicle->model->brand->title }}, {{ $vehicle->model->title }}, {{ $vehicle->year }}
                            </h6>

                            @foreach ($vehicle->rents as $key => $rent)
                                <div class="ps-2 d-flex justify-content-between">
                                    <div class="w-100 d-flex justify-content-between pe-2">
                                        <span>{{ $rent->period }}</span>
                                        <span>{{ $rent->rent }}</span>
                                    </div>

                                    <div class="dropdown">
                                        <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="ti ti-dots-vertical fs-5"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end" style="">
                                            <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.vehicles.rents.edit', $rent->id) }}', 'Edit Rent')">
                                                <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                            </button>

                                            <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.vehicles.rents.delete', $rent->id) }}')">
                                                <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="col-12">
                <div class="d-flex justify-content-end">
                    {{ $vehicles->links() }}
                </div>
            </div>
        @else
            @include('admin::empty')
        @endif
    </div>
@endsection
