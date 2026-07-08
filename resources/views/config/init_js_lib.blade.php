<script>
    "use strict";

    $(document).ready(function() {

        if ($('.summernote').length > 0) {
            $('.summernote').each(function() {
                $(this).summernote({
                    height: 300,
                    placeholder: 'Type here...',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ]
                });
            });
        }

        if ($('.chosen-select').length > 0) {
            $('.chosen-select').each(function() {
                $(this).chosen({
                    allow_single_deselect: true,
                    no_results_text: "Oops, no match found!",
                    width: "100%"
                });
            });
        }


        if ($('input#date-range').length > 0) {
            $('input#date-range').each(function() {
                $(this).daterangepicker({
                    locale: {
                        format: 'DD-MM-YYYY'
                    }
                })
            })
        }


        if ($('select.select2').length > 0) {
            $('select.select2').each(function() {
                $(this).select2();
            })
        }

        if ($('.quill').length > 0) {
            $('.quill').each(function() {
                let $editor = $(this);
                let fieldName = $editor.data('name');

                if ($editor.data('height')) {
                    $editor.css('height', $editor.data('height') ?? 300);
                }

                // Initialize Quill
                let quill = new Quill(this, {
                    theme: 'snow',
                    placeholder: 'Start typing here...',
                    modules: {
                        toolbar: [
                            ['bold', 'italic', 'underline'],
                            [{
                                'list': 'ordered'
                            }, {
                                'list': 'bullet'
                            }],
                            ['link', 'image', 'code-block'],
                            ['clean']
                        ]
                    }
                });

                if ($editor.data('height')) {
                    $editor.find('.ql-editor').css('min-height', $editor.data('height') ?? 300);
                }

                // Set initial content from the corresponding hidden input
                let initialContent = $('input[name="' + fieldName + '"]').val();
                quill.root.innerHTML = initialContent;

                // Update hidden input on change
                quill.on('text-change', function() {
                    $('input[name="' + fieldName + '"]').val(quill.root.innerHTML);
                });
            });
        }
    });
</script>
