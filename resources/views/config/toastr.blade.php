<div class="toast-container position-fixed top-0 end-0 p-3">
    <!-- Toast Template -->
    <div id="toastTemplate" class="toast fade text-12" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" style="display: none;">
        <div class="toast-header">
            <i id="toastIcon" class="me-2 mt-2px text-14 d-flex"></i>
            <strong id="toastHeader" class="me-auto"></strong>
            <small>{{ translate('Just Now') }}</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div id="toastBody" class="toast-body"></div>
    </div>
</div>

<script>
    "use strict";

    function toastrMsg(type, icon, header, message) {
        var toastElement = $('#toastTemplate').clone();
        toastElement.removeAttr('id');
        toastElement.addClass(type).show();

        // Update toast content
        toastElement.find('#toastIcon').addClass(icon);
        toastElement.find('#toastHeader').text(header);
        toastElement.find('#toastBody').html(message);

        // Append the toast to the container and display it
        $('.toast-container').prepend(toastElement);
        var toast = new bootstrap.Toast(toastElement[0]);
        toast.show();
    }

    // Convenience functions for different types of toasts
    function success(message) {
        toastrMsg('bg-success', 'fi-sr-badge-check', '{{ translate('Success !') }}', message);
    }

    function warning(message) {
        toastrMsg('bg-warning', 'fi-sr-exclamation', '{{ translate('Attention !') }}', message);
    }

    function error(message) {
        toastrMsg('bg-danger', 'fi-sr-triangle-warning', '{{ translate('An Error Occurred !') }}', message);
    }
</script>

{{-- Triggering Toasts Based on Session Messages --}}
@if ($message = Session::get('success'))
    <script>
        "use strict";
        success("{{ $message }}");
    </script>
    @php Session()->forget('success'); @endphp
@elseif($message = Session::get('error'))
    <script>
        "use strict";
        error("{{ $message }}");
    </script>
    @php Session()->forget('error'); @endphp
@elseif($errors->storeRow->any())
    @php
        $message = '<ul>';
        foreach ($errors->storeRow->all() as $error) {
            $message .= '<li>' . $error . '</li>';
        }
        $message .= '</ul>';
    @endphp
    <script>
        "use strict";
        error(`{!! $message !!}`);
    </script>
@else
    @php
        $hasUpdateError = false;
        $updateMessages = '<ul>';
        foreach ($errors->getBags() as $bagName => $bag) {
            if (str_starts_with($bagName, 'updateRow') && $bag->any()) {
                $hasUpdateError = true;
                foreach ($bag->all() as $error) {
                    $updateMessages .= '<li>' . $error . '</li>';
                }
            }
        }
        $updateMessages .= '</ul>';
    @endphp

    @if ($hasUpdateError)
        <script>
            "use strict";
            error(`{!! $updateMessages !!}`);
        </script>
    @elseif($errors->any())
        @php
            $message = '<ul>';
            foreach ($errors->all() as $error) {
                $message .= '<li>' . $error . '</li>';
            }
            $message .= '</ul>';
        @endphp
        <script>
            "use strict";
            error(`{!! $message !!}`);
        </script>
    @endif
@endif
