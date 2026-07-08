@extends(ADMIN)
@push('title', translate('Destination Rents'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('Destination Rents') }}</span>
            <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.destination.rents.create') }}', 'New Rent')">{{ translate('New Rent') }}</button>
        </h5>
    </div>


    <div class="table-responsive">
        <table class="table text-nowrap customize-table mb-0 align-middle">
            <thead class="text-dark">
                <tr>
                    <th>#</th>
                    <th>{{ translate('Location A') }}</th>
                    <th>{{ translate('Location B') }}</th>
                    <th>{{ translate('Rent') }}</th>
                    <th class="text-center">{{ translate('Option') }}</th>
                </tr>
            </thead>

            <tbody>
                @if (count($rents) > 0)
                    @foreach ($rents as $key => $rent)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $rent->fromLocation?->title }}</td>
                            <td>{{ $rent->toLocation?->title }}</td>
                            <td>{{ currency($rent->rent) }}</td>

                            <td>
                                <div class="dropdown d-flex justify-content-center">
                                    <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="ti ti-dots-vertical fs-5"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end">
                                        <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.destination.rents.edit', $rent->id) }}', 'Edit Rent')">
                                            <i class="ti ti-pencil"></i>
                                            {{ translate('Edit') }}
                                        </button>

                                        <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.destination.rents.delete', $rent->id) }}')">
                                            <i class="ti ti-trash"></i>
                                            {{ translate('Delete') }}
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5">@include('admin::empty')</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="col-12 mt-3">
        <div class="d-flex justify-content-end">
            {{ $rents->links() }}
        </div>
    </div>
@endsection
