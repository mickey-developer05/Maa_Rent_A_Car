@extends(ADMIN)
@push('title', translate('Edit Reservations'))

@push('css')
    <style>
        .res-tabs {
            border-bottom: 2px solid #e9ecef;
            gap: 4px;
        }

        .res-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            border-radius: 0;
            padding: 10px 20px;
            font-weight: 500;
            color: #6c757d;
            margin-bottom: -2px;
            transition: color .2s, border-color .2s;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .res-tabs .nav-link:hover {
            color: #3f51b5;
            background: transparent;
        }

        .res-tabs .nav-link.active {
            color: #3f51b5;
            border-bottom-color: #3f51b5;
            background: transparent;
        }

        .res-tabs .nav-link .tab-badge {
            font-size: 11px;
            padding: 1px 7px;
            border-radius: 20px;
            background: #e9ecef;
            color: #6c757d;
            font-weight: 600;
        }

        .res-tabs .nav-link.active .tab-badge {
            background: #e8eaf6;
            color: #3f51b5;
        }

        .tab-pane {
            animation: fadeInUp .25s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-header p-0 m-0 min-h-0">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="d-flex justify-content-between align-items-center mb-3">
                    <span>{{ translate('Edit Reservations') }}</span>
                    <div>
                        <a href="{{ route('admin.reservations') }}" class="btn btn-primary">{{ translate('Go Back') }}</a>
                        <button type="submit" form="reservation-form" class="btn btn-success">{{ translate('Update Reservation') }}</button>
                    </div>
                </h5>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.reservations.update', $booking->id) }}" method="post" id="reservation-form">
        @csrf

        {{-- Tab Navigation --}}
        <ul class="nav res-tabs mb-4" id="reservationTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-booking-tab" data-bs-toggle="tab" data-bs-target="#tab-booking" type="button" role="tab">
                    <i class="ti ti-calendar-event"></i>
                    {{ translate('Booking & Journey') }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-commission-tab" data-bs-toggle="tab" data-bs-target="#tab-commission" type="button" role="tab">
                    <i class="ti ti-building-store"></i>

                    {{ translate('Vendor & Commission') }}
                    @if ($booking->has_agent_commission || $booking->has_vendor_shared)
                        <span class="tab-badge">✓</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-expenses-tab" data-bs-toggle="tab" data-bs-target="#tab-expenses" type="button" role="tab">
                    <i class="ti ti-receipt"></i>
                    {{ translate('Expenses') }}
                    @if ($booking->expenses?->count())
                        <span class="tab-badge">{{ $booking->expenses->count() }}</span>
                    @endif
                </button>
            </li>
        </ul>

        {{-- Tab Content --}}
        <div class="tab-content" id="reservationTabsContent">

            {{-- ── TAB 1: Booking & Journey ── --}}
            <div class="tab-pane fade show active" id="tab-booking" role="tabpanel">
                <div class="row g-4">

                    {{-- Booking Information --}}
                    <div class="col-lg-8">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                <h6 class="mb-0">{{ translate('Booking Information') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="booking_date" class="form-label">{{ translate('Booking Date & Time') }}</label>
                                            <input type="datetime-local" id="booking_date" value="{{ $booking->booking_date ? date('Y-m-d\TH:i', strtotime($booking->booking_date)) : '' }}" class="form-control" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="status" class="form-label">{{ translate('Booking Status') }}</label>
                                            <select id="status" name="status" class="form-control chosen-select">
                                                @foreach (['pending', 'confirmed', 'ongoing', 'completed', 'cancelled'] as $status)
                                                    <option value="{{ $status }}" {{ $booking->status == $status ? 'selected' : '' }}>
                                                        {{ translate(ucfirst($status)) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="vehicle_id" class="form-label required">{{ translate('Assigned Vehicle') }}</label>
                                            <select id="vehicle_id" name="vehicle_id" class="form-control chosen-select" required>
                                                <option value="">{{ translate('Select vehicle') }}</option>
                                                @foreach ($vehicles as $vehicle)
                                                    <option value="{{ $vehicle->id }}" {{ $booking->vehicle_id == $vehicle->id ? 'selected' : '' }}>
                                                        {{ $vehicle->model?->brand?->title }} {{ $vehicle->model?->title }} {{ $vehicle->year }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="driver_id" class="form-label required">{{ translate('Assigned Driver') }}</label>
                                            <select id="driver_id" name="driver_id" class="form-control chosen-select" required>
                                                <option value="">{{ translate('Select driver') }}</option>
                                                @foreach ($drivers as $driver)
                                                    <option value="{{ $driver->id }}" {{ $booking->driver_id == $driver->id ? 'selected' : '' }}>
                                                        {{ $driver->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group mb-0">
                                            <label class="form-label" for="trip_notes">{{ translate('Notes') }}</label>
                                            <textarea name="trip_notes" id="trip_notes" class="form-control">{{ $booking->trip_notes }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Customer Information --}}
                        <div class="card shadow-sm mt-4">
                            <div class="card-header">
                                <h6 class="mb-0">{{ translate('Customer Information') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="customer_name" class="form-label required">{{ translate('Customer Name') }}</label>
                                            <input type="text" name="customer_name" id="customer_name" value="{{ $booking->customer_name }}" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="customer_phone" class="form-label required">{{ translate('Customer Phone') }}</label>
                                            <input type="text" name="customer_phone" id="customer_phone" value="{{ $booking->customer_phone }}" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="customer_email" class="form-label">{{ translate('Customer Email') }}</label>
                                            <input type="email" name="customer_email" id="customer_email" value="{{ $booking->customer_email }}" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="customer_address" class="form-label">{{ translate('Customer Address') }}</label>
                                            <input type="text" name="customer_address" id="customer_address" value="{{ $booking->customer_address }}" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Payment Information --}}
                        <div class="card shadow-sm mt-4">
                            <div class="card-header">
                                <h6 class="mb-0">{{ translate('Payment Information') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="form-group mb-0">
                                            <label for="trip_rent" class="form-label required">{{ translate('Trip Rent') }}</label>
                                            <input type="number" id="trip_rent" name="trip_rent" value="{{ $booking->trip_rent }}" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-0">
                                            <label for="payment_status" class="form-label">{{ translate('Payment Status') }}</label>
                                            <select name="payment_status" id="payment_status" class="form-control chosen-select">
                                                <option value="unpaid" @selected($booking->payment_status == 'unpaid')>{{ translate('Unpaid') }}</option>
                                                <option value="partial" @selected($booking->payment_status == 'partial')>{{ translate('Partial') }}</option>
                                                <option value="paid" @selected($booking->payment_status == 'paid')>{{ translate('Paid') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-0">
                                            <label for="payment_method" class="form-label">{{ translate('Payment Method') }}</label>
                                            <select name="payment_method" id="payment_method" class="form-control chosen-select">
                                                <option value="">{{ translate('Choose a payment method') }}</option>
                                                <option value="cash" @selected($booking->payment_method == 'cash')>{{ translate('Cash') }}</option>
                                                <option value="card" @selected($booking->payment_method == 'card')>{{ translate('Card') }}</option>
                                                <option value="bkash" @selected($booking->payment_method == 'bkash')>{{ translate('Bkash') }}</option>
                                                <option value="nagad" @selected($booking->payment_method == 'nagad')>{{ translate('Nagad') }}</option>
                                                <option value="rocket" @selected($booking->payment_method == 'rocket')>{{ translate('Rocket') }}</option>
                                                <option value="others" @selected($booking->payment_method == 'others')>{{ translate('Others') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Journey Details (right sidebar) --}}
                    <div class="col-lg-4">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                <h6 class="mb-0">{{ translate('Journey Details') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="form-label required" for="pickup_location">{{ translate('Pickup Location') }}</label>
                                    <select name="pickup_location" id="pickup_location" class="chosen-select">
                                        <option value="">{{ translate('Select a city') }}</option>
                                        @foreach (cities() as $city)
                                            <option value="{{ $city }}" @selected($booking->pickup_location == $city)>{{ $city }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label required" for="pickup_time">{{ translate('Pickup Time') }}</label>
                                    <input type="datetime-local" name="pickup_time" id="pickup_time" value="{{ $booking->pickup_time ? date('Y-m-d\TH:i', strtotime($booking->pickup_time)) : '' }}" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label required" for="drop_location">{{ translate('Drop Location') }}</label>
                                    <select name="drop_location" id="drop_location" class="chosen-select">
                                        <option value="">{{ translate('Select a city') }}</option>
                                        @foreach (cities() as $city)
                                            <option value="{{ $city }}" @selected($booking->drop_location == $city)>{{ $city }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="ride_time" class="form-label">{{ translate('Ride Time (Hours)') }}</label>
                                    <input type="number" id="ride_time" name="ride_time" class="form-control" value="{{ $booking->ride_time }}">
                                </div>

                                <div class="form-group mb-0">
                                    <label for="drop_time" class="form-label">{{ translate('Drop Time') }}</label>
                                    <input type="datetime-local" id="drop_time" name="drop_time" value="{{ $booking->drop_time ? date('Y-m-d\TH:i', strtotime($booking->drop_time)) : '' }}" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>{{-- end tab-booking --}}


            {{-- ── TAB 2: Agent Commission ── --}}
            <div class="tab-pane fade" id="tab-commission" role="tabpanel">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card shadow-sm">
                            <div class="card-header d-flex align-items-center gap-3">
                                <div class="form-check mb-0">
                                    <input class="form-check-input toggle-section" type="checkbox" id="apply_commission" name="has_agent_commission" value="1" data-target="#commissionFields" @checked($booking->has_agent_commission)>
                                    <label class="form-check-label fw-semibold" for="apply_commission">
                                        {{ translate('Apply Agent Commission') }}
                                    </label>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="commissionFields" class="{{ $booking->has_agent_commission ? '' : 'd-none' }}">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="form-group mb-0">
                                                <label for="agent_name" class="form-label required">{{ translate('Agent Name') }}</label>
                                                <input type="text" name="agent_name" id="agent_name" value="{{ $booking->agent_name }}" class="form-control" placeholder="Agent Name">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-0">
                                                <label for="agent_phone" class="form-label required">{{ translate('Agent Phone') }}</label>
                                                <input type="tel" name="agent_phone" id="agent_phone" value="{{ $booking->agent_phone }}" class="form-control" placeholder="Agent Phone">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-0">
                                                <label for="agent_commission" class="form-label required">{{ translate('Agent Commission') }}</label>
                                                <input type="number" name="agent_commission" id="agent_commission" value="{{ $booking->agent_commission }}" class="form-control" placeholder="Amount">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="commissionEmpty" class="{{ $booking->has_agent_commission ? 'd-none' : '' }} text-center py-4 text-muted">
                                    <i class="ti ti-user-dollar" style="font-size:2rem;opacity:.4;"></i>
                                    <p class="mb-0 mt-2 small">{{ translate('Enable the checkbox above to add agent commission details.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card shadow-sm">
                            <div class="card-header d-flex align-items-center gap-3">
                                <div class="form-check mb-0">
                                    <input class="form-check-input toggle-section" type="checkbox" id="use_vendor" name="has_vendor_shared" value="1" data-target="#borrowFields" @checked($booking->has_vendor_shared)>
                                    <label class="form-check-label fw-semibold" for="use_vendor">
                                        {{ translate('Use External Vendor') }}
                                    </label>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="borrowFields" class="{{ $booking->has_vendor_shared ? '' : 'd-none' }}">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-group mb-0">
                                                <label class="form-label required" for="vendor_name">{{ translate('Vendor Name') }}</label>
                                                <input type="text" id="vendor_name" name="vendor_name" value="{{ $booking->vendor_name }}" class="form-control" placeholder="{{ translate('Vendor Name') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-0">
                                                <label class="form-label" for="vehicle_info">{{ translate('Vehicle Info') }}</label>
                                                <input type="text" id="vehicle_info" name="vendor_vehicle_info" value="{{ $booking->vendor_vehicle_info }}" class="form-control" placeholder="{{ translate('Vehicle Info') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-0">
                                                <label class="form-label required" for="number_plate">{{ translate('Plate Number') }}</label>
                                                <input type="text" id="number_plate" name="vendor_number_plate" value="{{ $booking->vendor_number_plate }}" class="form-control" placeholder="{{ translate('Plate Number') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-0">
                                                <label class="form-label required" for="driver_number">{{ translate('Driver Contact') }}</label>
                                                <input type="text" id="driver_number" name="vendor_driver_number" value="{{ $booking->vendor_driver_number }}" class="form-control" placeholder="{{ translate('Driver Contact') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-0">
                                                <label class="form-label required" for="vendor_cost">{{ translate('Vendor Cost') }}</label>
                                                <input type="number" id="vendor_cost" name="vendor_cost" value="{{ $booking->vendor_cost }}" class="form-control" placeholder="{{ translate('Vendor Cost') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="vendorEmpty" class="{{ $booking->has_vendor_shared ? 'd-none' : '' }} text-center py-4 text-muted">
                                    <i class="ti ti-building-store" style="font-size:2rem;opacity:.4;"></i>
                                    <p class="mb-0 mt-2 small">{{ translate('Enable the checkbox above to add external vendor details.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>{{-- end tab-commission --}}


            {{-- ── TAB 4: Expenses ── --}}
            <div class="tab-pane fade" id="tab-expenses" role="tabpanel">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">{{ translate('Expenses') }}</h6>
                                <button type="button" class="btn btn-light-youtube btn-sm" onclick="modal('{{ route('admin.reservations.expenses.create', $booking->id) }}', 'Add Expense')">
                                    <i class="ti ti-plus"></i> {{ translate('Add Expense') }}
                                </button>
                            </div>
                            <div class="card-body p-0">
                                @forelse ($booking->expenses ?? [] as $expense)
                                    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom cursor-pointer hover-bg" onclick="modal('{{ route('admin.reservations.expenses.edit', $expense->id) }}', 'Edit Expense')" style="transition: background .15s;">
                                        <span class="d-flex align-items-center gap-2">
                                            <i class="ti ti-pencil text-muted"></i>
                                            {{ $expense->title }}
                                        </span>
                                        <span class="fw-bold">{{ currency($expense->amount) }}</span>
                                    </div>
                                @empty
                                    <div class="text-center py-5 text-muted">
                                        <i class="ti ti-receipt" style="font-size:2rem;opacity:.4;"></i>
                                        <p class="mb-0 mt-2 small">{{ translate('No expenses added yet.') }}</p>
                                    </div>
                                @endforelse

                                @if (($booking->expenses?->count() ?? 0) > 0)
                                    <div class="d-flex justify-content-between align-items-center px-4 py-3 bg-light">
                                        <span class="fw-bold text-danger">{{ translate('Total') }}</span>
                                        <span class="fw-bold text-danger">{{ currency($booking->expenses?->sum('amount')) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>{{-- end tab-expenses --}}

        </div>{{-- end tab-content --}}
    </form>
@endsection

@push('js')
    <script>
        $(document).ready(function() {

            // ── Toggle sections (commission / vendor) ──
            $('.toggle-section').on('change', function() {
                const $target = $($(this).data('target'));
                const emptyId = $(this).attr('id') === 'apply_commission' ? '#commissionEmpty' : '#vendorEmpty';

                if (this.checked) {
                    $(emptyId).addClass('d-none');
                    $target.hide().removeClass('d-none').slideDown(300);
                } else {
                    $target.slideUp(300, function() {
                        $(this).addClass('d-none');
                    });
                    $(emptyId).removeClass('d-none');
                }
            });

            // ── Fetch rent on location change ──
            $(document).on('change', '#pickup_location, #drop_location', function() {
                const pickup = $('#pickup_location').val();
                const drop = $('#drop_location').val();
                if (!pickup || !drop) return;

                $.ajax({
                    url: "{{ route('admin.reservations.fetch.rent') }}",
                    method: 'POST',
                    data: {
                        pickup_location: pickup,
                        drop_location: drop
                    },
                    success: function(res) {
                        if (res.status) {
                            $('#trip_rent').val(res.rent);
                            success(`Rent found from ${pickup} to ${drop}.`);
                        } else {
                            warning(`Rent not found from ${pickup} to ${drop}.`);
                        }
                    },
                    error: function() {
                        alert('Failed to fetch rent. Please try again.');
                    }
                });
            });

            // ── Auto-calculate drop time ──
            function updateDropTime() {
                const pickupTime = $('#pickup_time').val();
                const rideTime = parseFloat($('#ride_time').val());
                if (!pickupTime || isNaN(rideTime)) return;

                const d = new Date(pickupTime);
                d.setMinutes(d.getMinutes() + rideTime * 60);

                const pad = n => String(n).padStart(2, '0');
                $('#drop_time').val(`${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`);
            }

            $('#ride_time, #pickup_time').on('input change', updateDropTime);

            // ── Persist active tab across page reloads ──
            const tabKey = 'reservationActiveTab';
            const saved = localStorage.getItem(tabKey);
            if (saved) {
                const el = document.querySelector(`[data-bs-target="${saved}"]`);
                if (el) bootstrap.Tab.getOrCreateInstance(el).show();
            }
            document.querySelectorAll('#reservationTabs [data-bs-toggle="tab"]').forEach(btn => {
                btn.addEventListener('shown.bs.tab', e => {
                    localStorage.setItem(tabKey, e.target.getAttribute('data-bs-target'));
                });
            });

        });
    </script>
@endpush
