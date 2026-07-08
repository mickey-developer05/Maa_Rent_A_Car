<style>
    .no-data {
        width: 400px;
        height: 400px;
        overflow: hidden;
    }

    .no-data img {
        width: 100%;
        object-fit: cover;
        height: 100%;
        object-fit: center;
    }

    .card {
        height: 700px;
    }
</style>

<div class="card">
    <div class="card-body d-flex flex-column align-items-center justify-content-center">
        <div class="no-data">
            <img src="{{ asset('backend/assets/images/no-data.jpg') }}" alt="no-data-img">
        </div>

        <p class="text-muted fs-4">{{ translate('Ops! No data found.') }}</p>
    </div>
</div>
