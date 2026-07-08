<section class="ftco-section blogs">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <span class="subheading">{{ translate('Blogs') }}</span>
                <h2>{{ translate('Our Recent Blogs') }}</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            @foreach ($blogs as $blog)
                <div class="col-md-4 d-flex ftco-animate">
                    <div class="blog-entry justify-content-end">
                        <a href="{{ route('blog.show', $blog->slug) }}" class="block-20">
                            <img src="{{ get_image($blog->thumbnail) }}" alt="blog-thumbnail">
                        </a>
                        <div class="text pt-4">
                            <div class="meta mb-3">
                                <div><a href="javascript:void(0);">{{ date('d M Y', strtotime($blog->created_at)) }},</a></div>
                                <div><a href="javascript:void(0);">{{ translate('By') }} {{ $blog->author->name }}</a></div>
                            </div>
                            <h3 class="heading mt-2">
                                <a href="{{ route('blog.show', $blog->slug) }}" class="ellipsis-3">{{ $blog->title }}</a>
                            </h3>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
