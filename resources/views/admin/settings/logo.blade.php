<form action="{{ route('admin.settings.update', ['type' => 'logo']) }}" method="post" enctype="multipart/form-data">@csrf

    <div class="row">
        <h5 class="pb-3 border-bottom my-3">{{ translate('System Media') }}</h5>

        <div class="col-md-3">
            <div class="from-group mb-3">
                <label for="logo" class="form-label">{{ translate('System logo') }}</label>
                <div class="vehicle-img-upload image-upload-area">
                    <img src="{{ get_image(get_settings('logo')) }}" id="preview-system-logo" alt="system-logo">
                </div>
                <input type="file" id="logo" name="logo" accept="image/*" hidden onchange="loadImage(this, '#preview-system-logo')">
            </div>
        </div>

        <div class="col-md-3">
            <div class="from-group mb-3">
                <label for="favicon" class="form-label">{{ translate('System Favicon') }}</label>
                <div class="vehicle-img-upload image-upload-area">
                    <img src="{{ get_image(get_settings('favicon')) }}" id="preview-system-favicon" alt="system-favicon">
                </div>
                <input type="file" id="favicon" name="favicon" accept="image/*" hidden onchange="loadImage(this, '#preview-system-favicon')">
            </div>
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
