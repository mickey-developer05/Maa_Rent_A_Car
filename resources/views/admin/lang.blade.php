@extends(ADMIN)
@section('content')
    <div class="row mb-4">
        <div class="col-3">
            <input type="text" class="form-control" id="select-language">
        </div>
        <div class="col-3">
            <button class="btn btn-primary" id="load-phrases">{{ translate('Load phrases') }}</button>
            <button class="btn btn-primary" id="update-phrases">{{ translate('Update') }}</button>
        </div>
    </div>

    <form action="" id="phrases-form">
        <div class="row">
            @foreach ($phrases as $key => $phrase)
                <div class="col-md-2 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="{{ $key }}" class="text-capitalize" data-phrase="{{ $phrase }}">{{ $phrase }}</label>
                                <textarea type="text" name="{{ $phrase }}" class="form-control" id="{{ $key }}" data-phrase="{{ $phrase }}"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </form>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // Load phrases into the input fields
            $('#load-phrases').on('click', function() {
                $('label[data-phrase]').each(function() {
                    var labelText = $(this).text().trim();
                    var inputId = $(this).attr('for');
                    $('#' + inputId).val(labelText);
                });
            });

            // Update phrases via AJAX
            $('#update-phrases').on('click', function() {
                var inputValues = {};

                $('#phrases-form textarea').each(function() {
                    inputValues[$(this).data('phrase')] = $(this).val();
                });

                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.update.language') }}",
                    data: {
                        translateTo: $('#select-language').val(),
                        phrases: inputValues
                    },
                    success: function(response) {
                        console.log(response.data);

                        alert(response.status)
                    },
                    error: function(xhr, status, error) {
                        console.error("An error occurred:", error);
                    }
                });
            });
        });
    </script>
@endpush
