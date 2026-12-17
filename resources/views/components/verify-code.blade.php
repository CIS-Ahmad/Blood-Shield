 @props([
     'title' => 'Verify Your Identity',
     'message' => 'Enter the verification code sent to your email address.',
     'email' => '',
     'buttonText' => 'Verify & Continue',
     'modalId' => 'verifyCodeModal',
     'expiresIn' => 5,
     'action' => '#',
     'cancelAction' => null,
     'adminId' => null,
 ])

 <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label"
     aria-hidden="true">

     <div class="modal-dialog modal-dialog-centered modal-md">
         <div class="modal-content border-0 rounded-4 shadow">
             <div class="modal-body p-4">
                 <div class="text-center">
                     <div class="mb-3">
                         <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10"
                             style="width: 75px; height: 75px;">
                             <i class="bi bi-shield-lock-fill text-danger" style="font-size: 35px;"></i>
                         </div>
                     </div>

                     <h4 class="fw-bold text-danger mb-2" id="{{ $modalId }}Label">
                         {{ $title }}
                     </h4>

                     <p class="text-muted mb-2">
                         {{ $message }}
                     </p>

                     @if ($email)
                         <p class="fw-semibold text-dark mb-4">
                             {{ $email }}
                         </p>
                     @endif

                     <form method="POST" action="{{ $action }}">
                         @csrf

                         <input type="hidden" name="admin_id" value="{{ $adminId }}">

                         <div class="mb-3 text-start">
                             <label class="form-label fw-semibold">
                                 Verification Code
                             </label>

                             <input type="text" name="code" class="form-control form-control-lg text-center"
                                 placeholder="Enter 6-digit code" maxlength="6" inputmode="numeric"
                                 autocomplete="one-time-code" required>

                             @if ($errors->has('code'))
                                 <div class="alert alert-danger text-start mt-2">
                                     {{ $errors->first('code') }}
                                 </div>
                             @endif

                             @if (session('error'))
                                 <div class="alert alert-danger text-start mt-2">
                                     {{ session('error') }}
                                 </div>
                             @endif
                         </div>

                         <div class="d-flex gap-2">

                             <button type="submit" class="btn btn-danger w-50 rounded-3 py-2 fw-semibold">
                                 <i class="bi bi-check-circle me-1"></i>
                                 {{ $buttonText }}
                             </button>

                             <button type="submit" class="btn btn-secondary w-50 rounded-3 py-2 fw-semibold"
                                 form="cancelVerificationForm">
                                 Cancel
                             </button>

                         </div>

                         <p class="text-muted small mt-3 mb-0">
                             The code expires in {{ $expiresIn }} minutes.
                         </p>

                     </form>

                     <form id="cancelVerificationForm" method="POST"
                         action="{{ $cancelAction ?? route('admins.cancelDeletion') }}" class="d-none">
                         @csrf
                         <input type="hidden" name="admin_id" value="{{ $adminId }}">

                         <button type="submit" class="btn btn-secondary w-100 rounded-3 py-2 fw-semibold">
                             Cancel
                         </button>
                     </form>

                 </div>
             </div>
         </div>
     </div>
 </div>
