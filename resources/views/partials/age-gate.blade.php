{{-- Age gate: shows a full-screen entry modal until the user confirms they are 18+. --}}
{{-- Stored in localStorage as `muratina_age_verified`; clears on browser data clear.   --}}
@php $gateId = 'age-gate-' . uniqid(); @endphp
<div id="{{ $gateId }}" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/70 backdrop-blur-sm" data-age-gate>
    <div role="dialog" aria-modal="true" aria-labelledby="{{ $gateId }}-title" class="relative w-full h-full md:h-auto md:max-w-md md:rounded-2xl bg-white md:shadow-2xl flex flex-col items-center justify-center p-8 text-center">

        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-muratina-100 text-muratina-700 mb-5">
            <i class="bx bx-shield-quarter text-5xl"></i>
        </div>

        <h2 id="{{ $gateId }}-title" class="font-display text-3xl text-muratina-900 mb-2">Are you 18 or older?</h2>
        <p class="heading-script text-lg italic mb-6">Please verify your age to enter {{ config('muratina.brand.name') }}.</p>

        <div class="grid gap-3 w-full max-w-xs">
            <button type="button" data-age-confirm class="btn-primary">
                <i class="bx bx-check-circle text-xl"></i>
                Yes, I'm 18 or older
            </button>
            <button type="button" data-age-decline class="btn-outline">
                <i class="bx bx-x-circle text-xl"></i>
                I'm under 18
            </button>
        </div>

        <p class="text-xs text-muratina-600 mt-6 leading-relaxed max-w-xs">
            By entering, you confirm you are of legal drinking age in Kenya. Please drink responsibly.
        </p>

        {{-- Decline overlay --}}
        <div data-age-declined class="hidden absolute inset-0 bg-white rounded-2xl flex-col items-center justify-center p-8 text-center">
            <i class="bx bx-no-entry text-6xl text-red-600 mb-4"></i>
            <h3 class="font-display text-2xl mb-3">Sorry, you must be 18+</h3>
            <p class="text-sm text-muratina-800/80">
                You must be of legal drinking age to enter this site. Come back when you're 18 or older.
            </p>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
    (function () {
        const KEY = 'muratina_age_verified';
        try {
            if (localStorage.getItem(KEY) === '1') return;
        } catch (e) { /* private mode etc. — still show the gate */ }

        document.addEventListener('DOMContentLoaded', function () {
            const gate = document.querySelector('[data-age-gate]');
            if (!gate) return;
            gate.classList.remove('hidden');
            gate.classList.add('flex');

            gate.querySelector('[data-age-confirm]')?.addEventListener('click', function () {
                try { localStorage.setItem(KEY, '1'); } catch (e) {}
                gate.classList.add('hidden');
                gate.classList.remove('flex');
            });

            const decline = gate.querySelector('[data-age-decline]');
            const declined = gate.querySelector('[data-age-declined]');
            decline?.addEventListener('click', function () {
                declined.classList.remove('hidden');
                declined.classList.add('flex');
            });
        });
    })();
</script>
@endpush
@endonce
