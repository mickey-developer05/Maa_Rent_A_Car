@extends(ADMIN)
@push('title', $quotation->title)

@section('content')
    <div class="page-header p-0 m-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.quotations') }}" class="btn btn-primary">{{ translate('Back') }}</a>
                            <span>{{ $quotation->title }}</span>
                            <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.quotation.management.create', $quotation->slug) }}', 'New Rent Quotation')">{{ translate('New Rent Quotation') }}</button>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row g-3">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table text-nowrap customize-table mb-0 align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th>#</th>
                            <th>{{ translate('Destination') }}</th>
                            <th>{{ translate('Vehicle') }}</th>
                            <th>{{ translate('Drop') }}</th>
                            <th>{{ translate('Up Down') }}</th>
                            <th class="text-center">{{ translate('Option') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if (count($rent_quotations) > 0)
                            @foreach ($rent_quotations as $key => $rent_quotation)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $rent_quotation->destination?->location }}</td>
                                    <td>{{ "{$rent_quotation->vehicle->model->brand->title} {$rent_quotation->vehicle->model->title} {$rent_quotation->vehicle->year}" }}</td>
                                    <td>{{ currency($rent_quotation->drop) }}</td>
                                    <td>{{ currency($rent_quotation->up_down) }}</td>

                                    <td>
                                        <div class="dropdown d-flex justify-content-center">
                                            <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ti ti-dots-vertical fs-5"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.quotation.management.edit', [$quotation->slug, $rent_quotation->id]) }}', 'Edit Rent Quotation')">
                                                    <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                                </button>

                                                <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.quotation.management.delete', [$quotation->slug, $rent_quotation->id]) }}')">
                                                    <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6">@include('admin::empty')</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="col-12 mt-3">
                <div class="d-flex justify-content-end">
                    {{ $rent_quotations->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
