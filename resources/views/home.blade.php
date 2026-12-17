<x-layouts.app title="Dashboard | Blood Shield">

    <div class="mb-4">
        <h2 class="fw-bold text-danger">Home</h2>
        <p class="text-muted">
            Welcome to Blood Shield Management System.
        </p>
    </div>

    <div class="row g-3">

        <div class="col-md-6 col-lg-3">
            <div class="card dashboard-card shadow-sm delay-1">
                <div class="card-body">
                    <h6 class="text-muted">Total Donors</h6>

                    <h2 class="fw-bold">{{ $totalDonors }}</h2>

                    <i class="bi bi-people text-danger fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card dashboard-card shadow-sm delay-2">
                <div class="card-body">
                    <h6 class="text-muted">Total Donations</h6>
                    <h2 class="fw-bold">{{ $totalDonations }}</h2>
                    <i class="bi bi-droplet text-danger fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card dashboard-card shadow-sm delay-3">
                <div class="card-body">
                    <h6 class="text-muted">Available Units</h6>
                    <h2 class="fw-bold">{{ $availableUnits }}</h2>
                    <i class="bi bi-heart-pulse text-danger fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card dashboard-card shadow-sm delay-4">
                <div class="card-body">
                    <h6 class="text-muted">Today's Donations</h6>
                    <h2 class="fw-bold">{{ $todayDonations }}</h2>
                    <i class="bi bi-calendar-check text-danger fs-3"></i>
                </div>
            </div>
        </div>

    </div>

</x-layouts.app>
