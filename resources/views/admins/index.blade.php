<x-layouts.app>
    <style>
        .admins-page {
            padding: 35px 0;
            background: linear-gradient(180deg, #FBB1B0, #f1cfce);
            border-radius: 20px;
        }

        .page-title {
            color: #991B1B;
            font-weight: 800;
        }

        .page-subtitle {
            color: #9B7777;
        }

        .admin-card {
            background: #FFFFFF;
            border: 1px solid #F1DADA;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(120, 20, 20, 0.05);
        }

        .stats-card {
            padding: 22px;
            margin-bottom: 25px;
        }

        .stats-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #FCE4E4;
            color: #B91C1C;
            font-size: 23px;
        }

        .stats-number {
            color: #991B1B;
            font-size: 27px;
            font-weight: 800;
        }

        .table thead th {
            background: #FFF1F1;
            color: #991B1B;
            font-size: 18px;
            font-weight: 700;
            padding: 17px;
            border-bottom: 1px solid #F1DADA;
        }

        .table tbody td {
            padding: 18px 17px;
            vertical-align: middle;
            color: #574343;
        }

        .table tbody tr:hover {
            background: #FFFAFA;
            transform: translateY(-1px);
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #FCE4E4;
            color: #991B1B;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 10px;
        }

        .username-badge {
            background: #FFF1F1;
            color: #991B1B;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 600;
        }

        .btn-add-admin {
            background: #B91C1C;
            color: #FFFFFF;
            border: 1px solid #B91C1C;
            padding: 11px 20px;
            border-radius: 11px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add-admin:hover {
            background: #991B1B;
            color: #FFFFFF;
            border-color: #991B1B;
            transform: translateY(-2px);
        }

        .admin-email {
            color: #991B1B;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .admin-email:hover {
            color: #B91C1C;
            text-decoration: underline;
        }

        .admin-name {
            color: #991B1B;
            text-decoration: none;
            font-weight: 600;
        }

        .admin-name:hover {
            color: #B91C1C;
            text-decoration: underline;
        }
    </style>

    <div class="admins-page">
        <div class="container">

            {{-- PAGE HEADER --}}
            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h2 class="page-title mb-1">
                        <i class="bi bi-shield-lock-fill me-2"></i>
                        Admin Management
                    </h2>

                    <p class="page-subtitle mb-0">
                        Manage and monitor system administrators.
                    </p>
                </div>

                <a href="{{ route('admins.create') }}" class="btn-add-admin">
                    <i class="bi bi-person-plus-fill"></i>
                    Add Admin
                </a>

            </div>

            {{-- STATISTICS --}}
            <div class="admin-card stats-card">
                <div class="d-flex align-items-center gap-3">

                    <div class="stats-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div>
                        <div class="stats-number">
                            {{ $admins->count() }}
                        </div>

                        <div class="page-subtitle">
                            Total Administrators
                        </div>
                    </div>

                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- ADMINS TABLE --}}
            <div class="admin-card overflow-hidden">

                <div class="p-4 border-bottom" style="border-color: #F1DADA !important;">

                    <h4 class="page-title mb-1">
                        Administrators List
                    </h4>

                    <p class="page-subtitle small mb-0">
                        All registered system administrators.
                    </p>

                </div>

                <div class="table-responsive">

                    <table class="table mb-0">

                        <thead>
                            <tr>
                                <th>Admin ID</th>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Email Address</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($admins as $admin)
                                <tr>
                                    <td class="fw-semibold">
                                        #{{ $admin->Admin_ID }}
                                    </td>

                                    <td>
                                        <span class="admin-avatar">
                                            {{ strtoupper(substr($admin->Full_Name, 0, 1)) }}
                                        </span>

                                        <a href="{{ route('admins.show', $admin->Admin_ID) }}" class="admin-name">
                                            {{ $admin->Full_Name }}
                                        </a>
                                    </td>

                                    <td>
                                        <span class="username-badge">
                                            {{ $admin->Username }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="mailto:{{ $admin->Email }}" class="admin-email">
                                            <i class="bi bi-envelope me-1"></i>
                                            {{ $admin->Email }}
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        No administrators found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
