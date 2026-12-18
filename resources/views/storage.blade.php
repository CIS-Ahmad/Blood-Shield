 <x-layouts.app title="Blood Storage | Blood Shield">

     <div class="mb-4">
         <h2 class="fw-bold text-danger">
             <i class="bi bi-droplet-half me-2"></i>
             Blood Storage
         </h2>
         <p class="text-muted">
             Monitor available blood units and keep track of blood supplies.
         </p>
     </div>

     <div class="row g-4 mb-5">

         <div class="col-md-6">
             <div class="card storage-summary-card shadow-sm h-100">
                 <div class="card-body d-flex align-items-center gap-3">
                     <div class="storage-summary-icon">
                         <i class="bi bi-droplet-fill"></i>
                     </div>
                     <div>
                         <p class="text-muted mb-1">Total Available Units</p>
                         <h2 class="fw-bold mb-0">{{ $totalAvailableUnits }}</h2>
                     </div>
                 </div>
             </div>
         </div>

         <div class="col-md-6">
             <div class="card storage-summary-card shadow-sm h-100">
                 <div class="card-body d-flex align-items-center gap-3">
                     <div class="storage-summary-icon">
                         <i class="bi bi-grid-fill"></i>
                     </div>
                     <div>
                         <p class="text-muted mb-1">Blood Types</p>
                         <h2 class="fw-bold mb-0">{{ $totalBloodTypes }}</h2>
                     </div>
                 </div>
             </div>
         </div>

     </div>

     {{-- Donor Search Section --}}
     <div class="card border-0 shadow-sm rounded-4 mb-5">
         <div class="card-body p-4">

             <div class="mb-4">
                 <h4 class="fw-bold mb-1">
                     <i class="bi bi-person-plus-fill text-danger me-2"></i>
                     Add Blood Donation
                 </h4>
                 <p class="text-muted small mb-0">
                     Find a registered donor to record a new donation.
                 </p>
             </div>

             @if (session('error'))
                 <div class="alert alert-danger">
                     {{ session('error') }}
                 </div>
             @endif

             <form action="{{ route('storage.searchDonor') }}" method="POST">
                 @csrf

                 <div class="row g-3 align-items-end">
                     <div class="col-md-9">
                         <label for="donor_id" class="form-label fw-semibold">
                             Donor ID
                         </label>

                         <input type="number" name="donor_id" id="donor_id" class="form-control form-control-lg"
                             placeholder="Enter donor ID" min="1" value="{{ old('donor_id') }}" required>

                         @error('donor_id')
                             <div class="text-danger small mt-1">
                                 {{ $message }}
                             </div>
                         @enderror
                     </div>

                     <div class="col-md-3">
                         <button type="submit" class="btn btn-danger btn-lg w-100">
                             <i class="bi bi-search me-1"></i>
                             Find Donor
                         </button>
                     </div>
                 </div>
             </form>

             @if ($donor)
                 <hr class="my-4">

                 <div class="card border-0 rounded-4 shadow-sm overflow-hidden">

                     <div class="p-3 text-white" style="background: #B91C1C;">
                         <div class="d-flex align-items-center gap-2">
                             <i class="bi bi-patch-check-fill fs-5"></i>
                             <span class="fw-semibold">Donor Successfully Found</span>
                         </div>
                     </div>

                     <div class="card-body p-4">
                         <div class="row align-items-center g-4">

                             <div class="col-md-8">
                                 <small class="text-muted fw-semibold">DONOR INFORMATION</small>

                                 <h4 class="fw-bold mt-2 mb-3">
                                     {{ $donor->Full_Name }}
                                 </h4>

                                 <div class="d-flex align-items-center gap-2 text-muted">
                                     <i class="bi bi-person-vcard text-danger"></i>
                                     <span>Donor ID: <strong>{{ $donor->ID }}</strong></span>
                                 </div>
                             </div>

                             <div class="col-md-4">
                                 <div class="rounded-4 text-center p-4" style="background: #fff1f2;">

                                     <small class="text-muted fw-semibold">
                                         BLOOD TYPE
                                     </small>

                                     <h1 class="fw-bold text-danger mb-0 mt-2">
                                         {{ $donor->bloodType->Type ?? 'N/A' }}
                                     </h1>

                                     <small class="text-muted">
                                         Registered Blood Group
                                     </small>
                                 </div>
                             </div>

                         </div>
                         <hr class="my-4">

                         <form action="{{ route('storage.storeDonation') }}" method="POST" id="donationForm">
                             @csrf

                             <input type="hidden" name="donor_id" value="{{ $donor->ID }}">

                             <div class="row align-items-center g-3">

                                 <div class="text-center mt-4">

                                     <h5 class="fw-bold mb-1">Donation Quantity</h5>

                                     <p class="text-muted small mb-4">
                                         Choose the number of blood units to record.
                                     </p>

                                     <div class="d-flex align-items-center justify-content-center gap-3">

                                         <button type="button" class="btn btn-outline-danger rounded-circle"
                                             style="width: 45px; height: 45px;" onclick="changeQuantity(-1)">
                                             <i class="bi bi-dash-lg"></i>
                                         </button>

                                         <div class="rounded-4 px-4 py-2"
                                             style="background: #fff1f2; min-width: 110px;">

                                             <h2 class="fw-bold text-danger mb-0" id="quantityDisplay">
                                                 {{ old('quantity', 1) }}
                                             </h2>

                                             <small class="text-muted fw-semibold">UNITS</small>
                                         </div>

                                         <button type="button" class="btn btn-outline-danger rounded-circle"
                                             style="width: 45px; height: 45px;" onclick="changeQuantity(1)">
                                             <i class="bi bi-plus-lg"></i>
                                         </button>

                                     </div>

                                     <small class="text-muted d-block mt-3">
                                         Minimum: 1 unit · Maximum: 3 units
                                     </small>

                                     <div id="quantityLimitMessage" class="text-danger small mt-2"></div>

                                     <input type="hidden" name="quantity" id="donation_quantity"
                                         value="{{ old('quantity', 1) }}">

                                     @error('quantity')
                                         <div class="text-danger small mt-2">{{ $message }}</div>
                                     @enderror

                                     <div class="text-end mt-4">
                                         <button type="button" class="btn btn-danger px-4" data-bs-toggle="modal"
                                             data-bs-target="#confirmDonationModal">
                                             <i class="bi bi-check-circle me-1"></i>
                                             Confirm Donation
                                         </button>
                                     </div>

                                 </div>
                         </form>

                         </form>

                     </div>
                 </div>

                 <div class="modal fade" id="confirmDonationModal" tabindex="-1"
                     aria-labelledby="confirmDonationLabel" aria-hidden="true">

                     <div class="modal-dialog modal-dialog-centered">
                         <div class="modal-content border-0 rounded-4 shadow">

                             <div class="modal-header border-0">
                                 <h5 class="modal-title fw-bold" id="confirmDonationLabel">
                                     <i class="bi bi-droplet-fill text-danger me-2"></i>
                                     Confirm Blood Donation
                                 </h5>

                                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                             </div>

                             <div class="modal-body px-4">

                                 <p class="text-muted">
                                     Please review the donation details before proceeding.
                                 </p>

                                 <div class="rounded-3 p-3 mb-3" style="background: #fff1f2;">
                                     <div class="mb-2">
                                         <small class="text-muted">DONOR NAME</small>
                                         <div class="fw-bold">{{ $donor->Full_Name }}</div>
                                     </div>

                                     <div class="mb-2">
                                         <small class="text-muted">DONOR ID</small>
                                         <div class="fw-bold">{{ $donor->ID }}</div>
                                     </div>

                                     <div>
                                         <small class="text-muted">BLOOD TYPE</small>
                                         <div class="fw-bold text-danger">
                                             {{ $donor->bloodType->Type ?? 'N/A' }}
                                         </div>
                                     </div>
                                 </div>

                                 <div class="d-flex justify-content-between align-items-center">
                                     <span class="text-muted">Donation units</span>
                                     <strong id="confirmQuantity">1 Unit</strong>
                                 </div>

                                 <div class="alert alert-warning small mt-3 mb-0">
                                     <i class="bi bi-exclamation-triangle me-1"></i>
                                     Are you sure you want to record this donation?
                                 </div>

                             </div>

                             <div class="modal-footer border-0 px-4 pb-4">

                                 <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                     Cancel
                                 </button>

                                 <button type="button" class="btn btn-danger"
                                     onclick="document.getElementById('donationForm').submit()">
                                     <i class="bi bi-check-circle me-1"></i>
                                     Yes, Record Donation
                                 </button>

                             </div>

                         </div>
                     </div>
                 </div>
             @endif

         </div>
     </div>

     <div class="d-flex justify-content-between align-items-center mb-4">
         <div>
             <h4 class="fw-bold mb-1">Available Blood Groups</h4>
             <p class="text-muted mb-0 small">Current available quantities by blood type.</p>
         </div>
     </div>

     <div class="row g-4">

         @foreach ($bloodTypes as $blood)
             <div class="col-12 col-sm-6 col-lg-3">

                 <div class="card blood-type-card shadow-sm h-100">
                     <div class="card-body p-4">

                         <div class="d-flex justify-content-between align-items-center mb-3">
                             <div class="blood-type-icon">
                                 <i class="bi bi-droplet-fill"></i>
                             </div>

                             <span class="badge bg-light text-danger">
                                 {{ $blood->Type }}
                             </span>
                         </div>

                         <h2 class="fw-bold mb-1">
                             {{ $blood->available_units }}
                         </h2>

                         <p class="text-muted small mb-3">Available Units</p>

                         <div class="progress" style="height: 7px;">
                             <div class="progress-bar bg-danger"
                                 style="width: {{ min(($blood->available_units / 20) * 100, 100) }}%">
                             </div>
                         </div>

                         <div class="d-flex justify-content-between mt-2">
                             <small class="text-muted">Stock level</small>
                             <small class="fw-semibold text-danger">
                                 {{ $blood->available_units >= 10 ? 'Good' : 'Low' }}
                             </small>
                         </div>

                     </div>
                 </div>

             </div>
         @endforeach

     </div>

     <style>
         .storage-summary-card,
         .blood-type-card {
             border: none;
             border-radius: 15px;
             transition: all 0.3s ease;
             animation: fadeInUp 0.6s ease both;
         }

         .storage-summary-card:hover,
         .blood-type-card:hover {
             transform: translateY(-7px);
             box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12) !important;
         }

         .storage-summary-icon {
             width: 60px;
             height: 60px;
             display: flex;
             align-items: center;
             justify-content: center;
             border-radius: 15px;
             background: #fff1f2;
             color: #dc3545;
             font-size: 27px;
             flex-shrink: 0;
         }

         .blood-type-icon {
             width: 45px;
             height: 45px;
             display: flex;
             align-items: center;
             justify-content: center;
             background: #fff1f2;
             color: #dc3545;
             border-radius: 12px;
             font-size: 22px;
         }

         .blood-type-card .badge {
             font-size: 15px;
             padding: 8px 13px;
         }

         .blood-type-card .progress {
             background-color: #f1f1f1;
             border-radius: 10px;
         }

         .blood-type-card .progress-bar {
             border-radius: 10px;
         }

         @media (prefers-reduced-motion: reduce) {

             .storage-summary-card,
             .blood-type-card {
                 animation: none;
                 transition: none;
             }
         }
     </style>

     <script>
         function changeQuantity(amount) {
             const input = document.getElementById('donation_quantity');
             const message = document.getElementById('quantityLimitMessage');

             let quantity = parseInt(input.value);

             const newQuantity = quantity + amount;

             message.textContent = '';

             if (newQuantity > 3) {
                 message.textContent = 'Maximum quantity is 3 units.';
                 return;
             }

             if (newQuantity < 1) {
                 message.textContent = 'Minimum quantity is 1 unit.';
                 return;
             }

             input.value = newQuantity;
             document.getElementById('quantityDisplay').textContent = newQuantity;

             document.getElementById('confirmQuantity').textContent =
                 newQuantity + (newQuantity === 1 ? ' Unit' : ' Units');
         }
     </script>

 </x-layouts.app>

