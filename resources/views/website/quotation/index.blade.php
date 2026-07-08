@extends(WEBSITE)
@push('title', $quotation->menu_title)

@section('content')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="" width="100%">

        <div class="ftco-animate pb-3">
            <p class="breadcrumbs">
                <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                <span>{{ translate('Quotation') }}</span>
            </p>

            <h1 class="bread">{{ $quotation->menu_title }}</h1>
        </div>
    </section>

    <div class="container my-5">

        <h5 class="text-center mb-4 border py-3 fw-semibold"># {{ $quotation->section_title }}</h5>

        <p class="d-flex justify-content-between">
            <span class="text-primary fw-semibold">{{ translate('Reference') }}: {{ $quotation->reference }}</span>
            <span class="text-primary fw-semibold">{{ translate('Date') }}: {{ $quotation->date }}</span>
        </p>

        @if ($quotation->rows->count())
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle min-w-1000">
                    <thead>

                        <tr>

                            @foreach ($quotation->columns->whereNull('parent_id')->sortBy('order') as $column)
                                @if ($column->children->isEmpty())
                                    <th rowspan="2" class="border-bottom-0 min-w-180">
                                        {{ $column->title }}
                                    </th>
                                @else
                                    <th colspan="{{ $column->children->count() }}" class="border-bottom-0">
                                        {{ $column->title }}
                                    </th>
                                @endif
                            @endforeach

                        </tr>

                        <tr>

                            @foreach ($quotation->columns->whereNull('parent_id')->sortBy('order') as $column)
                                @foreach ($column->children->sortBy('order') as $child)
                                    <th class="border-bottom-0">
                                        {{ $child->title }}
                                    </th>
                                @endforeach
                            @endforeach

                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($quotation->rows as $row)
                            <tr>

                                @foreach ($quotation->columns->whereNull('parent_id')->sortBy('order') as $column)
                                    @if ($column->children->isNotEmpty())
                                        @foreach ($column->children->sortBy('order') as $child)
                                            <td>
                                                {{ $row->values[$child->id] ?? '-' }}
                                            </td>
                                        @endforeach
                                    @else
                                        <td>
                                            {{ $row->values[$column->id] ?? '-' }}
                                        </td>
                                    @endif
                                @endforeach

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        @else
            <h6 class="text-center">
                {{ translate('No data found.') }}
            </h6>
        @endif

        <div class="alert alert-warning my-4 border-4 border-top-0 border-bottom-0 border-end-0 rounded-0 border-warning" role="alert">
            <h5 class="alert-heading fw-medium mb-4">{{ translate('Terms & Conditions') }}</h5>
            {!! $quotation->terms_conditions !!}
        </div>

        @if ($quotation->regarding_name && $quotation->regarding_description)
            <div class="alert alert-secondary border-0 p-3" role="alert">
                <p class="alert-heading mb-3">{{ translate('Best Regards') }}</p>
                <p class="mb-0 fs-16 fw-semibold">{{ $quotation->regarding_name }}</p>
                <p>{{ $quotation->regarding_email }}</p>
                <p class="mb-0">{{ $quotation->regarding_description }}</p>
            </div>
        @endif
    </div>
@endsection
