@foreach (['success', 'error', 'warning', 'info'] as $type)
    @if (session($type))
        <div class="alert alert-{{ $type }} flash-message position-fixed top-0 end-0 m-3 shadow"
            role="alert"
            style="z-index: 9999; min-width: 320px; border-radius: 10px;">
            {{ session($type) }}
        </div>
    @endif
@endforeach
