<x-layouts.app>

    <style>
        /* PAGE */
        .admin-create-page {
            min-height: 85vh;
            background: linear-gradient(180deg, #FFF5F5 0%, #FCE4E4 100%);
            padding: 45px 20px;
        }

        /* HEADER */
        .admin-page-header {
            max-width: 850px;
            margin: 0 auto 30px;
        }

        .admin-back-link {
            color: #A61B2B;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
        }

        .admin-back-link:hover {
            color: #D62839;
            padding-left: 4px;
        }

        .admin-page-header h2 {
            color: #7F1525;
            font-weight: 800;
            margin-top: 20px;
        }

        .admin-page-header p {
            color: #806D70;
            margin-bottom: 0;
        }

        /* FORM CARD */
        .admin-form-card {
            max-width: 850px;
            margin: auto;
            background: #FFFFFF;
            border: 1px solid #F5D5D9;
            border-radius: 22px;
            box-shadow: 0 12px 35px rgba(127, 21, 37, 0.08);
            overflow: hidden;
        }

        /* CARD HEADER */
        .admin-form-header {
            background: linear-gradient(135deg, #A61B2B, #D94352);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .admin-icon {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 32px;
        }

        .admin-form-header h4 {
            font-weight: 700;
            margin-bottom: 7px;
        }

        .admin-form-header p {
            margin: 0;
            color: #FFE8EB;
            font-size: 14px;
        }

        /* FORM BODY */
        .admin-form-body {
            padding: 35px;
        }

        .admin-form-body .form-label {
            color: #61202A;
            font-weight: 650;
            margin-bottom: 9px;
        }

        .admin-form-body .form-control {
            min-height: 49px;
            border: 1px solid #E8C9CE;
            border-radius: 11px;
            padding: 11px 14px;
            background: #FFFCFC;
            transition: all 0.2s ease;
        }

        .admin-form-body .form-control:focus {
            border-color: #C52B40;
            box-shadow: 0 0 0 3px rgba(197, 43, 64, 0.10);
            background: white;
        }

        .admin-form-body .form-control::placeholder {
            color: #B7A2A5;
        }

        .admin-form-footer {
            border-top: 1px solid #F2E2E4;
            margin-top: 30px;
            padding-top: 25px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        /* BUTTONS */
        .admin-btn {
            min-width: 145px;
            min-height: 47px;
            border-radius: 11px;
            padding: 10px 20px;
            font-weight: 650;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .admin-btn-cancel {
            background: #FFFFFF;
            border: 1px solid #D8C5C8;
            color: #765C61;
        }

        .admin-btn-cancel:hover {
            background: #F8F0F1;
            color: #61202A;
        }

        .admin-btn-submit {
            background: #B51F35;
            border: 1px solid #B51F35;
            color: white;
        }

        .admin-btn-submit:hover {
            background: #8F172A;
            border-color: #8F172A;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(143, 23, 42, 0.18);
        }

        @media (max-width: 576px) {
            .admin-form-body {
                padding: 23px;
            }

            .admin-form-footer {
                flex-direction: column-reverse;
            }

            .admin-btn {
                width: 100%;
            }
        }
    </style>

    <div class="admin-create-page">

        <!-- PAGE HEADER -->
        <div class="admin-page-header">

            <a href="{{ route('admins.index') }}" class="admin-back-link">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Admin Management
            </a>

            <h2>Add New Administrator</h2>

            <p>
                Create a new administrator account to manage Blood Shield.
            </p>

        </div>

        <!-- FORM CARD -->
        <div class="admin-form-card">

            <!-- CARD HEADER -->
            <div class="admin-form-header">

                <div class="admin-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>

                <h4>Administrator Information</h4>

                <p>Complete the information below to create a new account.</p>

            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <!-- FORM BODY -->
            <div class="admin-form-body">

                <form action="{{ route('admins.store') }}" method="POST">
                    @csrf

                    <div class="row g-4">

                        <!-- FULL NAME -->
                        <div class="col-12">

                            <label for="full_name" class="form-label">
                                <i class="bi bi-person me-1"></i>
                                Full Name
                            </label>

                            <input type="text" class="form-control" id="full_name" name="full_name"
                                placeholder="Enter administrator full name" required>

                        </div>

                        <!-- USERNAME -->
                        <div class="col-md-6">

                            <label for="username" class="form-label">
                                <i class="bi bi-at me-1"></i>
                                Username
                            </label>

                            <input type="text" class="form-control" id="username" name="username"
                                placeholder="Enter username" required>

                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6">

                            <label for="email" class="form-label">
                                <i class="bi bi-envelope me-1"></i>
                                Email Address
                            </label>

                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Enter email address" required>

                        </div>

                        <!-- PASSWORD -->
                        <div class="col-md-6">

                            <label for="password" class="form-label">
                                <i class="bi bi-lock me-1"></i>
                                Password
                            </label>

                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Create password" required oninput="checkPasswordMatch()">

                        </div>

                        <!-- CONFIRM PASSWORD -->
                        <div class="col-md-6">

                            <label for="password_confirmation" class="form-label">
                                <i class="bi bi-shield-lock me-1"></i>
                                Confirm Password
                            </label>

                            <input type="password" class="form-control" id="password_confirmation"
                                name="password_confirmation" placeholder="Confirm password" required
                                oninput="checkPasswordMatch()">

                            <small id="password-message" class="mt-2 d-block"></small>

                        </div>

                        <script>
                            function checkPasswordMatch() {
                                const password = document.getElementById('password').value;
                                const confirmation = document.getElementById('password_confirmation');
                                const message = document.getElementById('password-message');

                                if (confirmation.value === '') {
                                    confirmation.setCustomValidity('');
                                    message.textContent = '';
                                    return;
                                }

                                if (password !== confirmation.value) {
                                    confirmation.setCustomValidity('Passwords do not match.');
                                    message.textContent = 'Passwords do not match!';
                                    message.style.color = '#B51F35';
                                } else {
                                    confirmation.setCustomValidity('');
                                    message.textContent = 'Passwords match!';
                                    message.style.color = 'green';
                                }
                            }
                        </script>

                    </div>

                    <!-- FORM FOOTER -->
                    <div class="admin-form-footer">

                        <a href="{{ route('admins.index') }}" class="admin-btn admin-btn-cancel">

                            <i class="bi bi-x-circle"></i>
                            Cancel

                        </a>

                        <button type="submit" class="admin-btn admin-btn-submit">

                            <i class="bi bi-person-plus-fill"></i>
                            Create Admin

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-layouts.app>
