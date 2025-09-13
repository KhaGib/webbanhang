<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cart\AddToCartRequest;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Product;
class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     * hiển thị giao diện
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cart = CartService::getCartWithProduct();
        return view('cart.index', compact('cart'));
    }

    /**
     * Show the form for creating a new resource.
     * view để thêm
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     * xử lý thêm mới
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AddToCartRequest $request)
    {
        CartService::addProduct($request->id, $request->quantity, $request->size, $request->color);
        $product = Product::find($request->id);
        return redirect('/detail/' . $product->slug)->with('success', 'Sản Phẩm đã được thêm vào giỏ hàng thành công');
    }

    /**
     * Display the specified resource.
     * hiển thị chi tiết
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * form sửa
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * xử lý sửa
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $quantity = max(1, (int) $request->input('quantity'));
        $size = $request->input('size');
        $color = $request->input('color');

        CartService::updateQuantity($id, $quantity, $size, $color);
        return redirect()->back()->with('success', 'Cập nhật số lượng thành công');
    }
    /**
     * Remove the specified resource from storage.
     * xử lý xóa
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        \Log::info("Xóa sản phẩm có id: $id");
        if (CartService::removeProduct($id)) {
            return redirect()->back()->with('success', 'Xóa sản phẩm thành công');
        }
        return redirect()->back()->with('error', 'Thất bại');

    }
    public function changeQuantity(Request $request)
    {
        \Log::info('Token nhận: ' . $request->input('_token'));
        \Log::info('Session token: ' . csrf_token());
        $productId = $request->input('product_id');
        $type = $request->input('type');
        CartService::changeQuantity($productId, $type);

        return redirect()->back();
    }


}
