<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class RegisterService{
    // public function subRegister($name, $email, $password){
    //     //1 kt email đã tồn tại chưa
    //     if(User::where('email', $email)->exists()){
    //         return [
    //             'error' => true,
    //             'message' => 'Email đã tồn tại'
    //         ];
    //     }
    //     // 2. tạo user mới
    //     $user = User::create([
    //         'name' => $name, 'email' => $email, 'password' => Hash::make($password)
    //     ]);
    //     return [
    //         'success' => true,
    //         'message' => 'Đăng ký thành công. Vui lòng đăng nhập',
    //         'user' => $user,
    //     ];
    // }
   public function subRegister($name, $email, $password){
        //1. kt email đã tồn tại chưa
        if(User::where('email', $email)->exists()){
            return [
                'error' => true,
                'message' => 'Email đã tồn tại'
            ];
        }
        //2. tạo user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password
        ]);
        return [
            'success' => true,
            'message' => 'Đăng ký thành công. Vui lòng đăng nhập',
            'user' => $user,
        ];
   }
}




?>