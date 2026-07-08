@props(['url', 'title', 'btn'])
<button type="button" onclick="modal('{{ $url }}', 'Edit')"><span class="ti-pencil"></span>{{ translate($btn_name) }}</button>
