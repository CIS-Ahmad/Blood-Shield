<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blood Shield | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            min-height: 100vh;
        }

        .login-page {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-y: auto;
            background: linear-gradient(to bottom, #f74d4d, #ffffff);
        }

        .login-card {
            width: 90%;
            max-width: 400px;
            padding: 28px 35px;
            background: #f9dfdf;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(120, 0, 0, 0.12);
            border-top: 4px solid #dc3545;
        }

        .login-card h2 {
            color: #b42332;
            font-size: 26px;
            font-weight: 700;
        }

        .login-card .form-control {
            padding: 9px 12px;
            border-radius: 8px;
        }

        .login-card .btn {
            padding: 9px;
            border-radius: 8px;
            font-weight: 600;
        }

        .login-card .btn:hover {
            background: #921b28;
            transform: translateY(-2px);
        }

        .login-card .input-group {
            height: 48px;
            border: 1px solid #e2e5e9;
            border-radius: 10px;
            background: #f8f9fb;
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .login-card .input-group-text {
            background: transparent;
            border: none;
            color: #a0a6b0;
            padding: 0 15px;
            font-size: 17px;
        }

        .login-card .form-control {
            background: transparent;
            border: none;
            border-radius: 0;
            height: 100%;
            padding: 0 12px 0 0;
            font-size: 14px;
            box-shadow: none;
        }

        .login-card .form-control::placeholder {
            color: #a0a6b0;
            font-size: 13px;
        }

        .login-card .input-group:focus-within {
            background: #ffffff;
            border-color: #c83242;
            box-shadow: 0 0 0 3px rgba(200, 50, 66, 0.08);
        }

        .login-card .input-group:focus-within .input-group-text {
            color: #c83242;
        }

        .login-footer {
            margin-top: 22px;
            text-align: center;
        }

        .footer-line {
            height: 1px;
            background: #eeeeee;
            margin-bottom: 15px;
        }

        .footer-content {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            color: #b42332;
            font-weight: 700;
            font-size: 14px;
        }

        .footer-content i {
            font-size: 16px;
        }

        .login-footer small {
            display: block;
            margin-top: 5px;
            color: #a22222;
            font-size: 11px;
        }

        .login-error {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 15px;
            padding: 10px 12px;
            border-radius: 8px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
            font-size: 13px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="login-page">

        <div class="login-card">

            <div class="text-center mb-4">
                <h2>Blood Shield</h2>
                <p class="text-muted">Welcome back! Please sign in.</p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>

                <div class="input-group mb-4">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <button type="submit" class="btn btn-danger w-100">
                    Sign In <i class="bi bi-arrow-right ms-1"></i>
                </button>
                @if ($errors->has('login'))
                    <div class="login-error">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ $errors->first('login') }}
                    </div>
                @endif
            </form>

            <div class="login-footer">
                <div class="footer-line"></div>
                <div class="footer-content">
                    <i class="bi bi-heart-pulse-fill"></i>
                    <span>Blood Shield</span>
                </div>
                <small>&copy; 2024 Blood Shield. All rights reserved.</small>
            </div>
        </div>

    </div>

    @if (session('show_main_admin_verification'))
        <x-verify-code title="Main Admin Login Verification"
            message="A verification code has been sent to your registered email. Enter it to continue."
            email="{{ session('verification_email') }}" buttonText="Verify & Login" modalId="mainAdminVerificationModal"
            action="{{ route('login.verifyMainAdmin') }}"
            cancelAction="{{ route('login.cancelMainAdminVerification') }}" />
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @if (session('show_main_admin_verification'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modal = new bootstrap.Modal(
                    document.getElementById('mainAdminVerificationModal')
                );

                modal.show();
            });
        </script>
    @endif
</body>

</html>

