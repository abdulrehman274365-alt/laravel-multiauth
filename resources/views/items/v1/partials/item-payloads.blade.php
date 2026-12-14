@php
    $itemEditPayloads = [];
    foreach ($payloadItems as $payloadItem) {
        $itemEditPayloads['item-' . $payloadItem->id] = $payloadItem->editPayload();
    }
@endphp
<script>
    window.itemEditPayloads = Object.assign(window.itemEditPayloads || {}, @json($itemEditPayloads));
</script>
