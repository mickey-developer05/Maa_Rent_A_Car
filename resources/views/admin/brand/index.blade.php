@extends(ADMIN)
@push('title', translate('Vehicle Brands'))

@section('content')

    <div class="page-header p-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('All Brands') }}</span>
                            <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.vehicles.brands.create') }}', 'New Brand')">{{ translate('New Brand') }}</button>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        @if (count($brands) > 0)
            @foreach ($brands as $brand)
                <div class="col-sm-6 col-md-4 col-lg-4 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-2">
                                <h6 class="text-muted">
                                    <span>{{ $brand->title }}</span>
                                </h6>

                                <div class="d-flex justify-content-between">

                                    <div class="dropdown">
                                        <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="ti ti-dots-vertical fs-5"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end" style="">
                                            <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.vehicles.models.create', ['brand_id' => $brand->id]) }}', 'New {{ $brand->title }} Model')">
                                                <i class="ti ti-plus"></i>{{ translate('Add Model') }}
                                            </button>


                                            <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.vehicles.brands.edit', $brand->id) }}', 'Edit Brand')">
                                                <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                            </button>

                                            <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.vehicles.brands.delete', $brand->id) }}')">
                                                <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="models">
                                @foreach ($brand->models as $key => $model)
                                    <div class="model d-flex justify-content-between align-items-center">
                                        <p class="sub-elem cursor-pointer">{{ $key + 1 }}. {{ $model->title }}</p>

                                        <div class="dropdown">
                                            <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ti ti-dots-vertical fs-5"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end" style="">
                                                <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.vehicles.models.edit', [$model->id, 'brand_id' => $brand->id]) }}', 'Edit Model')">
                                                    <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                                </button>

                                                <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.vehicles.models.delete', [$model->id, 'brand_id' => $brand->id]) }}')">
                                                    <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="col-12">
                <div class="d-flex justify-content-end">
                    {{ $brands->links() }}
                </div>
            </div>
        @else
            @include('admin::empty')
        @endif
    </div>
@endsection
