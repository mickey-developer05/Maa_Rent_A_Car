<form action="{{ route('admin.ads.update', $ad->slug) }}" method="post">@csrf
    <div class="form-group mb-3">
        <label for="title" class="form-label">{{ translate('Title') }}</label>
        <input type="text" name="title" value="{{ $ad->title }}" id="title" required class="form-control">
    </div>

    <div class="row">
        <div class="col-6">
            <div class="form-group mb-3">
                <label for="email" class="form-label">{{ translate('Sponsor Email') }}</label>
                <input type="email" name="email" value={{ $ad->email }} id="email" class="form-control" />
            </div>
        </div>

        <div class="col">
            <div class="form-group mb-3">
                <label for="phone" class="form-label">{{ translate('Sponsor Phone') }}</label>
                <input type="phone" name="phone" value={{ $ad->phone }} id="phone" class="form-control" />
            </div>
        </div>
    </div>

    <div class="form-group mb-3">
        <label for="link" class="form-label">{{ translate('Link') }}</label>
        <input type="link" name="link" value={{ $ad->link }} id="link" class="form-control" />
    </div>

    <div class="form-group mb-3">
        <label for="expiry" class="form-label">{{ translate('Expiry') }}</label>
        <input type="date" name="expiry" value="{{ $ad->expiry }}" id="expiry" class="form-control" />
    </div>

    <div class="form-group mb-3">
        <label for="description" class="form-label">{{ translate('Description') }}</label>
        <textarea name="description" class="form-control" id="description">{{ $ad->description }}</textarea>
    </div>

    <div class="form-group mb-3">
        <label for="thumbnail" class="form-label">{{ translate('Ad Thumbnail') }}</label>
        <div class="vehicle-img-upload image-upload-area">
            <img src="{{ get_image($ad->thumbnail) }}" id="preview-ad-thumbnail" alt="ad-thumbnail">
        </div>
        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" hidden onchange="loadImage(this, '#preview-ad-thumbnail')">
    </div>

    <div class="float-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    </div>

</form>
