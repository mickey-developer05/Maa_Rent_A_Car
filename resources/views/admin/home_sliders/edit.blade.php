<form action="{{ route('admin.home.sliders.update', $slider->id) }}" method="post" enctype="multipart/form-data">@csrf
    <div class="form-group mb-3">
        <label for="title" class="form-label">{{ translate('Title') }}</label>
        <input type="text" name="title" value="{{ $slider->title }}" id="title" class="form-control" required />
    </div>

    <div class="form-group mb-3">
        <label for="img" class="form-label">{{ translate('Slider Image') }}</label>
        <div class="vehicle-img-upload image-upload-area">
            <img src="{{ get_image($slider->img) }}" id="preview-slider-img" alt="preview-slider-img">
        </div>
        <input type="file" id="img" name="img" accept="image/*" hidden onchange="loadImage(this, '#preview-slider-img')">
    </div>

    <div class="float-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update Slider') }}</button>
    </div>
</form>

@include('config.scripts')
