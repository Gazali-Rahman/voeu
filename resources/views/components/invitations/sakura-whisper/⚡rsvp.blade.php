<?php

use App\Models\rsvp;
use Livewire\Component;

new class extends Component {
    public $invitation;
    public $name = '';
    public $attendance = 'hadir';
    public $message = '';
    public $wishes = [];

    public function mount($invitation = null)
    {
        $this->invitation = $invitation;
        $this->loadWishes();
    }

    public function loadWishes()
    {
        if ($this->invitation && isset($this->invitation->id)) {
            $this->wishes = rsvp::where('invitation_id', $this->invitation->id)->latest()->get();
        }
    }

    public function send()
    {
        $this->validate([
            'name' => 'required|min:3',
            'attendance' => 'required|in:hadir,berhalangan,ragu-ragu',
            'message' => 'required|min:5',
        ]);

        $cleanName = \App\Helpers\WordFilter::clean($this->name);
        $cleanMessage = \App\Helpers\WordFilter::clean($this->message);

        rsvp::create([
            'invitation_id' => $this->invitation->id,
            'name' => $cleanName,
            'attendance' => $this->attendance,
            'message' => $cleanMessage,
        ]);

        $this->reset(['name', 'message']);
        $this->attendance = 'hadir';
        $this->loadWishes();

        session()->flash('success', 'Terima kasih, konfirmasi & doa restu Anda telah terkirim!');
    }
};
?>

