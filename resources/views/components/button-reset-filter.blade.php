@props(['route'])
<div>
    <!-- An unexamined life is not worth living. - Socrates -->
    <button type="button" class="btn btn-round btn-icon border" id="btn-reset"
        onclick="window.location.href='{{ route($route) }}'">
        <i class="fa fa-redo" style="font-size: 15px"></i>
    </button>
</div>
