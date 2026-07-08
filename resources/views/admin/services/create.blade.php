<form action="{{ route('admin.our.services.store') }}" id="driver-form" method="post" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label for="title" class="form-label">{{ translate('Title') }}</label>
        <input type="text" name="title" id="title" class="form-control" />
    </div>

    <div class="form-group">
        <label for="description" class="form-label">{{ translate('Description') }}</label>
        <textarea name="description" id="description" class="form-control"></textarea>
    </div>

    <div class="form-group">
        <label for="thumbnail" class="form-label">{{ translate('Thumbnail') }}</label>
        <input type="file" name="thumbnail" id="thumbnail" class="form-control" />
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">{{ translate('Save') }}</button>
    </div>

</form>

@include('config.init_js_lib')
@include('config.scripts')
