<form action="{{ route('admin.settings.update', ['type' => 'owner_info']) }}" method="post" enctype="multipart/form-data">@csrf

    <div class="row justify-content-center">
        <h5 class="pb-3 border-bottom my-3">{{ translate('Owner Info') }}</h5>

        <div class="col-md-5">
            <div class="from-group mb-3">
                <label for="owner-1" class="form-label">{{ translate('Owner 1') }}</label>
                <div class="vehicle-img-upload image-upload-area">
                    <img src="{{ get_image(get_settings('owner_one_photo')) }}" id="preview-owner-1" alt="system-owner-1">
                </div>
                <input type="file" id="owner-1" name="owner_one_photo" accept="image/*" hidden onchange="loadImage(this, '#preview-owner-1')">
            </div>

            <div class="from-group mb-3">
                <label for="owner_one_info" class="form-label">{{ translate('info') }}</label>
                <textarea id="owner_one_info" name="owner_one_info" class="form-control">{{ $settings['owner_one_info'] }}</textarea>
            </div>
        </div>


        <div class="col-md-5">
            <div class="from-group mb-3">
                <label for="owner-2" class="form-label">{{ translate('Owner 2') }}</label>
                <div class="vehicle-img-upload image-upload-area">
                    <img src="{{ get_image(get_settings('owner_two_photo')) }}" id="preview-owner-2" alt="system-owner-2">
                </div>
                <input type="file" id="owner-2" name="owner_two_photo" accept="image/*" hidden onchange="loadImage(this, '#preview-owner-2')">
            </div>

            <div class="from-group mb-3">
                <label for="owner_two_info" class="form-label">{{ translate('info') }}</label>
                <textarea id="owner_two_info" name="owner_two_info" class="form-control">{{ $settings['owner_two_info'] }}</textarea>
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
