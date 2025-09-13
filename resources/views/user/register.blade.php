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
                    <span class="breadcrumb-item active">Register</span>
                </nav>
            </div>
        </div>
    </div>
    <div class="d-flex align-items-center justify-content-center" style="height: 100vh;">
        <div class="login-box">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($errors->has('register'))
                <div class="alert alert-danger">
                    {{ $errors->first('register') }}
                </div>
            @endif
            <h3 class="text-center mb-4">Đăng Ký</h3>
            <form action="/subRegister" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Tên</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Nhập tên" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu"
                        required>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Nhập lại mật khẩu</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                        placeholder="Nhập lại mật khẩu" required>
                </div>

                <div class="d-grid brn">
                    <button type="submit" class="btn btn-primary">Đăng Ký</button>
                </div>
            </form>

        </div>
    </div>
@endsection