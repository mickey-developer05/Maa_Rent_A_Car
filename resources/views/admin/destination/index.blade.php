@extends(ADMIN)
@push('title', translate('Destinations'))

@section('content')
    <div class="page-header p-0 m-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('Destinations') }}</span>
                            <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.destinations.create') }}', 'New Destination')">{{ translate('New Destination') }}</button>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row g-3">
        <div class="col-md-8 offset-md-2">
            <div class="table-responsive">
                <table class="table text-nowrap customize-table mb-0 align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th>#</th>
                            <th>{{ translate('Destination') }}</th>
                            <th>{{ translate('Vehicles') }}</th>
                            <th class="text-center">{{ translate('Option') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if (count($destinations) > 0)
                            @foreach ($destinations as $key => $destination)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $destination->location }}</td>
                                    <td>{{ $destination->quotations_count }}</td>

                                    <td>
                                        <div class="dropdown d-flex justify-content-center">
                                            <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ti ti-dots-vertical fs-5"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.destinations.edit', $destination->id) }}', 'Edit Destination')">
                                                    <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                                </button>

                                                <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.destinations.delete', $destination->id) }}')">
                                                    <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4">@include('admin::empty')</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="col-12 mt-3">
                <div class="d-flex justify-content-end">
                    {{ $destinations->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