<section class="relative w-full bg-[#fbf7f5] text-[#3f2b33] font-poppins py-16 px-7 overflow-hidden">

    <!-- Siluet Pohon Sakura Halus -->
    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute top-6 -right-24 w-[60%] opacity-[0.06] mix-blend-multiply pointer-events-none select-none z-0">
    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute -bottom-8 -left-24 w-[60%] -scale-x-100 opacity-[0.06] mix-blend-multiply pointer-events-none select-none z-0">

    <!-- 1. SECTION EDITORIAL HEADER -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 mb-10">
        <div x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="flex items-center gap-3 mb-7 select-none">
            <span class="text-[0.55rem] font-semibold tracking-[0.38em] uppercase text-[#b84a66] shrink-0">
                06 — R.S.V.P
            </span>
            <span class="h-px flex-1 bg-[#3f2b33]/15"></span>
            <span class="text-[0.54rem] font-medium tracking-[0.3em] uppercase text-[#3f2b33]/45 shrink-0">
                Guest Book
            </span>
        </div>

        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-150"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="text-left">
            <h2 class="font-abigail text-[2.85rem] leading-[0.92] text-[#3f2b33] tracking-tight select-none">
                RSVP <span class="text-[#b84a66] text-[0.85em]">&amp;</span> Wishes
            </h2>
            <p class="text-[0.72rem] font-light italic text-[#3f2b33]/65 mt-2 leading-relaxed">
                Kehadiran dan doa restu Anda merupakan kehormatan serta kebahagiaan yang tak ternilai bagi kami.
            </p>
        </div>
    </div>

    <!-- 2. EDITORIAL FORM CARD -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 w-full mb-12">
        <div x-show="show" x-transition:enter="transition ease-out duration-800"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="relative w-full">

            <!-- Offset Hairline Frame -->
            <div class="absolute -inset-2 rounded-[28px] border border-[#b84a66]/25 pointer-events-none"></div>

            <!-- Deep-Plum Yozakura Card -->
            <div
                class="relative overflow-hidden bg-[#3f2b33] text-[#fbf7f5] rounded-3xl p-6 shadow-[0_20px_50px_-15px_rgba(63,43,51,0.35)]">

                <!-- Atmospheric Ambient Glows -->
                <span class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-[#e98ba4]/18 blur-2xl pointer-events-none z-0"></span>
                <span class="absolute -bottom-12 -left-12 w-40 h-40 rounded-full bg-[#b84a66]/20 blur-2xl pointer-events-none z-0"></span>

                <!-- Ornamen Lentera Menggantung dari Tepian Atas Card -->
                <div class="absolute -top-1 right-3 w-16 pointer-events-none select-none z-0 sakura-rsvp-lentera-wrap">
                    <span class="sakura-rsvp-lentera-aura absolute top-[43%] left-[16%] w-[68%] h-[42%] rounded-full blur-sm"></span>
                    <img src="{{ asset('assets/png/sakura-whisper/lentera.png') }}" alt=""
                        class="relative z-10 w-full h-auto opacity-95 sakura-rsvp-lentera-img">
                    <span class="sakura-rsvp-lentera-core absolute top-[50%] left-[35%] w-[28%] h-[22%] rounded-full blur-[4px] z-20 mix-blend-screen"></span>
                    <span class="sakura-rsvp-lentera-sparkle absolute top-[48%] left-[16%] w-1 h-1 z-20"
                        style="animation-duration: 2.5s; animation-delay: 0s;"></span>
                    <span class="sakura-rsvp-lentera-sparkle absolute top-[64%] right-[14%] w-1 h-1 z-20"
                        style="animation-duration: 3.1s; animation-delay: -1.1s;"></span>
                </div>

                @if (session()->has('success'))
                    <div
                        class="relative z-10 mb-5 p-3.5 rounded-xl bg-white/10 border border-[#fbd5de]/30 text-[#fbd5de] text-center text-xs leading-relaxed">
                        {{ session('success') }}
                    </div>
                @endif

                <form wire:submit.prevent="send" class="relative z-10 space-y-5">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div class="pr-16">
                        <label
                            class="block text-[0.58rem] font-semibold tracking-[0.28em] uppercase text-[#e98ba4] mb-1">
                            Nama Lengkap
                        </label>
                        <input type="text" wire:model="name" placeholder="Tuliskan nama Anda..."
                            class="w-full bg-transparent border-b border-[#fbf7f5]/25 focus:border-[#fbd5de] py-2 text-xs text-[#fbf7f5] placeholder:text-[#fbf7f5]/35 focus:outline-none transition-colors">
                        @error('name')
                            <span class="block text-[0.65rem] text-[#fbd5de] mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Konfirmasi Kehadiran -->
                    <div>
                        <label
                            class="block text-[0.58rem] font-semibold tracking-[0.28em] uppercase text-[#e98ba4] mb-2">
                            Konfirmasi Kehadiran
                        </label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="attendance" value="hadir" class="peer sr-only">
                                <div
                                    class="w-full py-2.5 px-1 text-center rounded-xl border border-[#fbf7f5]/20 bg-white/5 text-[0.62rem] font-medium uppercase tracking-wider text-[#fbf7f5]/75 peer-checked:bg-[#fbf7f5] peer-checked:text-[#3f2b33] peer-checked:border-[#fbf7f5] transition-all">
                                    Hadir
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" wire:model="attendance" value="ragu-ragu" class="peer sr-only">
                                <div
                                    class="w-full py-2.5 px-1 text-center rounded-xl border border-[#fbf7f5]/20 bg-white/5 text-[0.62rem] font-medium uppercase tracking-wider text-[#fbf7f5]/75 peer-checked:bg-[#fbf7f5] peer-checked:text-[#3f2b33] peer-checked:border-[#fbf7f5] transition-all">
                                    Ragu
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" wire:model="attendance" value="berhalangan" class="peer sr-only">
                                <div
                                    class="w-full py-2.5 px-1 text-center rounded-xl border border-[#fbf7f5]/20 bg-white/5 text-[0.62rem] font-medium uppercase tracking-wider text-[#fbf7f5]/75 peer-checked:bg-[#fbf7f5] peer-checked:text-[#3f2b33] peer-checked:border-[#fbf7f5] transition-all">
                                    Absen
                                </div>
                            </label>
                        </div>
                        @error('attendance')
                            <span class="block text-[0.65rem] text-[#fbd5de] mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Pesan & Doa Restu -->
                    <div>
                        <label
                            class="block text-[0.58rem] font-semibold tracking-[0.28em] uppercase text-[#e98ba4] mb-1.5">
                            Pesan &amp; Doa Restu
                        </label>
                        <textarea rows="3" wire:model="message" placeholder="Tuliskan ucapan dan doa terbaik Anda..."
                            class="w-full border border-[#fbf7f5]/20 rounded-xl p-3 bg-white/5 focus:bg-white/10 focus:border-[#fbd5de] text-xs text-[#fbf7f5] placeholder:text-[#fbf7f5]/35 focus:outline-none transition-all resize-none"></textarea>
                        @error('message')
                            <span class="block text-[0.65rem] text-[#fbd5de] mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tombol Kirim -->
                    <button type="submit" wire:loading.attr="disabled" wire:target="send"
                        class="w-full rounded-full bg-[#fbf7f5] text-[#3f2b33] py-3.5 px-6 text-[0.75rem] font-semibold tracking-[0.2em] uppercase hover:bg-[#fbd5de] active:scale-[0.98] transition-all shadow-[0_8px_20px_rgba(0,0,0,0.2)] flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50">
                        <span wire:loading.remove wire:target="send">Kirim Ucapan</span>
                        <svg wire:loading wire:target="send" class="animate-spin h-4 w-4 text-[#3f2b33]"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <span wire:loading wire:target="send">Mengirim...</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- 3. GUESTBOOK WISHES FEED -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 w-full">
        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-150"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">

            <!-- Subheader -->
            <div class="flex items-baseline justify-between pb-3 border-b border-[#3f2b33]/15 mb-5 select-none">
                <h3 class="font-abigail text-2xl leading-none text-[#3f2b33]">
                    Wishes &amp; Prayers
                </h3>
                <span class="text-[0.58rem] font-medium tracking-[0.25em] uppercase text-[#b84a66]">
                    {{ count($wishes) }} Ucapan
                </span>
            </div>

            <!-- Scrollable Wishes List -->
            <div class="space-y-3.5 max-h-[420px] overflow-y-auto pr-1.5 sakura-rsvp-scroll">
                @forelse($wishes as $wish)
                    <div wire:key="wish-{{ $wish->id }}"
                        class="bg-white/65 border border-[#b84a66]/12 rounded-2xl p-4 shadow-2xs flex flex-col gap-2.5">

                        <div class="flex items-start justify-between gap-2">
                            <div class="flex flex-col">
                                <h4 class="text-xs font-semibold text-[#3f2b33] tracking-wide">
                                    {{ $wish->name }}
                                </h4>
                                <span class="text-[0.6rem] text-[#3f2b33]/45 mt-0.5">
                                    {{ $wish->created_at ? $wish->created_at->diffForHumans() : 'Baru saja' }}
                                </span>
                            </div>

                            <span
                                class="text-[0.55rem] font-medium uppercase tracking-wider px-2.5 py-0.5 rounded-full shrink-0 {{ $wish->attendance === 'hadir' ? 'bg-[#b84a66]/12 text-[#b84a66]' : 'bg-[#3f2b33]/8 text-[#3f2b33]/65' }}">
                                @if ($wish->attendance === 'hadir')
                                    Hadir
                                @elseif($wish->attendance === 'ragu-ragu')
                                    Ragu
                                @else
                                    Berhalangan
                                @endif
                            </span>
                        </div>

                        <p class="border-l border-[#b84a66]/25 pl-3 text-[0.74rem] font-light text-[#3f2b33]/80 leading-relaxed">
                            {{ $wish->message }}
                        </p>
                    </div>
                @empty
                    <div class="bg-white/50 border border-[#b84a66]/12 rounded-2xl py-8 px-5 text-center">
                        <p class="text-xs font-light italic text-[#3f2b33]/55">
                            Belum ada ucapan. Jadilah yang pertama memberikan doa restu!
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        .sakura-rsvp-scroll::-webkit-scrollbar {
            width: 3px;
        }

        .sakura-rsvp-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .sakura-rsvp-scroll::-webkit-scrollbar-thumb {
            background: rgba(184, 74, 102, 0.25);
            border-radius: 9999px;
        }

        .sakura-rsvp-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(184, 74, 102, 0.45);
        }

        .sakura-rsvp-lentera-wrap {
            transform-origin: 49% 0%;
            animation: sakura-rsvp-lentera-sway 6.5s ease-in-out infinite;
        }

        .sakura-rsvp-lentera-aura {
            background: radial-gradient(circle, rgba(255, 232, 204, 0.9) 0%, rgba(255, 168, 198, 0.52) 48%, rgba(255, 168, 198, 0) 76%);
            animation: sakura-rsvp-lentera-flicker 3.6s ease-in-out infinite;
        }

        .sakura-rsvp-lentera-core {
            background: radial-gradient(circle, rgba(255, 252, 235, 0.95) 0%, rgba(255, 204, 218, 0.5) 55%, transparent 80%);
            animation: sakura-rsvp-lentera-core-flicker 2.4s ease-in-out infinite;
        }

        .sakura-rsvp-lentera-img {
            animation: sakura-rsvp-lentera-glow 3.6s ease-in-out infinite;
        }

        .sakura-rsvp-lentera-sparkle {
            border-radius: 9999px;
            background: #fff9eb;
            box-shadow: 0 0 6px 2px rgba(255, 196, 214, 0.9), 0 0 10px 2px rgba(255, 224, 186, 0.6);
            animation: sakura-rsvp-sparkle ease-in-out infinite;
        }

        @keyframes sakura-rsvp-lentera-sway {
            0%,
            100% {
                transform: rotate(-1.4deg);
            }

            50% {
                transform: rotate(1.4deg);
            }
        }

        @keyframes sakura-rsvp-lentera-flicker {
            0% {
                opacity: 0.68;
                transform: scale(0.95);
            }

            20% {
                opacity: 0.95;
                transform: scale(1.07);
            }

            40% {
                opacity: 0.55;
                transform: scale(0.92);
            }

            60% {
                opacity: 1;
                transform: scale(1.1);
            }

            80% {
                opacity: 0.58;
                transform: scale(0.94);
            }

            100% {
                opacity: 0.68;
                transform: scale(0.95);
            }
        }

        @keyframes sakura-rsvp-lentera-core-flicker {
            0% {
                opacity: 0.55;
                transform: scale(0.9);
            }

            25% {
                opacity: 1;
                transform: scale(1.1);
            }

            50% {
                opacity: 0.45;
                transform: scale(0.88);
            }

            75% {
                opacity: 0.92;
                transform: scale(1.12);
            }

            100% {
                opacity: 0.55;
                transform: scale(0.9);
            }
        }

        @keyframes sakura-rsvp-lentera-glow {
            0%,
            100% {
                filter: drop-shadow(0 0 6px rgba(255, 185, 205, 0.42));
            }

            45% {
                filter: drop-shadow(0 0 12px rgba(255, 212, 185, 0.8));
            }
        }

        @keyframes sakura-rsvp-sparkle {
            0%,
            100% {
                opacity: 0.15;
                transform: scale(0.5);
            }

            45% {
                opacity: 1;
                transform: scale(1.2);
            }

            70% {
                opacity: 0.35;
                transform: scale(0.75);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sakura-rsvp-lentera-wrap,
            .sakura-rsvp-lentera-aura,
            .sakura-rsvp-lentera-core,
            .sakura-rsvp-lentera-img,
            .sakura-rsvp-lentera-sparkle {
                animation: none;
            }
        }
    </style>

</section>
