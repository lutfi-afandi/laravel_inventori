<div>
    <!-- No surplus words or unnecessary actions. - Marcus Aurelius -->
    <input type="text" class="form-control" name="{{ $term }}" id="{{ $term }}"
        placeholder="{{ $placeholder }}" value="{{ request($term) }}"
        onkeydown="if(event.key ==='Enter'){window.location.href = '?{{ $term }}='+this.value}">
</div>
