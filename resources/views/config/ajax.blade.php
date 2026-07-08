<script>
    function processServerResponse(response) {
        console.log(response);

        // 1. response success msg
        if (response.success && response.success != '') {
            success(response.success);
        }

        // 2. response error msg
        if (response.error && response.error != '') {
            error(response.error);
        }

        // 3. response info msg
        if (response.info && response.info != '') {
            info(response.info);
        }

        // 4. response warning msg
        if (response.warning && response.warning != '') {
            warning(response.warning);
        }
    }
</script>
