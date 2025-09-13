<?php
namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariants;
use Illuminate\Support\Facades\Session;

class CartService
{
    // Lấy cart từ session, luôn đảm bảo là mảng các item (id & quantity)
    // public static function getCart()
    // {
    //     $cart = Session::get('cart');
    //     if (!is_array($cart)) {
    //         $cart = [];
    //     }
    //     return $cart;
    // }
   public static function getCart(){
        $cart = Session::get('cart'); // lấy key 'cart' từ session 
        if(!is_array($cart)){ // kt xem biến náy có phải là object kh
            $cart = []; // nếu kh phải thì tạo một mảng rỗng
        }
        return $cart; //trả về thằng nào gọi nó
   }
    // Lưu cart vào session
    // public static function saveCart($cart)
    // {
    //     Session::put('cart', $cart);
    // }
   public static function saveCart($cart){
        Session::put('cart', $cart);
   }
    // Thêm sản phẩm vào giỏ hàng
   public static function addProduct($id, $quantity, $size = null, $color = null)
{
    $cart = self::getCart();
    $found = false;

    foreach ($cart as $key => $item) {
        if ($item['id'] == $id && ($item['size'] ?? null) === $size && ($item['color'] ?? null) === $color) {
            $cart[$key]['quantity'] += $quantity;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $cart[] = [
            'id' => $id,
            'quantity' => $quantity,
            'size' => $size,
            'color' => $color
        ];
    }

    self::saveCart($cart);
}
   


    // Xoá sản phẩm khỏi giỏ hàng
    // public static function removeProduct($id)
    // {
    //     $cart = self::getCart();

    //     foreach ($cart as $key => $item) {
    //         if ($item['id'] == $id) {
    //             unset($cart[$key]);
    //             self::saveCart(array_values($cart)); // reset lại index
    //             return true;
    //         }
    //     }
    //     return false;
    // }
    public static function removeProduct($id){
        $cart = self::getCart();
        foreach($cart as $key => $item){
            if($item['id'] === $id){
                unset($cart[$key]);
                self::saveCart(array_values($cart));
                return true;
            }
        }
        return false;
    }
    // Trả về thông tin giỏ hàng kèm theo sản phẩm
    public static function getCartWithProduct()
    {
     
        // $cart = self::getCart();

        // $productIds = array_column($cart, 'id');
        // $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
        // $productVariants = ProductVariants::whereIn('product_id', $productIds)->get()->groupBy('product_id');

        // $items = [];
        // $total = 0;

        // foreach ($cart as $item) {
        //     $product = $products[$item['id']] ?? null;

        //     if ($product) {
        //         $subtotal = $product->price * $item['quantity'];
        //         $variants = $productVariants[$item['id']] ?? collect();
        //         $items[] = [
        //             'product' => $product,
        //             'variants' => $variants,
        //             'size' => $item['size'] ?? null,
        //             'color' => $item['color'] ?? null,
        //             'quantity' => $item['quantity'],
        //             'subtotal' => $subtotal
        //         ];
        //         $total += $subtotal;
        //     }
        // }

        // return [
        //     'items' => $items,
        //     'total' => $total,
        //     'shiping' => 10000,
        //     'totalshiping' => $total + 10000
        // ];
      $cart = self::getCart();
      $productIds = array_column($cart, 'id');
      $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
      $productVariants = ProductVariants::whereIn('product_id', $productIds)->get()->groupBy('product_id');
      $items = [];
      $total = 0;
      foreach($cart as $item){
        $product = $products[$item['id']] ?? null;
        if($product){
            $subtotal = $product->price * $item['quantity'];
            $variants = $productVariants[$item['id']] ?? collect();
            $items[] = [
                'product' => $product,
                'varianst' => $variants,
                'size' => $item['size'],
                'color' => $item['color'],
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal
            ];
            $total += $subtotal;
        }
      }
      return [
        'items' => $items,
        'total' => $total,
        'shiping' => 10000,
        'totalshiping' => $total + 10000
      ];

    }
    public static function updateQuantity($productId, $quantity,$size, $color )
    {
        $cart = self::getCart();

        foreach ($cart as &$item) {
            if ($item['id'] == $productId && 
            isset($item['size']) && $item['size'] == $size && 
            isset($item['color']) && $item['color'] == $color) {
                $item['quantity'] = $quantity;
                break;
            }
        }

        self::saveCart($cart);
    }
}
