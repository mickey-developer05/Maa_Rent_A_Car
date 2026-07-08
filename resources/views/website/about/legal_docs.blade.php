<style>
    .gateway .banner {
        height: 250px;
    }
</style>

<section class="ftco-section bg-light pt-0 rating-wrap">
    <div class="container-lg">
        <div class="row justify-content-center">

            <h3 class="head mt-4 mb-3 text-center fs-4 fw-semibold">{{ translate('Company Legal Documents') }}</h3>

            @php
                $legal_docs = get_settings('legal_docs');
                $docs = $legal_docs ? json_decode($legal_docs, true) : [];
            @endphp

            @foreach ($docs as $doc)
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="gateway shadow-sm">
                        <div class="banner">
                            <img src="{{ get_image($doc) }}" alt="doc">
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>
