<form action="{{ route('customer.vehicles.reviews.update', $review->id) }}" method="post">@csrf
    <div class="d-flex justify-content-between align-items-center">
        <h4 class="fs-6">{{ translate('Your Review') }}</h4>
        <select name="rating">
            <option value="">{{ translate('Select your rating') }}</option>

            @for ($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" @selected($review->rating == $i)>{{ $i }} {{ translate('star') }}</option>
            @endfor
        </select>
    </div>
    <input type="hidden" name="vehicle_id" value="{{ $review->vehicle_id }}">
    <textarea type="text" name="comment" class="form-control my-3" rows="5" required>{{ $review->comment }}</textarea>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    </div>
</form>
