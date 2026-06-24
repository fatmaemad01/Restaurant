@extends('userLayout')

@section('content')
<h2>Checkout</h2>

@if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
@if(session('info')) <div class="alert alert-info">{{ session('info') }}</div> @endif

<form method="POST" action="{{ route('orders.store') }}"> {{-- استخدم نفس الراوت تبع دالة store الحالية --}}
  @csrf

  <div class="mb-3">
    <label>Phone</label>
    <input name="phone" class="form-control" required value="{{ old('phone') }}">
    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
  </div>

  <div class="mb-3">
    <label>Address</label>
    <textarea name="address" class="form-control" required>{{ old('address') }}</textarea>
    @error('address') <small class="text-danger">{{ $message }}</small> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label d-block">Payment Method</label>
    <label class="me-3"><input type="radio" name="payment_method" value="cod" checked> Cash on Delivery</label>
    <label><input type="radio" name="payment_method" value="card"> Pay Online</label>
    @error('payment_method') <small class="text-danger d-block">{{ $message }}</small> @enderror
  </div>

  <button class="btn btn-primary">Place Order</button>
</form>
@endsection
