@extends(ADMIN)
@push('title', translate('Manage Division'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <div>
                <span>{{ $division->section_title }}</span>
            </div>

            <div>
                <a href="{{ route('admin.divisions') }}" class="btn btn-secondary mr-2">{{ translate('Back') }}</a>
                <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.divisions.manage.rent.create', $division->id) }}', 'New Rent')">{{ translate('New Rent') }}</button>
            </div>
        </h5>
    </div>


    <div class="table-responsive">
        <table class="table text-nowrap customize-table mb-0 align-middle">
            <thead class="text-dark">
                <tr>
                    <th>#</th>
                    <th>{{ translate('City') }}</th>
                    <th>{{ translate('Vehicle') }}</th>
                    <th>{{ translate('Drop Price') }}</th>
                    <th>{{ translate('Round Price') }}</th>
                    <th class="text-center">{{ translate('Option') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($rents as $key => $rent)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <p>{{ $rent->city?->title }}</p>
                        </td>

                        <td>
                            <p>{{ "{$rent->vehicle?->model?->brand?->title} {$rent->vehicle?->model?->title} {$rent->vehicle?->year}" }}</p>
                        </td>

                        <td>
                            <p>{{ currency($rent->drop_price) }}</p>
                        </td>

                        <td>
                            <p>{{ currency($rent->round_price) }}</p>
                        </td>

                        <td>
                            <div class="dropdown d-flex justify-content-center">
                                <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="ti ti-dots-vertical fs-5"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <button type="button" onclick="modal('{{ route('admin.divisions.manage.rent.edit', $rent->id) }}', 'Edit Rent')" class="dropdown-item">
                                        <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                    </button>

                                    <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.divisions.manage.rent.delete', $rent->id) }}')">
                                        <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">@include('admin::empty')</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="col-12 mt-3">
        <div class="d-flex justify-content-end">
            {{ $rents->links() }}
        </div>
    </div>
@endsection
