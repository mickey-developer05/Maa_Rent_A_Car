@extends(CUSTOMER)
@push('title', translate('Dashboard'))

@section('content')
    <h1>{{ translate('Welcome') }} {{ auth()->user()->name }}</h1>
@endsection
