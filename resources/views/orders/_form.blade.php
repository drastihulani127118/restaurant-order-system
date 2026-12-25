@php
    $rows = old('items', $order->exists
        ? $order->items->map->only(['item_name', 'quantity', 'price'])->all()
        : [['item_name' => '', 'quantity' => 1, 'price' => '']]);
    $rows = array_values((array) $rows);
@endphp

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label class="form-label">Customer name / Table no *</label>
        <input type="text" name="customer_ref" class="form-control" maxlength="100" required value="{{ old('customer_ref', $order->customer_ref) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Order date &amp; time *</label>
        <input type="datetime-local" name="ordered_at" class="form-control" required value="{{ old('ordered_at', $order->ordered_at?->format('Y-m-d\TH:i')) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Status *</label>
        <select name="status" class="form-select">
            @foreach (\App\Models\Order::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
</div>

<h2 class="h6">Ordered items *</h2>
<datalist id="menu">
    @foreach (config('menu') as $name => $price)
        <option value="{{ $name }}">₹{{ $price }}</option>
    @endforeach
</datalist>

<div id="items">
    @foreach ($rows as $i => $row)
        <div class="row g-2 mb-2 item-row">
            <div class="col-md-5"><input type="text" name="items[{{ $i }}][item_name]" class="form-control item-name" placeholder="Item name" list="menu" maxlength="100" required value="{{ $row['item_name'] ?? '' }}"></div>
            <div class="col-md-2"><input type="number" name="items[{{ $i }}][quantity]" class="form-control qty" placeholder="Qty" min="1" max="100" required value="{{ $row['quantity'] ?? '' }}"></div>
            <div class="col-md-3"><input type="number" name="items[{{ $i }}][price]" class="form-control price" placeholder="Price (₹)" min="1" max="10000" step="0.01" required value="{{ $row['price'] ?? '' }}"></div>
            <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100 remove">Remove</button></div>
        </div>
    @endforeach
</div>

<button type="button" id="add" class="btn btn-outline-dark btn-sm">+ Add item</button>
<p class="h5 text-end">Total: ₹<span id="total">0.00</span></p>

@push('scripts')
<script>
    const items = document.getElementById('items');
    let index = items.children.length;

    function updateTotal() {
        let total = 0;
        items.querySelectorAll('.item-row').forEach(row => {
            total += (row.querySelector('.qty').value || 0) * (row.querySelector('.price').value || 0);
        });
        document.getElementById('total').textContent = total.toFixed(2);
    }

    document.getElementById('add').addEventListener('click', () => {
        const row = items.firstElementChild.cloneNode(true);
        row.querySelectorAll('input').forEach(input => {
            input.name = input.name.replace(/items\[\d+\]/, 'items[' + index + ']');
            input.value = input.classList.contains('qty') ? 1 : '';
        });
        items.appendChild(row);
        index++;
        updateTotal();
    });

    items.addEventListener('click', e => {
        if (e.target.classList.contains('remove') && items.children.length > 1) {
            e.target.closest('.item-row').remove();
            updateTotal();
        }
    });

    // Fill the price when a menu item is picked
    const menu = @json(config('menu'));
    items.addEventListener('input', e => {
        if (e.target.classList.contains('item-name') && Object.hasOwn(menu, e.target.value)) {
            e.target.closest('.item-row').querySelector('.price').value = menu[e.target.value];
        }
        updateTotal();
    });
    updateTotal();
</script>
@endpush
