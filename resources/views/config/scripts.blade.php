<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>

<script>
    'use strict'

    // function loadImage(elem, preview) {
    //     var x = URL.createObjectURL(event.target.files[0]);
    //     $(preview).attr('src', x);
    // }

    function loadImage(elem, preview) {
        const file = elem.files[0];
        const reader = new FileReader();

        reader.onload = function(e) {
            $(preview).attr('src', e.target.result);
        };

        if (file) {
            reader.readAsDataURL(file);
        }
    }
</script>


<script>
    $(document).ready(function() {
        let selectedFiles = [];

        $('#language-selector').change(function(e) {
            e.preventDefault();
            $(this).parent().trigger('submit');
        });

        $('#gallery').on('change', function() {
            selectedFiles = selectedFiles.concat(Array.from(this.files));

            displayPreviews();
            updateFileInput();
        });

        function displayPreviews() {
            $('#imageGallery').empty();

            selectedFiles.forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    let reader = new FileReader();

                    reader.onload = function(e) {
                        let imgWrapper = $('<div class="col-6 col-sm-4 col-md-4 col-xl-6 col-xxl-4">').attr('data-index', index);
                        let galleryDiv = $('<div class="gallery-img">');
                        let img = $('<img>').attr('src', e.target.result);

                        let removeBtn = $('<button class="remove-img remove-img-btn">').text('X').on('click', function() {
                            imgWrapper.remove();
                            const fileIndex = parseInt(imgWrapper.attr('data-index'));
                            selectedFiles.splice(fileIndex, 1);
                            displayPreviews();
                            updateFileInput();
                        });

                        galleryDiv.append(img).append(removeBtn);
                        imgWrapper.append(galleryDiv);
                        $('#imageGallery').append(imgWrapper);
                    };

                    reader.readAsDataURL(file);
                }
            });
        }

        function updateFileInput() {
            let dataTransfer = new DataTransfer();

            selectedFiles.forEach(file => {
                dataTransfer.items.add(file);
            });
            $('#gallery')[0].files = dataTransfer.files;
        }

        $('.image-upload-area').click(function() {
            var fileInput = $(this).siblings('input[type="file"]');
            if (fileInput.length) {
                fileInput.click();
            }
        });


        let heroBanner = @json(asset('website/images/bg_1.jpg'));
        $('section.hero-wrap').css({
            "backgroundImage": 'url(' + heroBanner + ')',
            "backgroundPosition": 'top'
        });

        $('.toggle-filter-content').on('click', function() {
            let filterParent = $(this).data('parent-filter');
            let parentElement = $('#' + filterParent);

            let visibility = $(this).hasClass('less') ? 'auto' : '390px';
            $(this).toggleClass(['less', 'more']);

            $(this).text($(this).hasClass('more') ? "{{ translate('Show Less') }}" : "{{ translate('Show More') }}");
            parentElement.css('height', visibility);
        });

    });
</script>
