@extends(CUSTOMER)
@push('title', translate('Profile'))

@section('content')
    <div class="page-header p-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('My Profile') }}</span>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('customer.profile.update') }}" method="post" enctype="multipart/form-data">@csrf

                <div class="card">
                    <div class="card-body">
                        <div class="col-12">
                            <h5>{{ translate('User Information') }}</h5>
                            <hr class="mb-4">
                        </div>

                        <div class="text-center">
                            <div class="chat-avtar d-inline-flex mx-auto">
                                <div class="form-group">
                                    <div class="box-120 vehicle-img-upload image-upload-area">
                                        <img src="{{ get_image(auth()->user()->photo ?? 'user') }}" id="preview-user-photo" alt="user-photo">
                                    </div>
                                    <input type="file" id="photo" name="photo" accept="image/*" hidden onchange="loadImage(this, '#preview-user-photo')">
                                </div>
                            </div>
                            <h3>{{ auth()->user()->name }}</h3>
                            <p class="text-muted">{{ translate('Admin') }}</p>
                        </div>

                        <div class="row mb-4">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="form-label">{{ translate('User Name') }}</label>
                                    <input type="text" class="form-control" name="name" value="{{ auth()->user()->name }}" required>
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="form-label">{{ translate('Email Address') }}</label>
                                    <input type="email" class="form-control" name="email" value="{{ auth()->user()->email }}">
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="form-label">{{ translate('Date of Birth') }}</label>
                                    <input type="date" class="form-control" name="dob" value="{{ auth()->user()->dob }}">
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="form-label">{{ translate('Phone Number') }}</label>
                                    <input type="text" class="form-control" name="phone" value="{{ auth()->user()->phone }}">
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="form-label">{{ translate('Address') }}</label>
                                    <input class="form-control" name="address" value="{{ auth()->user()->address }}"></input>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            @php $nid = auth()->user()->nid; @endphp
                            <div class="col-lg-4 col-xl-3 mb-3 mb-xl-0">
                                <div class="form-group">
                                    <label for="nid_front" class="form-label">{{ translate('National ID Front') }}</label>
                                    <div class="vehicle-img-upload image-upload-area">
                                        <img src="{{ get_image(isset($nid['front']) ? $nid['front'] : null) }}" id="preview-nid-front" alt="national-front">
                                    </div>
                                    <input type="file" id="nid_front" name="nid_front" accept="image/*" hidden onchange="loadImage(this, '#preview-nid-front')">
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-3 mb-3">
                                <div class="form-group">

                                    <label for="nid_back" class="form-label">{{ translate('National ID Back') }}</label>
                                    <div class="vehicle-img-upload image-upload-area">
                                        <img src="{{ get_image(isset($nid['back']) ? $nid['back'] : null) }}" id="preview-nid-back" alt="national-back">
                                    </div>
                                    <input type="file" id="nid_back" name="nid_back" accept="image/*" hidden onchange="loadImage(this, '#preview-nid-back')">
                                </div>
                            </div>


                            @php $passport = auth()->user()->passport; @endphp
                            <div class="col-lg-4 col-xl-3 mb-3 mb-xl-0">
                                <div class="form-group">
                                    <label for="passport_front" class="form-label">{{ translate('Passport Front') }}</label>
                                    <div class="vehicle-img-upload image-upload-area">
                                        <img src="{{ get_image(isset($passport['front']) ? $passport['front'] : null) }}" id="preview-passport-front" alt="passport-front">
                                    </div>
                                    <input type="file" id="passport_front" name="passport_front" accept="image/*" hidden onchange="loadImage(this, '#preview-passport-front')">
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-3 mb-3 mb-md-0">
                                <div class="form-group">

                                    <label for="passport_back" class="form-label">{{ translate('Passport Back') }}</label>
                                    <div class="vehicle-img-upload image-upload-area">
                                        <img src="{{ get_image(isset($passport['back']) ? $passport['back'] : null) }}" id="preview-passport-back" alt="passport-back">
                                    </div>
                                    <input type="file" id="passport_back" name="passport_back" accept="image/*" hidden onchange="loadImage(this, '#preview-passport-back')">
                                </div>
                            </div>


                            @php $license = auth()->user()->license; @endphp
                            <div class="col-lg-4 col-xl-3 mb-3 mb-xl-0">
                                <div class="form-group">
                                    <label for="driving_front" class="form-label">{{ translate('Driving License Front') }}</label>
                                    <div class="vehicle-img-upload image-upload-area">
                                        <img src="{{ get_image(isset($license['front']) ? $license['front'] : null) }}" id="preview-driving-front" alt="driving-front">
                                    </div>
                                    <input type="file" id="driving_front" name="driving_front" accept="image/*" hidden onchange="loadImage(this, '#preview-driving-front')">
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-3 mb-3 mb-md-0">
                                <div class="form-group">

                                    <label for="driving_back" class="form-label">{{ translate('Driving License Back') }}</label>
                                    <div class="vehicle-img-upload image-upload-area">
                                        <img src="{{ get_image(isset($license['back']) ? $license['back'] : null) }}" id="preview-driving-back" alt="driving-back">
                                    </div>
                                    <input type="file" id="driving_back" name="driving_back" accept="image/*" hidden onchange="loadImage(this, '#preview-driving-back')">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end btn-page">
                        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <div class="card mt-4">
        <div class="card-body">
            <form action="{{ route('password.update') }}" class="w-100" method="post" autocomplete="off">
                @csrf
                @method('put')

                <h5 class="pb-3 border-bottom my-3">{{ translate('Change Password') }}</h5>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label class="form-label">{{ translate('Current password') }}</label>
                            <input type="password" class="form-control" name="current_password" required autocomplete="off">
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label class="form-label">{{ translate('New password') }}</label>
                            <input type="password" class="form-control" name="password" required autocomplete="off">
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label class="form-label">{{ translate('Confirm password') }}</label>
                            <input type="password" class="form-control" name="password_confirmation" required autocomplete="off">
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                        </div>
                    </div>

                    <div class="col-12">

                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-primary float-end">{{ translate('Update password') }}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
