<form action="{{ route('admin.payment.options.store') }}" method="post" enctype="multipart/form-data">@csrf
    <div class="form-group mb-3">
        <label for="title" class="form-label">{{ translate('Title') }}</label>
        <input type="text" name="title" id="title" class="form-control" placeholder="{{ translate('e.g. Bkash/Nagad/Rocket/DBL') }}" required />
    </div>

    <div class="row">
        <div class="col-6">
            <div class="form-group mb-3">
                <label for="info" class="form-label">{{ translate('Info') }}</label>
                <input type="info" name="info" id="info" class="form-control" placeholder="{{ translate('e.g. Agent/Personal/Other Info') }}" />
            </div>
        </div>

        <div class="col-6">
            <div class="form-group mb-3">
                <label for="optional-info" class="form-label">{{ translate('Account') }}</label>
                <input type="text" name="optional_info" id="optional-info" class="form-control" placeholder="{{ translate('e.g. 01XXXXXXXXX') }}" />
            </div>
        </div>
    </div>

    <div class="form-group mb-3">
        <label for="banner" class="form-label">{{ translate('Payment Banner') }}</label>
        <div class="vehicle-img-upload image-upload-area">
            <img src="{{ get_image() }}" id="preview-payment-thumbnail" alt="preview-payment-thumbnail">
        </div>
        <input type="file" id="banner" name="banner" accept="image/*" hidden onchange="loadImage(this, '#preview-payment-thumbnail')">
    </div>

    <div class="float-end">
        <button type="submit" class="btn btn-primary">{{ translate('Create') }}</button>
    </div>
</form>

@include('config.scripts')
