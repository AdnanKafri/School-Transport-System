<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - مدرسة الأدهم الافنراضية</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Tajawal', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #CDB4DB, #FFC8DD);
            direction: rtl;
        }
        .container {
            display: flex;
            width: 90%;
            max-width: 900px;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.15);
        }
        .left {
            flex: 1;
            background: url('/assets/img/login.jpg') no-repeat center center;
            background-size: cover;
        }
        .right {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 40px;
            background-color: #F8F9FA;
        }
        .login-container {
            text-align: center;
            width: 100%;
            max-width: 360px;
        }
        .login-container h2 {
            color: #A2D2FF;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .login-container p {
            margin-bottom: 25px;
            color: #6c757d;
        }
        .login-container .input-field 
         {
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
        }
        .remember-me {
            display: flex;
            align-items: center;
            margin: 10px 0;
            font-size: 14px;
            color: #555;
        }
       
        .login-container button {
            width: 100%;
            padding: 14px;
            background-color: #FFAFCC;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .login-container button:hover {
            background-color: #CDB4DB;
        }
        .form-footer {
            margin-top: 20px;
        }
        .form-footer a {
            color: #A2D2FF;
            text-decoration: none;
            font-size: 15px;
        }
        .form-footer a:hover {
            text-decoration: underline;
        }
        
        .invalid-feedback {
            color: red;
            font-size: 13px;
            text-align: right;
            display: block;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left"></div>
        <div class="right">
            <div class="login-container">
                <h2>مرحبًا بك 👋</h2>
                <p>أدخل معلومات حسابك للدخول</p>
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <input id="email" type="email" class="input-field form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="البريد الإلكتروني">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror

                    <input id="password" type="password" class="input-field form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="كلمة المرور" required>
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    <div class="remember-me">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label>تذكرني</label>
                    </div>

                    <button type="submit">تسجيل الدخول</button>
                </form>
                <!-- <div class="form-footer">     
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
                    @endif
                </div> -->
            </div>
        </div>
    </div>
</body>
</html>