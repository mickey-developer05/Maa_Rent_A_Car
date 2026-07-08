@extends(ADMIN)
@push('title', translate('Drivers'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('Drivers') }}</span>
            <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.drivers.create') }}', 'New Driver')">{{ translate('New Driver') }}</button>
        </h5>
    </div>


    <div class="table-responsive">
        <table class="table text-nowrap customize-table mb-0 align-middle">
            <thead class="text-dark">
                <tr>
                    <th>#</th>
                    <th>{{ translate('Name') }}</th>
                    <th>{{ translate('Email') }}</th>
                    <th class="text-center">{{ translate('NID') }}</th>
                    <th class="text-center">{{ translate('Driving License') }}</th>
                    <th class="text-center">{{ translate('Gender') }}</th>
                    <th class="text-center">{{ translate('Option') }}</th>
                </tr>
            </thead>

            <tbody>
                @if (count($drivers) > 0)
                    @foreach ($drivers as $key => $driver)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="img-44">
                                        <img src="{{ get_image($driver->photo) }}" class="rounded-circle img-fit">
                                    </div>

                                    <div>
                                        <p>{{ $driver->name }}</p>
                                        <span>{{ $driver->phone }}</span>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $driver->email }}</td>

                            <td>
                                <div class="d-flex justify-content-center">
                                    <div class="img-44">
                                        <img src="{{ get_image($driver->nid) }}" class="rounded-3 img-fit">
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center">
                                    <div class="img-44">
                                        <img src="{{ get_image($driver->driving_license) }}" class="rounded-3 img-fit">
                                    </div>
                                </div>
                            </td>

                            <td class="text-center">{{ ucfirst($driver->gender) }}</td>

                            <td>
                                <div class="dropdown d-flex justify-content-center">
                                    <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="ti ti-dots-vertical fs-5"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end">
                                        <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.drivers.edit', $driver->id) }}', 'Edit Driver')">
                                            <i class="ti ti-pencil"></i>
                                            {{ translate('Edit') }}
                                        </button>

                                        <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.drivers.delete', $driver->id) }}')">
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
                        <td colspan="7">@include('admin::empty')</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="col-12 mt-3">
        <div class="d-flex justify-content-end">
            {{ $drivers->links() }}
        </div>
    </div>
@endsection
