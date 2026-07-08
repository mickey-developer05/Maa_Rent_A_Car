<form action="{{ route('admin.settings.update', ['type' => 'legal_docs']) }}" method="post" enctype="multipart/form-data">@csrf

    <div class="row">
        <h5 class="pb-3 border-bottom my-3">{{ translate('Legal Documents') }}</h5>

        <div class="row mb-4">
            <div class="col-12 col-md-6">
                <div class="form-group">
                    <div class="form-group">
                        <input type="file" class="form-control" name="legal_docs[]" id="gallery" accept="image/*" multiple>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cols-6 g-3" id="imageGallery"></div>

        <div class="row">

            @php
                $legal_docs = $settings['legal_docs'] ? json_decode($settings['legal_docs'], true) : [];
            @endphp

            @foreach ($legal_docs ?? [] as $index => $img)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="gallery-img">
                        <img src="{{ get_image($img) }}">
                        <button type="button" class="remove-img-btn" data-type="legal_docs" data-image="{{ $img }}">X</button>
                    </div>
                </div>
            @endforeach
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


@push('js')
    <script>
        'use strict'

        $(document).ready(function() {
            $('button.remove-img-btn').on('click', function() {
                let img = $(this).data('image');
                let type = $(this).data('type');
                let galleryImg = $(this);

                $.ajax({
                    type: "post",
                    url: "{{ route('admin.docs.delete') }}",
                    data: {
                        type: type,
                        img: img
                    },
                    success: function(response) {
                        processServerResponse(response)
                        galleryImg.parent().remove()
                    }
                });
            });
        });
    </script>
@endpush
