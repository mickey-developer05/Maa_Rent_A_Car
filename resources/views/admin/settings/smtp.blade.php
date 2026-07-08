@extends(ADMIN)
@push('title', translate('SMTP Settings'))

@section('content')
    <div class="page-header p-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('SMTP Settings') }}</span>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.settings.update', ['type' => 'smtp']) }}" method="post" enctype="multipart/form-data">@csrf

                <div class="row">
                    <h5 class="pb-3 mb-3 border-bottom">{{ translate('Configure System SMTP') }}</h5>
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="smtp_transport" class="form-label text-capitalize">{{ translate('SMTP Transport') }}</label>
                            <input type="text" name="smtp_transport" value="{{ $settings['smtp_transport'] }}" id="smtp_transport" class="form-control" required />
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="smtp_url" class="form-label text-capitalize">{{ translate('SMTP URL') }}</label>
                            <input type="text" name="smtp_url" value="{{ $settings['smtp_url'] }}" id="smtp_url" class="form-control" />
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="smtp_host" class="form-label text-capitalize">{{ translate('SMTP Host') }}</label>
                            <input type="text" name="smtp_host" value="{{ $settings['smtp_host'] }}" id="smtp_host" class="form-control" required />
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="smtp_port" class="form-label text-capitalize">{{ translate('SMTP Port') }}</label>
                            <input type="text" name="smtp_port" value="{{ $settings['smtp_port'] }}" id="smtp_port" class="form-control" required />
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="smtp_encryption" class="form-label text-capitalize">{{ translate('SMTP Encryption') }}</label>
                            <input type="text" name="smtp_encryption" value="{{ $settings['smtp_encryption'] }}" id="smtp_encryption" class="form-control" required />
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="smtp_username" class="form-label text-capitalize">{{ translate('SMTP Username') }}</label>
                            <input type="text" name="smtp_username" value="{{ $settings['smtp_username'] }}" id="smtp_username" class="form-control" required />
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="smtp_password" class="form-label text-capitalize">{{ translate('SMTP Password') }}</label>
                            <input type="text" name="smtp_password" value="{{ $settings['smtp_password'] }}" id="smtp_password" class="form-control" required />
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="float-end">
                            <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
