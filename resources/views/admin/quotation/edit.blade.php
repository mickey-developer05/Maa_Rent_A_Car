@extends(ADMIN)
@push('title', translate('Edit Quotation'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('Update Quotation') }}</span>
            <div>
                <a href="{{ route('admin.quotations') }}" class="btn btn-secondary mr-2">{{ translate('Back') }}</a>
                <button type="submit" form="division-form" class="btn btn-primary">{{ translate('Update') }}</button>
            </div>
        </h5>
    </div>


    <form action="{{ route('admin.quotations.update', $quotation->id) }}" id="division-form" method="post">
        @csrf

        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">{{ translate('General') }}</h6>
                    </div>

                    <div class="card-body">
                        <div class="form-group">
                            <label for="menu_title" class="form-label">{{ translate('Menu Title') }}</label>
                            <input type="text" name="menu_title" id="menu_title" class="form-control" value="{{ old('menu_title', $quotation->menu_title) }}" required />
                        </div>

                        <div class="form-group">
                            <label for="section_title" class="form-label">{{ translate('Section Title') }}</label>
                            <input type="text" name="section_title" id="section_title" class="form-control" value="{{ old('section_title', $quotation->section_title) }}" required />
                        </div>

                        <div class="form-group">
                            <label for="reference" class="form-label">{{ translate('Reference') }}</label>
                            <input type="text" name="reference" id="reference" class="form-control" value="{{ old('reference', $quotation->reference) }}" required />
                        </div>

                        <div class="form-group">
                            <label for="date" class="form-label">{{ translate('Date') }}</label>
                            <input type="date" name="date" id="date" class="form-control" value="{{ old('date', $quotation->date) }}" required />
                        </div>

                        <div class="form-group">
                            <label for="regarding_name" class="form-label">{{ translate('Regarding Name') }}</label>
                            <input type="text" name="regarding_name" id="regarding_name" class="form-control" value="{{ old('regarding_name', $quotation->regarding_name) }}" required />
                        </div>

                        <div class="form-group">
                            <label for="regarding_email" class="form-label">{{ translate('Regarding Email') }}</label>
                            <input type="email" name="regarding_email" id="regarding_email" class="form-control" value="{{ old('regarding_email', $quotation->regarding_email) }}" required />
                        </div>

                        <div class="form-group mb-0">
                            <label for="regarding_description" class="form-label">{{ translate('Regarding Description') }}</label>
                            <textarea name="regarding_description" id="regarding_description" class="form-control">{{ old('regarding_description', $quotation->regarding_description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">{{ translate('Terms & Conditions') }}</h6>
                    </div>

                    <div class="card-body">
                        <div class="form-group">
                            <div class="quill" data-name="terms_conditions" data-height="300">
                                {!! old('terms_conditions', $quotation->terms_conditions) !!}
                            </div>
                            <input type="hidden" name="terms_conditions" id="terms_conditions" value="{{ old('terms_conditions', $quotation->terms_conditions) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
