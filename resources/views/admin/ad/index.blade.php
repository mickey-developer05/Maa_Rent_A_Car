@extends(ADMIN)
@push('title', translate('All Ads'))

@section('content')
    <div class="page-header p-0 m-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('All Ads') }}</span>
                            <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.ads.create') }}', 'New Ad')">{{ translate('New Ad') }}</button>
                        </h5>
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
                            <th>{{ translate('Sponsor Ad') }}</th>
                            <th>{{ translate('Sponsor Info') }}</th>
                            <th>{{ translate('Expiry') }}</th>
                            <th>{{ translate('Status') }}</th>
                            <th class="text-center">{{ translate('Option') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($ads) > 0)
                            @foreach ($ads as $key => $ad)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ get_image($ad->thumbnail) }}" class="rounded-2" width="50" height="42">
                                            <div class="ms-3">
                                                <h6 class="f-w-500 mb-1">
                                                    <a href="#" onclick="modal('{{ route('admin.ads.edit', $ad->slug) }}', 'Edit Ad')">{{ $ad->title }}</a>
                                                </h6>
                                            </div>
                                        </div>
                                    </td>


                                    <td>
                                        <p>{{ translate('Phone') }} : {{ $ad->phone }}</p>
                                        <p>{{ translate('Email') }} : {{ $ad->email }}</p>
                                    </td>

                                    <td>{{ date('d M, Y', strtotime($ad->expiry)) }}</td>

                                    <td>
                                        @if (strtotime('now') > strtotime($ad->expiry))
                                            <span class="badge bg-light-danger text-danger rounded-3">{{ translate('Expired') }}</span>
                                        @else
                                            <span class="badge bg-light-primary text-primary rounded-3">{{ translate('Active') }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="dropdown d-flex justify-content-center">
                                            <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ti ti-dots-vertical fs-5"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.ads.edit', $ad->slug) }}', 'Edit Ad')">
                                                    <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                                </button>

                                                <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.ads.delete', $ad->slug) }}')">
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
                    {{ $ads->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
