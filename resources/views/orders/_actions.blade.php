@foreach ($order->nextStatuses() as $next)
    <form action="{{ route('orders.status', $order) }}" method="POST" class="d-inline"
          @if ($next === 'cancelled') onsubmit="return confirm('Cancel this order?')" @endif>
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="{{ $next }}">
        <button class="btn btn-sm {{ $next === 'cancelled' ? 'btn-outline-danger' : 'btn-dark' }}">
            {{ ['preparing' => 'Start preparing', 'served' => 'Mark served', 'cancelled' => 'Cancel'][$next] }}
        </button>
    </form>
@endforeach
