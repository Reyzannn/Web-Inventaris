@props(['route'])
<div>
    <button type="button" class="btn btn-round btn-icon border" id="btn-reset" onclick="window.location.href='{{ route($route) }}'">
        <div class="i fas fa-undo" style="font-size: 15px"></div>
    </button>
</div>
