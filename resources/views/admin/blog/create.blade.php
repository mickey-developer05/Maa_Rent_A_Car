@extends(ADMIN)
@push('title', translate('Add Blog'))

@section('content')
    <div class="page-header p-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('Add Blog') }}</span>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row g-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.blogs.store') }}" method="post" enctype="multipart/form-data">@csrf

                        <div class="row mb-3">

                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label for="title" class="form-label">{{ translate('Title') }}</label>
                                    <input type="text" class="form-control" name="title" id="title" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label for="short_description" class="form-label">{{ translate('Short Description') }}</label>
                                    <textarea name="short_description" class="form-control"></textarea>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label for="description" class="form-label">{{ translate('Description') }}</label>
                                    <textarea name="description" class="summernote" id="summernote"></textarea>
                                </div>
                            </div>

                            <div class="col-md-6 mb-md-0">
                                <div class="from-group">
                                    <label for="thumbnail" class="form-label">{{ translate('Blog Thumbnail') }}</label>
                                    <div class="vehicle-img-upload image-upload-area">
                                        <img src="{{ get_image() }}" id="preview-blog-thumbnail" alt="blog-thumbnail">
                                    </div>
                                    <input type="file" id="thumbnail" name="thumbnail" accept="image/*" hidden onchange="loadImage(this, '#preview-blog-thumbnail')">
                                </div>
                            </div>

                            <div class="col-md-6 mb-md-0">
                                <div class="from-group">
                                    <label for="banner" class="form-label">{{ translate('Blog Banner') }}</label>
                                    <div class="vehicle-img-upload image-upload-area">
                                        <img src="{{ get_image() }}" id="preview-blog-banner" alt="blog-banner">
                                    </div>
                                    <input type="file" id="banner" name="banner" accept="image/*" hidden onchange="loadImage(this, '#preview-blog-banner')">
                                </div>
                            </div>
                        </div>

                        <div class="float-end">
                            <button type="submit" class="btn btn-primary">{{ translate('Add Blog') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
