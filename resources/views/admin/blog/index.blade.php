@extends(ADMIN)
@push('title', translate('All Blogs'))

@section('content')
    <div class="page-header p-0 m-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('All Blogs') }}</span>
                            <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">{{ translate('New Blog') }}</a>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row g-3">
        @if (count($blogs) > 0)
            @foreach ($blogs as $blog)
                <div class="col-sm-6 col-md-4 col-lg-4 col-xl-3">
                    <div class="card">
                        <div class="img-content-fit">
                            <img src="{{ get_image($blog->thumbnail) }}" class="card-img-top" alt="blog-thumbnail">
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="f-w-500 mb-1">
                                    <a href="{{ route('admin.blogs.edit', $blog->slug) }}" class="text-dark">
                                        {{ $blog->title }}
                                    </a>
                                </h5>

                                <div class="dropdown">
                                    <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="material-icons-two-tone f-18">more_vert</i></a>
                                    <div class="dropdown-menu dropdown-menu-end" style="">
                                        <a href="{{ route('admin.blogs.edit', $blog->slug) }}" class="dropdown-item">
                                            <i class="ti ti-pencil"></i>{{ translate('Edit') }}
                                        </a>

                                        <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.blogs.delete', $blog->slug) }}')">
                                            <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <p class="card-text ellipsis-3 mb-3">{{ $blog->short_description }}</p>
                            <a href="{{ route('blog.show', $blog->slug) }}" class="btn btn-primary">{{ translate('Preview') }}</a>
                        </div>
                    </div>

                </div>
            @endforeach


            <div class="col-12">
                <div class="d-flex justify-content-end">
                    {{ $blogs->links() }}
                </div>
            </div>
        @else
            @include('admin::empty')
        @endif
    </div>
@endsection
