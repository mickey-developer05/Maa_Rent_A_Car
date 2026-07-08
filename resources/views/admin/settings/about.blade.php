@extends(ADMIN)
@push('title', translate('About Settings'))

@section('content')
    <div class="page-header p-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('About Settings') }}</span>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.about.update.settings') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="about_title" class="form-label text-capitalize">{{ translate('About Title') }}</label>
                            <input type="text" name="about_title" value="{{ get_settings('about_title') }}" id="about_title" class="form-control" />
                        </div>

                        <div class="form-group">
                            <label for="about_description" class="form-label text-capitalize">{{ translate('About Description') }}</label>
                            <textarea name="about_description" id="about_description" class="form-control">{{ get_settings('about_description') }}</textarea>
                        </div>

                        <div class="from-group mb-3">
                            <label for="about-thumb" class="form-label">{{ translate('Thumbnail') }}</label>
                            <div class="vehicle-img-upload image-upload-area">
                                <img src="{{ get_image(get_settings('about_thumb')) }}" id="preview-about-thumb" alt="system-about-thumb">
                            </div>
                            <input type="file" id="about-thumb" name="about_thumb" accept="image/*" hidden onchange="loadImage(this, '#preview-about-thumb')">
                        </div>

                        <button type="submit" class="btn btn-primary">{{ translate('Save') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
