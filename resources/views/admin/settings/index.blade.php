@extends(ADMIN)
@push('title', translate('Settings'))

@section('content')
    <div class="page-header p-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('Settings') }}</span>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            @include('admin::settings.basic')
            @include('admin::settings.owner_info')
            @include('admin::settings.logo')
            @include('admin::settings.legal_docs')
        </div>
    </div>
@endsection
