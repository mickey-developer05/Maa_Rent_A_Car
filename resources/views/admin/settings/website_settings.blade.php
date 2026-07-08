@extends(ADMIN)
@push('title', translate('Website Settings'))

@section('content')
    <div class="page-header p-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('Website Settings') }}</span>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.settings.update', ['type' => 'website']) }}" method="post">@csrf

                <div class="row">
                    <h5 class="pb-3 mb-3 border-bottom">{{ translate('About Us') }}</h5>
                    <div class="form-group mb-3">
                        <textarea name="about_us" id="about_us" class="summernote">{{ $settings['about_us'] }}</textarea>
                    </div>
                </div>


                <div class="row">
                    <h5 class="pb-3 mb-3 border-bottom">{{ translate('Privacy & Policy') }}</h5>
                    <div class="form-group mb-3">
                        <textarea name="privacy_policy" id="privacy_policy" class="summernote">{{ $settings['privacy_policy'] }}</textarea>
                    </div>
                </div>


                <div class="row">
                    <h5 class="pb-3 mb-3 border-bottom">{{ translate('Terms & Conditions') }}</h5>
                    <div class="form-group mb-3">
                        <textarea name="terms_and_conditions" id="terms_and_conditions" class="summernote">{{ $settings['terms_and_conditions'] }}</textarea>
                    </div>
                </div>


                <div class="row">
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
