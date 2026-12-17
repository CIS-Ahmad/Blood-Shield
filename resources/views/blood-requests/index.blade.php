<style>
    /* =================================
       PAGE BACKGROUND
    ================================= */
    body {
        background: linear-gradient(180deg,
                #FCE4E4 0%,
                #FFF1F1 25%,
                #FFFFFF 70%,
                #FFFFFF 100%);
        min-height: 100vh;
    }

    /* =================================
       STATISTICS CARDS
    ================================= */
    .stat-card {
        background: linear-gradient(145deg,
                #FFFFFF,
                #FFF8F8);
        border: 1px solid #F5DADA !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(153, 27, 27, 0.12) !important;
    }

    /* =================================
       TABLE CONTAINER
    ================================= */
    .requests-table {
        background-color: #FFFFFF;
        border: 1px solid #F1DADA;
        box-shadow: 0 5px 20px rgba(153, 27, 27, 0.05) !important;
    }

    /* =================================
       TABLE HEADER
    ================================= */
    .requests-table thead th {
        background-color: #B91C1C;
        color: #FFFFFF !important;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        border: none;
        padding: 17px 12px;
    }

    /* =================================
       TABLE RECORDS
    ================================= */
    .requests-table tbody tr {
        background-color: #FFFFFF;
        transition: transform 0.25s ease,
            background-color 0.25s ease,
            box-shadow 0.25s ease;
    }

    .requests-table tbody tr:nth-child(even) {
        background-color: #FFF7F7;
    }

    .requests-table tbody td {
        padding-top: 17px;
        padding-bottom: 17px;
        border-bottom: 1px solid #F5E1E1;
        vertical-align: middle;
    }

    /* Hover on individual records */
    .requests-table tbody tr:hover {
        background-color: #FCE4E4;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(185, 28, 28, 0.08);
        position: relative;
        z-index: 1;
    }

    .requests-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* =================================
       BLOOD TYPE BADGE
    ================================= */
    .requests-table .badge {
        background-color: #FCE4E4 !important;
        color: #B91C1C !important;
        font-weight: 600;
        font-size: 0.85rem;
    }

    /* =================================
       TABLE TITLE SECTION
    ================================= */
    .requests-table .card-header {
        background-color: #FFFFFF;
        border-bottom: 1px solid #F5E1E1;
    }

    /* =================================
       ACCESSIBILITY
    ================================= */
    @media (prefers-reduced-motion: reduce) {

        .stat-card,
        .requests-table tbody tr {
            transition: none;
        }

        .stat-card:hover,
        .requests-table tbody tr:hover {
            transform: none;
        }
    }
</style>

<x-layouts.app>

    <div class="container py-4">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1">Blood Requests</h2>

                <p class="text-muted mb-0">
                    Manage and view all blood requests.
                </p>
            </div>

            <a href="{{ route('blood-requests.create') }}" class="btn btn-danger rounded-3 px-3 py-2">

                <i class="bi bi-plus-circle me-1"></i>
                New Request

            </a>

        </div>

        {{-- Statistics --}}
        <div class="row g-4 mb-4">

            <!-- Total Requests -->
            <div class="col-md-6">

                <div class="card stat-card border-0 shadow-sm rounded-4 h-100">

                    <div class="card-body p-4 d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted fw-semibold mb-2">
                                TOTAL REQUESTS
                            </p>

                            <h2 class="fw-bold mb-1">
                                {{ $requests->count() }}
                            </h2>

                            <small class="text-muted">
                                All registered blood requests
                            </small>
                        </div>

                        <div class="rounded-4 d-flex align-items-center justify-content-center"
                            style="width: 55px; height: 55px; background: #FCE7E7;">

                            <i class="bi bi-clipboard2-pulse text-danger fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Blood Types -->
            <div class="col-md-6">

                <div class="card stat-card border-0 shadow-sm rounded-4 h-100">

                    <div class="card-body p-4 d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted fw-semibold mb-2">
                                BLOOD TYPES
                            </p>

                            <h2 class="fw-bold mb-1">
                                {{ $requests->pluck('TypeID')->unique()->count() }}
                            </h2>

                            <small class="text-muted">
                                Different blood types requested
                            </small>
                        </div>

                        <div class="rounded-4 d-flex align-items-center justify-content-center"
                            style="width: 55px; height: 55px; background: #FCE7E7;">

                            <i class="bi bi-droplet-half text-danger fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Requests Table --}}
        <div class="card requests-table border-0 shadow-sm rounded-4 overflow-hidden">

            {{-- Table Title --}}
            <div class="card-header border-0 px-4 pt-4 pb-3">

                <h5 class="fw-bold mb-1">
                    Recent Blood Requests
                </h5>

                <p class="text-muted small mb-0">
                    Overview of all registered blood requests.
                </p>

            </div>

            {{-- Table Content --}}
            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="px-4">#</th>
                            <th>BLOOD TYPE</th>
                            <th>AMOUNT</th>
                            <th>REQUEST DATE</th>
                            <th>CREATED BY</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($requests as $request)
                            <tr>

                                <td class="px-4 text-muted">
                                    {{ $request->Counter_ID }}
                                </td>

                                <td>
                                    <span class="badge rounded-pill px-3 py-2">
                                        {{ $request->bloodType->Type }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge rounded-pill px-3 py-2 amount-badge">
                                        {{ $request->Amount }} Units
                                    </span>
                                </td>

                                <td>
                                    <span class="request-date">
                                        <i class="bi bi-calendar3 me-2"></i>
                                        {{ \Carbon\Carbon::parse($request->Req_Date)->format('d M Y') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="fw-semibold text-dark">
                                        <i class="bi bi-person-circle me-2 text-danger"></i>
                                        {{ $request->admin->Username ?? 'Unknown' }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-5">

                                    <i class="bi bi-droplet text-danger fs-1"></i>

                                    <p class="fw-semibold mt-2 mb-1">
                                        No Blood Requests Yet
                                    </p>

                                    <small class="text-muted">
                                        New blood requests will appear here.
                                    </small>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-layouts.app>
