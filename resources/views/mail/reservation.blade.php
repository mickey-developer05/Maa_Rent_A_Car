<x-mail::message>
    🌟 **Reservation has been confirmed.**

    Dear {{ $reservation->user->name }},

    We are pleased to inform you that your reservation request has been approved 🎉 Below, you will find the details of your booking:

    **Reservation Details**
    Car Details : {{ $reservation->vehicle->model->brand->title }} {{ $reservation->vehicle->model->title }} ({{ $reservation->year }})
    Pickup      : {{ $reservation->pick_up_location }}
    Drop-off    : {{ $reservation->drop_off_location }}
    Date        : {{ date('d-M-Y h:i a', strtotime($reservation->pick_up_time)) }}

    **Contact Us**
    Phone       : {{ get_settings('system_phone') }}
    Email       : {{ get_settings('system_email') }}
    Website     : {{ config('app.url') }}

    Thanks for choosing us!
    {{ config('app.name') }}
</x-mail::message>
