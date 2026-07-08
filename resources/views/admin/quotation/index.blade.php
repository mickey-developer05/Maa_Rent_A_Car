@extends(ADMIN)
@push('title', translate('Quotation'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('Quotation') }}</span>
            <a href="{{ route('admin.quotations.create') }}" class="btn btn-primary">{{ translate('New Quotation') }}</a>
        </h5>
    </div>


    <div class="table-responsive">
        <table class="table text-nowrap customize-table mb-0 align-middle">
            <thead class="text-dark">
                <tr>
                    <th>#</th>
                    <th>{{ translate('Menu Title') }}</th>
                    <th>{{ translate('Reference') }}</th>
                    <th>{{ translate('Date') }}</th>
                    <th class="text-center">{{ translate('Option') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($quotations as $key => $quotation)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <p>{{ $quotation->menu_title }}</p>
                        </td>

                        <td>
                            <p>{{ $quotation->reference }}</p>
                        </td>

                        <td>
                            <p>{{ $quotation->date }}</p>
                        </td>

                        <td>
                            <div class="dropdown d-flex justify-content-center">
                                <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="ti ti-dots-vertical fs-5"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a href="{{ route('admin.quotations.edit', $quotation->id) }}" class="dropdown-item">
                                        <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                    </a>

                                    <a href="{{ route('admin.quotations.manage', $quotation->id) }}" class="dropdown-item">
                                        <i class="ti ti-settings"></i>{{ translate('Manage') }}
                                    </a>

                                    <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.quotations.delete', $quotation->id) }}')">
                                        <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">@include('admin::empty')</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="col-12 mt-3">
        <div class="d-flex justify-content-end">
            {{ $quotations->links() }}
        </div>
    </div>
@endsection
