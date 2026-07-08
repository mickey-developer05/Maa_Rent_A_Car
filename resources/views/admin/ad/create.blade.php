<form action="{{ route('admin.ads.store') }}" method="post" enctype="multipart/form-data">@csrf
    <div class="form-group mb-3">
        <label for="title" class="form-label">{{ translate('Title') }}</label>
        <input type="text" name="title" id="title" class="form-control" required />
    </div>

    <div class="row">
        <div class="col-6">
            <div class="form-group mb-3">
                <label for="email" class="form-label">{{ translate('Sponsor Email') }}</label>
                <input type="email" name="email" id="email" class="form-control" />
            </div>
        </div>

        <div class="col-6">
            <div class="form-group mb-3">
                <label for="phone" class="form-label">{{ translate('Sponsor Phone') }}</label>
                <input type="phone" name="phone" id="phone" class="form-control" />
            </div>
        </div>
    </div>

    <div class="form-group mb-3">
        <label for="link" class="form-label">{{ translate('Link') }}</label>
        <input type="link" name="link" id="link" class="form-control" />
    </div>

    <div class="form-group mb-3">
        <label for="expiry" class="form-label">{{ translate('Expiry') }}</label>
        <input type="date" name="expiry" id="expiry" class="form-control" />
    </div>

    <div class="form-group mb-3">
        <label for="description" class="form-label">{{ translate('Description') }}</label>
        <textarea name="description" class="form-control" id="description"></textarea>
    </div>

    <div class="form-group mb-3">
        <label for="thumbnail" class="form-label">{{ translate('Ad Thumbnail') }}</label>
        <div class="vehicle-img-upload image-upload-area">
            <img src="{{ get_image() }}" id="preview-ad-thumbnail" alt="ad-thumbnail">
        </div>
        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" hidden onchange="loadImage(this, '#preview-ad-thumbnail')">
    </div>

    <div class="float-end">
        <button type="submit" class="btn btn-primary">{{ translate('Create Ad') }}</button>
    </div>

</form>

@include('config.scripts')
