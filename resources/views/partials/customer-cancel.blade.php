@if ($order->status === \App\Enums\OrderStatus::Pending)
    <form method="POST" action="{{ route('orders.cancel', $order->id) }}" class="mt-4"
          data-confirm="Batalkan pesanan ini? Pesanan hanya bisa dibatalkan sebelum dikonfirmasi kasir.">
        @csrf
        <label for="reason" class="form-label">Alasan pembatalan (opsional)</label>
        <textarea id="reason" name="reason" class="form-control mb-2" rows="2" maxlength="200"></textarea>
        <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan Pesanan</button>
    </form>
@endif
