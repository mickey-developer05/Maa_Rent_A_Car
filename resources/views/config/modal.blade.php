<!-- normal modal -->
<div class="placeholder-content d-none">
    <div class="d-flex justify-content-center align-items-center">
        <div class="spinner-border text-primary spinner-border-lg" role="status">
            <span class="visually-hidden">{{ translate('Loading...') }}</span>
        </div>
    </div>
    <p class="py-4 text-center">{{ translate('Loading please wait...') }}</p>
</div>



<!-- normal modal -->
<div class="modal fade ad-modal" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 f-w-500" id="modalLabel"></h1>
                <button type="button" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fi fi-br-cross-small"></i>
                </button>
            </div>
            <div class="modal-body">
            </div>
        </div>
    </div>
</div>

<!-- alert modal start -->
<div class="modal fade ad-modal" id="confirm-modal" role="dialog" tabindex="-1" aria-labelledby="confirm-modal-label" aria-hidden="true">
    <div class="modal-dialog sm-modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="ad-modal-form">
                    <div class="sm-modal-content border-0">
                        <p class="fs-5 text-center f-w-500">
                            {{ translate('Are you sure ?') }}
                        </p>
                        <p class="fw-medium fs-12px mt-2 mb-4 text-center">
                            <span class="d-block">{{ translate('If you choose "Confirm"') }}</span>
                            <span>{{ translate('You\'ll not be able to undo the action.') }}</span>
                        </p>
                    </div>
                    <div class="d-flex align-item-center justify-content-center mt-3 gap-2">
                        <button type="button" data-bs-dismiss="modal" class="btn btn-secondary">{{ translate('Cancle') }}</button>
                        <a href="javascript:void(0);" class="btn btn-danger">{{ translate('Confirm') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    function modal(url = '', title = '', size = 'modal-md') {

        // load the spinner on every open
        let placeholder = $('.placeholder-content').html();
        $('#modal .modal-body').empty().html(placeholder);

        // set modal data
        $('#modal .modal-title').html(title);
        $('#modal .modal-dialog').addClass(size);
        $("#modal").modal('show');

        $.ajax({
            type: 'get',
            url: url,
            success: function(response) {
                if (response) {
                    $('#modal .modal-body').empty().html(response);
                }
            }
        });
    }

    function confirmModal(url) {
        let setUrl = $('#confirm-modal a').attr('href', url);
        $('#confirm-modal').modal('show');
    }
</script>
