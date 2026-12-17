<style>
    /* ================================
       PAGE BACKGROUND
    ================================= */
    body {
        background: linear-gradient(180deg,
                #FCE4E4 0%,
                #FFF1F1 25%,
                #FFFFFF 75%,
                #FFFFFF 100%);
        min-height: 100vh;
    }

    /* ================================
       PAGE HEADER
    ================================= */
    .request-header {
        margin-bottom: 30px;
    }

    .header-icon {
        width: 58px;
        height: 58px;
        background: #FCE4E4;
        color: #B91C1C;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
    }

    /* ================================
       FORM CARD
    ================================= */
    .request-card {
        background: linear-gradient(to bottom,
                #FBB1B0 0%,
                #f3c9c8 50%,
                #f4dfdf 75%,
                #ffffff 100%);
        border: 1px solid #F3DADA;
        border-radius: 22px;
        box-shadow: 0 8px 30px rgba(153, 27, 27, 0.07);
        overflow: hidden;
    }

    .request-card-header {
        padding: 25px 30px;
        border-bottom: 1px solid #F5E1E1;
    }

    .request-card-body {
        padding: 30px;
    }

    /* ================================
       BLOOD TYPE SELECTION
    ================================= */
    .blood-type-option {
        position: relative;
    }

    .blood-type-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .blood-type-label {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 75px;
        background: #FFF8F8;
        border: 1.5px solid #F1DADA;
        border-radius: 13px;
        color: #B91C1C;
        font-size: 20px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .blood-type-label:hover {
        border-color: #B91C1C;
        transform: translateY(-3px);
    }

    .blood-type-option input:checked+.blood-type-label {
        background: #f97171;
        border-color: #991B1B;
        color: #FFFFFF;
        box-shadow: 0 5px 15px rgba(185, 28, 28, 0.25);
        transform: translateY(-3px);
    }

    .blood-type-option input:focus-visible+.blood-type-label {
        outline: 3px solid rgba(185, 28, 28, 0.3);
        outline-offset: 3px;
    }

    /* ================================
       AMOUNT INPUT
    ================================= */
    .amount-input {
        min-height: 50px;
        border: 1.5px solid #EADADA;
        border-radius: 12px;
        padding: 10px 15px;
        font-size: 16px;
        font-weight: 600;
        color: #B91C1C;
        background-color: #FFF8F8;
        transition: all 0.25s ease;
    }

    .amount-input::placeholder {
        color: #B91C1C !important;
    }

    .amount-input:focus {
        color: #B91C1C;
        background-color: #FFFFFF;
        border-color: #B91C1C;
        box-shadow: 0 0 0 0.2rem rgba(185, 28, 28, 0.1);
    }

    .amount-input::placeholder {
        color: #C98A8A;
        font-weight: 400;
    }

    /* ================================
       INFORMATION BOX
    ================================= */
    .info-box {
        background: #FFF5F5;
        border: 1px solid #F5DADA;
        border-radius: 13px;
        padding: 18px;
    }

    .info-icon {
        width: 38px;
        height: 38px;
        background: #FCE4E4;
        color: #B91C1C;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* ================================
       RESPONSIVE DESIGN
    ================================= */
    @media (max-width: 576px) {

        .request-card-header,
        .request-card-body {
            padding: 20px;
        }

        .blood-type-label {
            min-height: 65px;
            font-size: 18px;
        }

        .request-header h2 {
            font-size: 23px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .blood-type-label,
        .btn-submit,
        .btn-cancel {
            transition: none;
        }

        .blood-type-label:hover,
        .btn-submit:hover {
            transform: none;
        }
    }

    /* ================================
       BUTTONS
    ================================= */
    /* CANCEL BUTTON */
    .btn-cancel,
    .btn-submit {
        background-color: #FFF1F1 !important;
        color: #991B1B !important;
        border: 1.5px solid #E5BABA !important;
    }

    /* HOVER */
    .btn-cancel:hover,
    .btn-submit:hover {
        background-color: #982b2b !important;
        color: #FFFFFF !important;
        border-color: #991B1B !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(185, 28, 28, 0.08);
    }
</style>

<x-layouts.app>

    <div class="container py-5">

        {{-- ================================
             PAGE HEADER
        ================================= --}}
        <div class="request-header d-flex align-items-center gap-3">

            <div class="header-icon">
                <i class="bi bi-droplet-half"></i>
            </div>

            <div>
                <h2 class="fw-bold mb-1">Create Blood Request</h2>

                <p class="text-muted mb-0">
                    Provide the details of the required blood.
                </p>
            </div>

        </div>

        {{-- ================================
             REQUEST FORM CARD
        ================================= --}}
        <div class="request-card">

            <div class="request-card-header">

                <h5 class="fw-bold mb-1">
                    Request Information
                </h5>

                <p class="text-muted small mb-0">
                    Select a blood type and specify the required amount.
                </p>

            </div>

            <div class="request-card-body">

                <form action="{{ route('blood-requests.store') }}" method="POST">
                    @csrf

                    {{-- BLOOD TYPE --}}
                    <div class="mb-4">

                        <label class="form-label">
                            Blood Type
                        </label>

                        <p class="text-muted small mb-3">
                            Select the required blood type.
                        </p>

                        <div class="row g-3">

                            @foreach ($bloodTypes as $type)
                                <div class="col-6 col-md-3">

                                    <div class="blood-type-option">

                                        <input type="radio" name="blood_type"
                                            id="blood_{{ str_replace('+', 'plus', str_replace('-', 'minus', $type->Type)) }}"
                                            value="{{ $type->TypeID }}" data-available="{{ $type->available_units }}"
                                            required>

                                        <label class="blood-type-label"
                                            for="blood_{{ str_replace('+', 'plus', str_replace('-', 'minus', $type->Type)) }}">
                                            {{ $type->Type }}
                                        </label>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                    </div>

                    {{-- AMOUNT --}}

                    {{-- AMOUNT --}}
                    <div class="mb-4">

                        <label for="amount" class="form-label">
                            Required Amount
                        </label>

                        <div class="col-md-5 col-lg-4">

                            <div class="input-group">

                                <input type="number" name="amount" id="amount" class="form-control amount-input"
                                    placeholder="Enter units" min="1" step="1" required>

                                <span id="availableUnits" class="input-group-text bg-white border-0 fw-semibold"
                                    style="color: #B91C1C;">
                                    Available: -
                                </span>

                            </div>
                        </div>

                        <small class="text-muted mt-2 d-block">
                            Enter the total number of blood units required.
                        </small>

                    </div>

                    {{-- INFORMATION --}}
                    <div class="info-box mb-4">

                        <div class="d-flex align-items-start gap-3">

                            <div class="info-icon">
                                <i class="bi bi-info-circle"></i>
                            </div>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    Request Information
                                </h6>

                                <p class="text-muted small mb-0">
                                    The request date will be recorded automatically
                                    when you submit the request.
                                </p>
                            </div>

                        </div>

                    </div>

                    {{-- ACTION BUTTONS --}}
                    <div class="d-flex justify-content-end gap-3">

                        <a href="{{ route('home') }}" class="btn btn-cancel">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-submit">
                            <i class="bi bi-plus-circle"></i>
                            Submit Request
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

    <script>
        const bloodTypes = document.querySelectorAll('input[name="blood_type"]');
        const amountInput = document.getElementById('amount');
        const availableUnitsLabel = document.getElementById('availableUnits');

        bloodTypes.forEach(type => {
            type.addEventListener('change', function() {

                const availableUnits = this.dataset.available;

                amountInput.max = availableUnits;
                amountInput.value = '';

                availableUnitsLabel.textContent = `Available: ${availableUnits}`;
            });
        });
    </script>

</x-layouts.app>
