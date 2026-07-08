@extends(ADMIN)
@push('title', translate('Home Slider'))

@section('content')
    <div class="page-header p-0 m-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('Home Slider') }}</span>
                            <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.home.sliders.create') }}', 'Add Slider')">{{ translate('Add Slider') }}</button>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row g-3">
        @if (count($sliders) > 0)
            @foreach ($sliders as $slider)
                <div class="col-sm-6 col-md-4 col-lg-4 col-xl-3">
                    <div class="card">
                        <div class="img-content-fit">
                            <img src="{{ get_image($slider->img) }}" class="card-img-top" alt="slider-img">
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="f-w-500 mb-1">
                                    <a href="#" class="text-dark">
                                        {{ $slider->title }}
                                    </a>
                                </h5>

                                <div class="dropdown">
                                    <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="material-icons-two-tone f-18">more_vert</i></a>
                                    <div class="dropdown-menu dropdown-menu-end" style="">
                                        <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.home.sliders.edit', $slider->id) }}', 'Edit Slider')">
                                            <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                        </button>

                                        <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.home.sliders.delete', $slider->id) }}')">
                                            <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach


            <div class="col-12">
                <div class="d-flex justify-content-end">
                    {{ $sliders->links() }}
                </div>
            </div>
        @else
            @include('admin::empty')
        @endif
    </div>
@endsection
