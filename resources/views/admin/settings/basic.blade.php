<form action="{{ route('admin.settings.update', ['type' => 'basic']) }}" method="post" enctype="multipart/form-data">@csrf

    <div class="row">
        <h5 class="pb-3 mb-3 border-bottom">{{ translate('Basic Settings') }}</h5>
        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="system_title" class="form-label text-capitalize">{{ translate('System Title') }}</label>
                <input type="text" name="system_title" value="{{ $settings['system_title'] }}" id="system_title" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="system_email" class="form-label text-capitalize">{{ translate('System Email') }}</label>
                <input type="text" name="system_email" value="{{ $settings['system_email'] }}" id="system_email" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="system_phone" class="form-label text-capitalize">{{ translate('System Phone') }}</label>
                <input type="text" name="system_phone" value="{{ $settings['system_phone'] }}" id="system_phone" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="slogan" class="form-label text-capitalize">{{ translate('Slogan') }}</label>
                <input type="text" name="slogan" value="{{ $settings['slogan'] }}" id="slogan" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="time" class="form-label text-capitalize">{{ translate('Available Time') }}</label>
                <input type="text" name="time" value="{{ $settings['time'] }}" id="time" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="address" class="form-label text-capitalize">{{ translate('Address') }}</label>
                <input type="text" name="address" value="{{ $settings['address'] }}" id="address" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="facebook" class="form-label text-capitalize">{{ translate('Facebook') }}</label>
                <input type="text" name="facebook" value="{{ $settings['facebook'] }}" id="facebook" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="linkedin" class="form-label text-capitalize">{{ translate('Linkedin') }}</label>
                <input type="text" name="linkedin" value="{{ $settings['linkedin'] }}" id="linkedin" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="twitter" class="form-label text-capitalize">{{ translate('Twitter') }}</label>
                <input type="text" name="twitter" value="{{ $settings['twitter'] }}" id="twitter" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="instagram" class="form-label text-capitalize">{{ translate('Instagram') }}</label>
                <input type="text" name="instagram" value="{{ $settings['instagram'] }}" id="instagram" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="whatsapp" class="form-label text-capitalize">{{ translate('Whatsapp') }}</label>
                <input type="text" name="whatsapp" value="{{ $settings['whatsapp'] }}" id="whatsapp" class="form-control" />
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="map_api" class="form-label text-capitalize">{{ translate('Map Api') }}</label>
                <input type="text" name="map_api" value="{{ $settings['map_api'] }}" id="map_api" class="form-control" />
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
