<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\RegisterRequest;
use App\Services\RegisterService;
use Auth;
use Illuminate\Http\Request;
use App\Services\LoginService;
class UserController extends Controller
{
    public function login()
    {
        return view('user.login');
    }
    // public function subLogin(LoginRequest $request, LoginService $loginService){
    //     $credential = $request->only('email', 'password');
    //     if($loginService->handleLogin($credential['email'], $credential['password'])){
    //         return redirect('/')->with('success', 'Đăng nhập thành công');
    //     }
    //     return back()->withErrors(['email' => 'Email không  tồn tại!!']);
    // }
    public function subLogin(LoginRequest $request, LoginService $loginService)
    {
        $credential = $request->only('email', 'password');
        if ($loginService->handleLogin($credential['email'], $credential['password'])) {
            return redirect('/')->with('success', 'Đăng nhập thành công');
        }
        return redirect()->back()->withErrors(['Email' => 'Email không tồn tại']);
    }
    public function register()
    {
        return view('user.register');
    }
    public function subRegister(RegisterService $registerService, RegisterRequest $request)
    {
        $name = $request->name;
        $email = $request->email;
        $password = $request->password;

        $result = $registerService->subRegister($name, $email, $password);

        if (isset($result['error']) && $result['error']) {
            return back()->withErrors(['register' => $result['message']])->withInput();
        }

        // auth()->login($result['user']);
        return redirect('/login')->with('success', $result['message']);
    }
    public function logout(Request $request)
    {
        //xóa user khỏi session
        Auth::logout();
        //hủy toàn bộ session hiện tại
        $request->session()->invalidate();
        //ngăn resse cũ token cũ
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Đăng Xuất Thành Công');
       
    }
}
