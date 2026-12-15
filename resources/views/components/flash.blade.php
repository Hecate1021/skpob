@php
    $flashStatus = session('status');
    $statusMessages = [
        'profile-updated' => 'Your profile details were saved.',
        'password-updated' => 'Your password was changed.',
        'verification-link-sent' => 'A new verification link was sent to your email.',
        'verified' => 'Your email address is now verified.',
    ];
    $successMessage = session('success') ?? ($statusMessages[$flashStatus] ?? null);
    $errorMessage = session('error') ?? (isset($errors) && $errors->any() ? $errors->first() : null);
    $isSuccess = (bool) $successMessage;
@endphp

@if ($successMessage || $errorMessage)
    <div id="app-flash" class="fixed inset-x-0 top-3 sm:top-6 z-[300] flex justify-center px-3 sm:px-6 print:hidden">
        <div id="app-flash-card" role="alert" aria-live="assertive"
            class="flash-enter w-full max-w-2xl flex items-start gap-3 sm:gap-4 rounded-2xl p-4 sm:p-5 shadow-2xl ring-1 ring-black/10
                {{ $isSuccess ? 'bg-emerald-600' : 'bg-red-600' }}">

            <div class="flex items-center justify-center w-11 h-11 sm:w-14 sm:h-14 rounded-full bg-white/20 text-white shrink-0">
                <i class="fas {{ $isSuccess ? 'fa-check-circle' : 'fa-exclamation-triangle' }} text-xl sm:text-3xl"></i>
            </div>

            <div class="min-w-0 flex-1 text-white pt-0.5">
                <p class="text-sm sm:text-base font-black uppercase tracking-wider">
                    {{ $isSuccess ? 'Success' : 'Please check' }}
                </p>
                <p class="mt-1 text-base sm:text-lg font-bold leading-snug break-words">
                    {{ $isSuccess ? $successMessage : $errorMessage }}
                </p>
            </div>

            <button type="button" onclick="dismissFlash()" aria-label="Close message"
                class="shrink-0 w-9 h-9 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <style>
        .flash-enter { animation: flashSlide .3s ease-out both; }
        @keyframes flashSlide {
            from { opacity: 0; transform: translateY(-16px) scale(.98); }
            to { opacity: 1; transform: none; }
        }
        #app-flash.is-hiding #app-flash-card { opacity: 0; transform: translateY(-12px); transition: opacity .35s ease, transform .35s ease; }
    </style>

    <script>
        function dismissFlash() {
            const wrap = document.getElementById('app-flash');
            if (!wrap) return;
            wrap.classList.add('is-hiding');
            setTimeout(function () { wrap.remove(); }, 350);
        }
        setTimeout(dismissFlash, 3000);
    </script>
@endif
