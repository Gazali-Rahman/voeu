<?php

use Livewire\Component;

new class extends Component {
    public $invitation;

    public function mount($invitation)
    {
        $this->invitation = $invitation;
    }
};
?>

<section class="relative w-full bg-[#fbf7f5] text-[#3f2b33] font-poppins py-16 px-7 overflow-hidden">

    <!-- Siluet Pohon Sakura Halus -->
    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute top-[22%] -left-24 w-[65%] -scale-x-100 opacity-[0.06] mix-blend-multiply pointer-events-none select-none z-0">
    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute -bottom-8 -right-24 w-[65%] opacity-[0.06] mix-blend-multiply pointer-events-none select-none z-0">

    <!-- 1. SECTION EDITORIAL HEADER -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 mb-12">
        <div x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="flex items-center gap-3 mb-7 select-none">
            <span class="text-[0.55rem] font-semibold tracking-[0.38em] uppercase text-[#b84a66] shrink-0">
                02 — Couple
            </span>
            <span class="h-px flex-1 bg-[#3f2b33]/15"></span>
            <span class="text-[0.54rem] font-medium tracking-[0.3em] uppercase text-[#3f2b33]/45 shrink-0">
                Bride &amp; Groom
            </span>
        </div>

        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-150"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="text-left">
            <h2 class="font-abigail text-[2.85rem] leading-[0.92] text-[#3f2b33] tracking-tight select-none">
                Bride <span class="text-[#b84a66] text-[0.85em]">&amp;</span> Groom
            </h2>
        </div>
    </div>

    <!-- 2. THE GROOM BLOCK -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 w-full flex flex-col items-start">

        <!-- Portrait Row -->
        <div x-show="show" x-transition:enter="transition ease-out duration-900"
            x-transition:enter-start="opacity-0 translate-x-6" x-transition:enter-end="opacity-100 translate-x-0"
            class="w-full flex items-center justify-end gap-4">

            <!-- Left Vertical Japanese Label -->
            <div class="flex flex-col items-center gap-2.5 select-none shrink-0">
                <span class="w-px h-8 bg-[#b84a66]/35"></span>
                <span
                    class="[writing-mode:vertical-rl] rotate-180 text-[0.52rem] font-semibold tracking-[0.38em] uppercase text-[#b84a66]/80">
                    The Groom
                </span>
            </div>

            <!-- Right Arch Portrait Frame -->
            <div class="relative w-[68%] max-w-[235px] aspect-[3/4] shrink-0">
                <img src="{{ asset('assets/png/sakura-whisper/ranting.png') }}" alt=""
                    class="absolute -top-8 -left-20 w-36  rotate-90 opacity-85 pointer-events-none select-none z-0">
                <div
                    class="absolute -inset-2 z-10 rounded-t-full rounded-b-[24px] border border-[#b84a66]/25 pointer-events-none">
                </div>
                <div
                    class="relative z-10 w-full h-full rounded-t-full rounded-b-[18px] overflow-hidden shadow-[0_14px_34px_rgba(63,43,51,0.12)] bg-gradient-to-b from-[#f4cfd6] via-[#eee4e6] to-[#d5e2e7]">
                    <img src="{{ $invitation->getPhoto('groom') }}" alt=""
                        class="w-full h-full object-cover object-center">
                </div>
            </div>
        </div>

        <!-- Overlapping Nickname -->
        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-200"
            x-transition:enter-start="opacity-0 -translate-x-4" x-transition:enter-end="opacity-100 translate-x-0"
            class="-mt-8 relative z-20 text-left pl-1 select-none">
            <h3
                class="font-abigail text-[3.1rem] sm:text-[3.4rem] leading-[0.88] text-[#3f2b33] drop-shadow-[0_2px_10px_rgba(251,247,245,0.9)]">
                {{ $invitation->content['nama_pria'] ?? '' }}
            </h3>
        </div>

        <!-- Bio & Parents -->
        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-300"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
            class="mt-4 pl-4 border-l border-[#b84a66]/35 text-left max-w-[295px]">
            <p class="text-[0.72rem] font-semibold tracking-[0.16em] uppercase text-[#3f2b33] mb-2">
                {{ $invitation->content['nama_pria_lengkap'] ?? '' }}
            </p>
            <p class="text-[0.58rem] font-medium tracking-[0.22em] uppercase text-[#b84a66]/80 mb-0.5">
                {{ $invitation->content['label_ortu_pria'] ?? 'Putra Dari' }}
            </p>
            <p class="text-[0.74rem] font-light text-[#3f2b33]/80 leading-relaxed">
                <span class="font-medium text-[#3f2b33]">Bpk. {{ $invitation->content['ayah_pria'] ?? '' }}</span><br>
                &amp; <span class="font-medium text-[#3f2b33]">Ibu {{ $invitation->content['ibu_pria'] ?? '' }}</span>
            </p>

            @if (!empty($invitation->content['instagram_pria']))
                <div class="mt-3">
                    <a href="https://instagram.com/{{ ltrim($invitation->content['instagram_pria'], '@') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-[#b84a66]/30 bg-white/70 hover:bg-[#3f2b33] hover:text-[#fbf7f5] hover:border-[#3f2b33] text-[#3f2b33] text-[0.65rem] font-medium tracking-wide transition-all duration-300">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.566.683.748 1.15.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ \Illuminate\Support\Str::startsWith($invitation->content['instagram_pria'], '@') ? $invitation->content['instagram_pria'] : '@' . $invitation->content['instagram_pria'] }}</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- 3. EDITORIAL INTERLUDE DIVIDER -->
    <div x-data="{ show: false }" x-intersect.once="show = true"
        class="relative z-10 my-14 flex items-center justify-center gap-4 w-full select-none">
        <span x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 scale-x-0" x-transition:enter-end="opacity-100 scale-x-100"
            class="h-px flex-1 bg-gradient-to-r from-transparent to-[#b84a66]/35 origin-right"></span>
        <span x-show="show" x-transition:enter="transition ease-out duration-700 delay-150"
            x-transition:enter-start="opacity-0 scale-75" x-transition:enter-end="opacity-100 scale-100"
            class="font-abigail text-4xl text-[#b84a66]/80 leading-none">
            &amp;
        </span>
        <span x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 scale-x-0" x-transition:enter-end="opacity-100 scale-x-100"
            class="h-px flex-1 bg-gradient-to-l from-transparent to-[#b84a66]/35 origin-left"></span>
    </div>

    <!-- 4. THE BRIDE BLOCK -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 w-full flex flex-col items-end">

        <!-- Portrait Row -->
        <div x-show="show" x-transition:enter="transition ease-out duration-900"
            x-transition:enter-start="opacity-0 -translate-x-6" x-transition:enter-end="opacity-100 translate-x-0"
            class="w-full flex items-center justify-start gap-4">

            <!-- Left Arch Portrait Frame -->
            <div class="relative w-[68%] max-w-[235px] aspect-[3/4] shrink-0">
                <img src="{{ asset('assets/png/sakura-whisper/ranting.png') }}" alt=""
                    class="absolute -top-8 -right-20 w-36 -scale-x-100 -rotate-90 opacity-85 pointer-events-none select-none z-0">
                <div
                    class="absolute -inset-2 z-10 rounded-t-full rounded-b-[24px] border border-[#b84a66]/25 pointer-events-none">
                </div>
                <div
                    class="relative z-10 w-full h-full rounded-t-full rounded-b-[18px] overflow-hidden shadow-[0_14px_34px_rgba(63,43,51,0.12)] bg-gradient-to-b from-[#f4cfd6] via-[#eee4e6] to-[#d5e2e7]">
                    <img src="{{ $invitation->getPhoto('bride') }}" alt=""
                        class="w-full h-full object-cover object-center">
                </div>
            </div>

            <!-- Right Vertical Japanese Label -->
            <div class="flex flex-col items-center gap-2.5 select-none shrink-0">
                <span
                    class="[writing-mode:vertical-rl] text-[0.52rem] font-semibold tracking-[0.38em] uppercase text-[#b84a66]/80">
                    The Bride
                </span>
                <span class="w-px h-8 bg-[#b84a66]/35"></span>
            </div>
        </div>

        <!-- Overlapping Nickname -->
        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-200"
            x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0"
            class="-mt-8 relative z-20 text-right pr-1 select-none">
            <h3
                class="font-abigail text-[3.1rem] sm:text-[3.4rem] leading-[0.88] text-[#3f2b33] drop-shadow-[0_2px_10px_rgba(251,247,245,0.9)]">
                {{ $invitation->content['nama_wanita'] ?? '' }}
            </h3>
        </div>

        <!-- Bio & Parents -->
        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-300"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
            class="mt-4 pr-4 border-r border-[#b84a66]/35 text-right max-w-[295px] ml-auto">
            <p class="text-[0.72rem] font-semibold tracking-[0.16em] uppercase text-[#3f2b33] mb-2">
                {{ $invitation->content['nama_wanita_lengkap'] ?? '' }}
            </p>
            <p class="text-[0.58rem] font-medium tracking-[0.22em] uppercase text-[#b84a66]/80 mb-0.5">
                {{ $invitation->content['label_ortu_wanita'] ?? 'Putri Dari' }}
            </p>
            <p class="text-[0.74rem] font-light text-[#3f2b33]/80 leading-relaxed">
                <span class="font-medium text-[#3f2b33]">Bpk.
                    {{ $invitation->content['ayah_wanita'] ?? '' }}</span><br>
                &amp; <span class="font-medium text-[#3f2b33]">Ibu
                    {{ $invitation->content['ibu_wanita'] ?? '' }}</span>
            </p>

            @if (!empty($invitation->content['instagram_wanita']))
                <div class="mt-3 flex justify-end">
                    <a href="https://instagram.com/{{ ltrim($invitation->content['instagram_wanita'], '@') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-[#b84a66]/30 bg-white/70 hover:bg-[#3f2b33] hover:text-[#fbf7f5] hover:border-[#3f2b33] text-[#3f2b33] text-[0.65rem] font-medium tracking-wide transition-all duration-300">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.566.683.748 1.15.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ \Illuminate\Support\Str::startsWith($invitation->content['instagram_wanita'], '@') ? $invitation->content['instagram_wanita'] : '@' . $invitation->content['instagram_wanita'] }}</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

</section>
