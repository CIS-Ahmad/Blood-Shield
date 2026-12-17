<x-layouts.app>

    <style>
        body {
            background: linear-gradient(180deg, #f3b4b4, #FFFFFF);
        }

        .admin-details-page {
            min-height: 85vh;
            padding: 40px 0;
        }

        /* HEADINGS */
        .details-title {
            color: #7F1D1D;
            font-weight: 800;
            font-size: 27px;
            letter-spacing: -0.5px;
        }

        .details-subtitle {
            color: #786565;
            font-size: 15px;
        }

        /* MAIN CARD */
        .details-card {
            background: #FFFFFF;
            border: 1px solid #EBD5D5;
            border-radius: 20px;
            box-shadow: 0 8px 28px rgba(90, 20, 20, 0.07);
            overflow: hidden;
            background: linear-gradient(180deg, #c25454, #FFFFFF);
        }

        /* PROFILE */
        .profile-section {
            text-align: center;
            padding: 42px 20px;
            border-bottom: 1px solid #F0DEDE;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #FCE4E4;
            color: #8B1E2D;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            font-weight: 800;
            margin: 0 auto 18px;
            border: 4px solid #FFFFFF;
            box-shadow: 0 4px 14px rgba(120, 20, 20, 0.12);
        }

        .profile-name {
            color: #7F1D1D;
            font-weight: 800;
            font-size: 27px;
            margin-bottom: 12px;
        }

        .admin-role {
            display: inline-block;
            background: #FCEAEA;
            color: #8B1E2D;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
        }

        /* INFORMATION */
        .info-section {
            padding: 32px;
        }

        .info-item {
            padding: 22px;
            background: #f8e7e7;
            border: 1px solid #F0DEDE;
            border-radius: 14px;
            min-height: 105px;
            height: 100%;
        }

        .info-label {
            color: #7e3e3e;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .info-value {
            color: #7F1D1D;
            font-size: 22px;
            font-weight: 700;
            word-break: break-word;
        }

        .admin-email {
            color: #991B1B;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .admin-email:hover {
            color: #C02626;
            text-decoration: underline;
        }

        /* BACK BUTTON */
        .btn-back {
            background: #f74d4d;
            color: #cfbdbf;
            border: 1px solid #E5BABA;
            padding: 11px 20px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            background: #e0969d;
            color: #f74d4d;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: linear-gradient(135deg, #DC2626, #991B1B);
            color: #FFFFFF;
            border: none;
            padding: 11px 22px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(153, 27, 27, 0.2);
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #B91C1C, #7F1D1D);
            box-shadow: 0 7px 16px rgba(153, 27, 27, 0.3);
            transform: translateY(-2px);
        }

        .btn-delete:active {
            transform: scale(0.97);
        }

        /* MOBILE */
        @media (max-width: 576px) {
            .details-title {
                font-size: 23px;
            }

            .profile-name {
                font-size: 23px;
            }

            .info-section {
                padding: 20px;
            }

            .info-value {
                font-size: 16px;
            }
        }
    </style>

    <div class="admin-details-page">
        <div class="container">

            {{-- PAGE HEADER --}}
            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h2 class="details-title mb-1">
                        <i class="bi bi-person-badge me-2"></i>
                        Admin Details
                    </h2>

                    <p class="details-subtitle mb-0">
                        View administrator account information.
                    </p>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">

                    <a href="{{ route('admins.index') }}" class="btn-back">
                        <i class="bi bi-arrow-left "></i>
                        Back to Admins
                    </a>
                    @if (!$admin->isMainAdmin())
                        <form id="deleteAdminForm" action="{{ route('admins.sendDeletionCode') }}" method="POST"
                            class="m-0">

                            @csrf

                            <input type="hidden" name="admin_id" value="{{ $admin->Admin_ID }}">

                            <button type="button" class="btn-delete" data-bs-toggle="modal"
                                data-bs-target="#deleteAdminModal">

                                <i class="bi bi-trash"></i>
                                Delete Admin

                            </button>
                        </form>
                    @endif

                </div>
            </div>

            {{-- ADMIN PROFILE --}}
            <div class="details-card">

                <div class="profile-section">

                    <div class="profile-avatar">
                        {{ strtoupper(substr($admin->Full_Name, 0, 1)) }}
                    </div>

                    <h4 class="profile-name mb-2">
                        {{ $admin->Full_Name }}
                    </h4>

                    <span class="admin-role">
                        <i class="bi bi-shield-check me-1"></i>
                        System Administrator
                    </span>

                </div>

                {{-- ADMIN INFORMATION --}}
                <div class="info-section">

                    <h5 class="details-title mb-4">
                        Account Information
                    </h5>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-hash me-1"></i>
                                    Admin ID
                                </div>

                                <div class="info-value">
                                    {{ $admin->Admin_ID }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-person me-1"></i>
                                    Username
                                </div>

                                <div class="info-value">
                                    {{ $admin->Username }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-envelope me-1"></i>
                                    Email Address
                                </div>

                                <div class="info-value">
                                    <a href="mailto:{{ $admin->Email }}" class="admin-email">
                                        {{ $admin->Email }}
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
    {{-- DELETE CONFIRMATION MODAL --}}
    @if (!$admin->isMainAdmin())
        <div class="modal fade" id="deleteAdminModal" tabindex="-1" aria-labelledby="deleteAdminModalLabel"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">

                    <div class="modal-body text-center p-4">

                        <div class="mb-3">
                            <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 55px;"></i>
                        </div>

                        <h4 class="fw-bold text-danger" id="deleteAdminModalLabel">
                            Delete Administrator?
                        </h4>

                        <p class="text-muted mt-3">
                            Are you sure you want to delete
                            <strong>{{ $admin->Full_Name }}</strong>?
                            This action cannot be undone.
                        </p>

                        <div class="d-flex justify-content-center gap-2 mt-4">

                            <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="submit" form="deleteAdminForm" class="btn btn-danger rounded-3 px-4">
                                <i class="bi bi-trash me-1"></i>
                                Delete
                            </button>

                        </div>

                    </div>
                </div>
            </div>

        </div>
    @endif
    <x-verify-code title="Verify Admin Deletion" message="Enter the verification code sent to the main administrator."
        :email="session('verification_email')" button-text="Verify & Delete" :expires-in="5"
        action="{{ route('admins.verifyDeletion.submit') }}" :admin-id="$admin->Admin_ID" />

    @if (session('verification_sent') || session('error') || $errors->has('code') || $errors->has('admin_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modal = new bootstrap.Modal(
                    document.getElementById('verifyCodeModal')
                );

                modal.show();
            });
        </script>
    @endif

</x-layouts.app>
