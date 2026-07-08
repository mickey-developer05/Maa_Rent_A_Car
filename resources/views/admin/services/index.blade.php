@extends(ADMIN)
@push('title', translate('Our Services'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('Our Services') }}</span>
            <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.our.services.create') }}', 'New Service')">{{ translate('New Service') }}</button>
        </h5>
    </div>


    <div class="table-responsive">
        <table class="table text-nowrap customize-table mb-0 align-middle">
            <thead class="text-dark">
                <tr>
                    <th>#</th>
                    <th>{{ translate('Thumbnail') }}</th>
                    <th>{{ translate('Title') }}</th>
                    <th>{{ translate('Description') }}</th>
                    <th class="text-center">{{ translate('Option') }}</th>
                </tr>
            </thead>

            <tbody>
                @if (count($services) > 0)
                    @foreach ($services as $key => $service)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="img-44">
                                        <img src="{{ get_image($service->thumbnail) }}" class="rounded-3 img-fit">
                                    </div>
                                </div>
                            </td>

                            <td>{{ $service->title }}</td>
                            <td>{{ $service->description }}</td>


                            <td>
                                <div class="dropdown d-flex justify-content-center">
                                    <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="ti ti-dots-vertical fs-5"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end">
                                        <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.our.services.edit', $service->id) }}', 'Edit Service')">
                                            <i class="ti ti-pencil"></i>
                                            {{ translate('Edit') }}
                                        </button>

                                        <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.our.services.delete', $service->id) }}')">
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
                        <td colspan="4">@include('admin::empty')</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="col-12 mt-3">
        <div class="d-flex justify-content-end">
            {{ $services->links() }}
        </div>
    </div>
@endsection
