@extends('userLayout')

@section('content')
    <div id="top">
        <div class="container-fluid">
            <div class="row mx-5">
                {{-- <div class="row mt-5"> --}}
                    @if($cart_data->count() > 0)
                        <div class="row mt-5">
                            @php $grandTotal = 0; @endphp
                            @foreach ($cart_data as $data)
                                @php
                                    $total = $data->quantity * $data->food->price;
                                    $grandTotal += $total;
                                @endphp
                                <div class="col-md-6 col-lg-3 mb-4 mx-2">
                                    <div class="card h-100 shadow-sm border-danger">
                                        <img src="{{ asset('foodimage/' . $data->food->image) }}" class="card-img-top"
                                            alt="Food Image" style="height: 300px; object-fit: cover;">
                                        <div class="card-body">
                                            <h5 class="card-title text-danger">{{ $data->food->title }}</h5>
                                            <p class="card-text"><strong>Price:</strong> ${{ $data->food->price }} ×
                                                ({{ $data->quantity }})</p>
                                            {{-- <p class="card-text"><strong>Quantity:</strong> </p> --}}
                                            <p class="card-text"><strong>Total:</strong> ${{ number_format($total, 2) }}</p>
                                        </div>
                                        <div class="card-footer text-center bg-white">
                                            <form action="{{ route('cart.delete', $data->id) }}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-outline-danger btn-sm w-75"><i class="bi bi-trash"></i>
                                                    Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Grand Total --}}
                        <div class="text-center mt-4">
                            <h4 class="text-black-50 fw-bold">Grand Total: ${{ number_format($grandTotal, 2) }}</h4>
                        </div>

                        {{-- Order Button --}}
                        <div class="text-center my-4">
                            <button type="button" class="btn btn-custom-primary px-5" data-bs-toggle="modal"
                                data-bs-target="#staticBackdrop">
                                <i class="bi bi-bag-check"></i> Confirm Order
                            </button>
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            Your cart is empty 😔
                        </div>
                    @endif

                    <!-- Modal -->
                    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
                        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <form action="{{ route('checkout') }}" method="post" class="modal-content">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel">Confirm Your Order</h5>
                                    <button type="button" class="btn-close " data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    {{-- <input name="name" class="form-control my-2" type="text" placeholder="Your Name*"
                                        required> --}}
                                    <input name="address" class="form-control my-2" type="text" placeholder="Your Address*"
                                        required>
                                    <input name="phone" class="form-control my-2" type="text" placeholder="Phone Number*"
                                        required>
                                    <label><input type="radio" name="payment_method" value="cod" checked>Cash on Delivery</label>
                                    <label><input type="radio" name="payment_method" value="card"> Stripe Card Payment</label>

                                </div>
                                <div class="modal-footer justify-content-center">
                                    <button type="button" class="btn btn-outline-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-outline-danger">Confirm</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
@endsection