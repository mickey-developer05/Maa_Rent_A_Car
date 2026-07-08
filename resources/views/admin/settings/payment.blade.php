<form action="{{ route('admin.settings.update') }}" method="post" enctype="multipart/form-data">@csrf

    <div class="row">
        <h5 class="pb-3 border-bottom my-3">{{ translate('Payment Options') }}</h5>

        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="bkash" class="form-label text-capitalize">{{ translate('Bkash') }}</label>
                <input type="text" name="bkash" value="{{ $settings['bkash'] }}" id="bkash" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="nagad" class="form-label text-capitalize">{{ translate('Nagad') }}</label>
                <input type="text" name="nagad" value="{{ $settings['nagad'] }}" id="nagad" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="roket" class="form-label text-capitalize">{{ translate('Roket') }}</label>
                <input type="text" name="roket" value="{{ $settings['roket'] }}" id="roket" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="dbbl" class="form-label text-capitalize">{{ translate('DBBL') }}</label>
                <input type="text" name="dbbl" value="{{ $settings['dbbl'] }}" id="dbbl" class="form-control" />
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
