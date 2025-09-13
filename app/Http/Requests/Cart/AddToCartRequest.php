<?php

namespace App\Http\Requests\Cart;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            "id" => "required|exists:products,id",
            "quantity" => "required|integer|min:1"
        ];
    }
    public function messages(){
        return [
            "id.required" => "Thiếu id sản phẩm",
            "id.exists" => "Sản phẩm không tồn tại",
            "quantity.required" => "Vui lòng nhập số lượng",
            "quantity.integer" => "Số lượng sản phẩm phải là số",
            "quantity.min" => "Số lượng ít nhất phải là 1." 
        ];
    }
}
