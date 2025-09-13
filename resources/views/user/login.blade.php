@extends('template.user')
@section('body')
    <style>
        body {
            background: #f8f9fa;
            height: 100vh;
        }

        .login-box {
            width: 100%;
            max-width: 500px;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="#">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">Shop</a>
                    <span class="breadcrumb-item active">Login</span>
                </nav>
            </div>
        </div>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif
    @if (session('success'))
        <script>alert('{{ session('success') }}');</script>
    @endif
    <div class="d-flex align-items-center justify-content-center" style="height: 100vh;">
        <div class="login-box">
            <h3 class="text-center mb-4">Đăng Nhập</h3>
            <form action="/login" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email hoặc Tên đăng nhập</label>
                    <input type="text" class="form-control" id="email" name="email" placeholder="Nhập email hoặc username"
                        required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu"
                        required>
                </div>
                <div class="d-grid brn">
                    <button type="submit" class="btn btn-primary">Đăng Nhập</button>
                </div>
                <div class="mt-3 text-center">
                    <a href="#">Quên mật khẩu?</a> | <a href="/register">Tạo tài khoản</a>
                </div>
            </form>
        </div>
    </div>
@endsection