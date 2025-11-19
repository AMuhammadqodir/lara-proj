@extends('layouts.app')

@section('title', 'Savatcha')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Savatchangiz</h1>

    @if($cartItems->isEmpty())
        <p>Sizning savatchangiz bo‘sh.</p>
    @else
        <div class="row row-cols-1 row-cols-md-3 g-3">
            @foreach($cartItems as $item)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        @if($item->product->image)
                            <img src="{{ asset('img/' . $item->product->image) }}" class="card-img-top" alt="{{ $item->product->name }}">
                        @else
                            <span class="text-muted">Yo‘q</span>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->product->name }}</h5>
                            <p class="card-text">{{ Str::limit($item->product->description, 100) }}</p>
                            <p class="fw-bold">Narxi: ${{ number_format($item->product->price, 2) }}</p>
                            <p class="card-text">Miqdori: <b style="color: blue;">{{ $item->quantity }}</b></p>
                            <p class="fw-bold">Jami: ${{ number_format($item->product->price * $item->quantity, 2) }}</p>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <form action="{{ route('user.cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash me-1"></i> O‘chirish
                                </button>
                            </form>
                        </div>
                        <button type="button" class="btn btn-success btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#checkoutModal_{{ $item->id }}">
                        🛒 Buyurtma berish
                    </button>
                        <div class="modal fade" id="checkoutModal_{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <!-- Header -->
                                    <div class="modal-header">
                                        <h5 class="modal-title">Buyurtma berish</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <!-- Body -->
                                    <div class="modal-body">
                                        <form action="{{ route('user.cart.checkout.single', $item->id) }}" method="POST">
                                            @csrf

                                            <label class="form-label">Dostavka turi:</label>
                                            <select name="delivery_method" class="form-control mb-2" required
                                                id="delivery_{{ $item->id }}">
                                                <option value="kuryer">Kuryer</option>
                                                <option value="pickup">Olib ketish (самовывоз)</option>
                                            </select>

                                            <label class="form-label">Manzil (faqat kuryerda):</label>
                                            <input type="text" name="delivery_address" class="form-control mb-2"
                                                placeholder="Masalan: Dushanbe, Sino 5" required
                                                id="delivery_address_{{ $item->id }}">

                                            <label class="form-label">To‘lov turi:</label>
                                            <select name="payment_method" class="form-control mb-2" required
                                                id="payment_{{ $item->id }}">
                                                <option value="naqd">Naqd</option>
                                                <option value="karta">Karta</option>
                                                <option value="online">Online to‘lov</option>
                                            </select>

                                            <div id="card_block_{{ $item->id }}" style="display:none;">
                                                <label class="form-label">Karta raqami:</label>
                                                <input type="text" name="card_number" class="form-control mb-2"
                                                    placeholder="8600 **** **** ****">
                                            </div>

                                            <button type="submit" class="btn btn-success w-100 mt-3">
                                                Tasdiqlash
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
<script>
        document.addEventListener("DOMContentLoaded", () => {

        // Karta tanlansa input chiqishi
        document.querySelectorAll('[id^="payment_"]').forEach(select => {
            select.addEventListener("change", function () {
                let id = this.id.replace("payment_", "");
                let cardBlock = document.getElementById("card_block_" + id);

                if (this.value === "karta") {
                    cardBlock.style.display = "block";
                } else {
                    cardBlock.style.display = "none";
                }
            });
        });

        // Pickup tanlansa manzil avtomatik o‘zgartirish
        document.querySelectorAll('[id^="delivery_"]').forEach(select => {
            select.addEventListener("change", function () {
                let id = this.id.replace("delivery_", "");
                let addressInput = document.getElementById("delivery_address_" + id);

                if (this.value === "pickup") {
                    addressInput.value = "Pickup point";
                } else {
                    addressInput.value = "";
                }
            });
        });

    });

</script>
@endsection
