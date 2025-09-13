@extends('template.user')
@section('body')

    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="#">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">Shop</a>
                    <span class="breadcrumb-item active">Shopping Cart</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Cart Start -->
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-lg-8 table-responsive mb-5">
                @if (!empty($cart['items']) && count($cart['items']) === 0)
                    <p>Giỏ hàng trống</p>
                @else

                    <table class="table table-light table-borderless table-hover text-center mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th>Products</th>
                                <th>Price</th>
                                <th>Size</th>
                                <th>Color</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @foreach ($cart['items'] as $item)
                                <tr>
                                    <td class="align-middle"><img src="img/{{ $item['product']->image }}" alt=""
                                            style="width: 50px;">{{ $item['product']->name }}</td>
                                    <td class="align-middle">{{number_format($item['product']->price) }}</td>
                                    <td>{{ $item['size'] }}</td>
                                    <td>{{ $item['color'] }}</td>
                                    <td class="align-middle">
                                        <div class="input-group quantity mx-auto" style="width: 100px;">
                                            <form
                                                action="{{ route('cart.update', [$item['product']->id]) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="size" value="{{ $item['size'] }}">
                                                <input type="hidden" name="color" value="{{ $item['color'] }}">
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                                    onchange="this.form.submit()" style="width:35px; border-radius: 10px; margin: 10px; text-align: center;">
                                            </form>
                                        </div>

                                    </td>
                                    <td class="align-middle">{{ number_format($item['subtotal']) }}đ</td>

                                    <td class="align-middle">
                                        <form action="{{ route('cart.destroy', $item['product']->id) }}" method="POST"
                                            onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
            <div class="col-lg-4">
                <form class="mb-30" action="">
                    <div class="input-group">
                        <input type="text" class="form-control border-0 p-4" placeholder="Coupon Code">
                        <div class="input-group-append">
                            <button class="btn btn-primary">Apply Coupon</button>
                        </div>
                    </div>
                </form>
                <form action="/checkout" method="post">
                    @php
                        $shipping = 10000;
                        $grandTotal = $cart['total'] + $shipping;
                    @endphp

                    <h5 class="section-title position-relative text-uppercase mb-3">
                        <span class="bg-secondary pr-3">Cart Summary</span>
                    </h5>
                    <div class="bg-light p-30 mb-5">
                        <div class="border-bottom pb-2">
                            <div class="d-flex justify-content-between mb-3">
                                <h6>Subtotal</h6>
                                <h6>{{ number_format($cart['total']) }}đ</h6>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h6 class="font-weight-medium">Shipping</h6>
                                <h6 class="font-weight-medium">{{ number_format($shipping) }}đ</h6>
                            </div>
                        </div>
                        <div class="pt-2">
                            <div class="d-flex justify-content-between mt-2">
                                <h5>Total</h5>
                                <h5>{{ number_format($grandTotal) }}đ</h5>
                            </div>
                            <a href="/checkout" class="btn btn-block btn-primary font-weight-bold my-3 py-3">
                                Proceed To Checkout
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Cart End -->
@endsection