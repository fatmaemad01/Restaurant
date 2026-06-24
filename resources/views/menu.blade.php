@extends('userLayout')

@section('content')
    <div id="top">
        <div class="container-fluid">
            <div class="row mx-5">
                <div class="row mt-5">
                    <!-- Sidebar: الفلترة حسب التصنيف -->
                    <div class="col-md-2">
                        <div class="list-group mb-4">
                            <a href="{{ route('food.menu') }}"
                                class="list-group-item {{ request('category') == null ? 'active' : '' }}">
                                All Categories
                            </a>
                            @foreach($categories as $category)
                                <a href="{{ route('food.menu', ['category' => $category->id]) }}"
                                    class="list-group-item {{ request('category') == $category->id ? 'active' : '' }}">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <!-- Cards Grid -->
                    <div class="col-md-10">
                        <div class="row">
                            @forelse($foods as $food)
                                <div class="col-md-4 mb-4 d-flex">
                                    <div class="card flex-fill h-100">
                                        <img src="{{ asset('foodimage/' . $food->image) }}" class="card-img-top"
                                            style="height: 260px; object-fit: cover;" alt="{{ $food->name }}">
                                        <div class="card-body d-flex flex-column justify-content-between">
                                            <div class="d-flex justify-content-between mb-2">
                                                <h5 class="card-title">{{ $food->title }}</h5>
                                                <h6 class="text-muted">{{ $food->price }}$</h6>
                                            </div>

                                            <p class="card-text flex-grow-1">{{ Str::limit($food->description, 80) }}</p>

                                            <button class="btn btn-outline-danger mt-3 open-quantity-modal w-100"
                                                data-id="{{ $food->id }}" data-title="{{ $food->title }}">
                                                <i class="fa-solid fa-cart-plus me-2"></i> Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <h4 class="fw-bold text-muted text-center">Sorry .. There is no food in this category.</h4>
                            @endforelse
                        </div>
                        <!-- Pagination -->
                        <div class="d-flex justify-content-end mt-4">
                            {{ $foods->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<!-- Modal -->
<div class="modal fade" id="quantityModal" tabindex="-1" aria-labelledby="quantityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="add-to-cart-form" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="quantityModalLabel">Choose Quantity</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>How many units of <strong><span id="food-title"></span></strong> would you like
                        to add to your cart?</p>
                    <input type="hidden" name="food_id" id="modal-food-id">
                    <div class="form-group mt-3">
                        <input type="number" name="quantity" id="modal-quantity" class="form-control" min="1" value="1"
                            required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"
                        style="background-color: #fb5849; border-color: #fb5849;">
                        Confirm & Add to Cart
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>


@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const modal = new bootstrap.Modal(document.getElementById('quantityModal'));
            const form = document.getElementById('add-to-cart-form');
            const foodTitle = document.getElementById('food-title');
            const foodIdInput = document.getElementById('modal-food-id');

            document.querySelectorAll('.open-quantity-modal').forEach(button => {
                button.addEventListener('click', () => {
                    const foodId = button.dataset.id;
                    const foodTitleText = button.dataset.title;

                    foodTitle.textContent = foodTitleText;
                    foodIdInput.value = foodId;
                    form.action = `/cart/add/${foodId}`; // adjust this route if needed

                    modal.show();
                });
            });
        });
    </script>
@endpush