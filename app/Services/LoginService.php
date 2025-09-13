<?php

namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginService{
    // public function handleLogin($email, $password){
    //     $user = User::where('email', $email)->first();
    //     if($user && hash::check($password, $user->password)){
    //         Auth::login($user);
    //         return true;
    //     }
    //     return false;
    // }
    public function handleLogin($email, $password){
        $user = User::where('email', $email)->first(); //$user chứa Object của User
        if($user && Hash::check($password, $user->password)){
            Auth::login($user);
            return true;
        }
        return false;
    }
}





?>