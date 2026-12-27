<?php

use Livewire\Component;
use App\Models\rsvp;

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

        $this->reset(['name', 'attendance', 'message']);
        $this->attendance = 'hadir';
        $this->loadWishes();

        session()->flash('success', 'Terima kasih, konfirmasi & doa restu Anda telah terkirim!');
    }
};
?>

<div
    class="relative w-full bg-[#fffcf2] text-[#590d22] py-16 px-6 flex flex-col items-center overflow-hidden max-w-md mx-auto">

    <!-- Ornamen Latar Belakang Halus Pojok Kiri Atas -->
    <div class="absolute rotate-180 -top-12 -right-12 w-40 scale-x-[-1] pointer-events-none opacity-20 z-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="" class="w-full h-auto object-contain">
    </div>

    <!-- ======================================================== -->
    <!-- SECTION HEADER: R.S.V.P & Guest Book                     -->
    <!-- ======================================================== -->
    <div class="text-center z-10 mb-10 flex flex-col items-center max-w-sm w-full select-none" x-data="{ show: false }"
        x-intersect.once="show = true">

        <!-- Kicker Subtitle -->
        <p class="text-[9px] font-poppins text-[#590d22]/60 uppercase tracking-[0.4em] font-light mb-1.5" x-show="show"
            x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0">
            R.S.V.P & Wishes
        </p>

        <!-- Judul Monumental -->
        <h2 class="text-[3.25rem] font-abigail text-[#590d22] leading-none tracking-tight drop-shadow-xs" x-show="show"
            x-transition:enter="transition ease-out duration-700 delay-150"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            Guest Book
        </h2>

        <!-- Teks Pengantar Romantis Singkat -->
        <p class="text-[10px] font-poppins text-[#590d22]/70 font-light tracking-wide max-w-xs mx-auto mt-2.5 italic px-2"
            x-show="show" x-transition:enter="transition ease-out duration-700 delay-300"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            "Kehadiran dan doa restu Anda merupakan kehormatan serta kebahagiaan yang tak ternilai bagi kami."
        </p>

    </div>

    <!-- ======================================================== -->
    <!-- FORM RSVP CARD                                          -->
    <!-- ======================================================== -->
    <div class="relative z-10 w-full max-w-sm bg-white/80 backdrop-blur-md border border-[#590d22]/15 rounded-3xl p-6 shadow-[0_12px_35px_-10px_rgba(89,13,34,0.08)] mb-12 select-none"
        x-data="{ show: false }" x-intersect.once="show = true">

        <div x-show="show" x-transition:enter="transition ease-out duration-800"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">

            @if (session()->has('success'))
                <div
                    class="mb-6 p-4 rounded-2xl bg-[#590d22]/10 border border-[#590d22]/20 text-[#590d22] text-center flex flex-col items-center gap-1.5 animate-fadeIn">
                    <span class="text-xs">✦</span>
                    <p class="font-poppins text-xs font-medium leading-relaxed">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            <form wire:submit.prevent="send" class="space-y-6">
                @csrf

                <!-- Nama Lengkap -->
                <div class="relative group">
                    <label
                        class="font-poppins text-[10px] font-medium tracking-[0.25em] uppercase text-[#590d22]/65 block mb-1 group-focus-within:text-[#590d22] transition-colors">
                        Nama Lengkap
                    </label>
                    <input type="text" wire:model="name"
                        class="w-full bg-transparent border-b border-[#590d22]/20 py-2.5 font-poppins text-xs text-[#590d22] focus:border-[#590d22] outline-hidden transition-all placeholder:text-[#590d22]/30"
                        placeholder="Tuliskan nama Anda...">
                    @error('name')
                        <span class="text-[9px] font-poppins text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Konfirmasi Kehadiran -->
                <div class="space-y-2">
                    <label
                        class="font-poppins text-[10px] font-medium tracking-[0.25em] uppercase text-[#590d22]/65 block">
                        Konfirmasi Kehadiran
                    </label>
                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <!-- Pilihan 1: Akan Hadir -->
                        <label class="cursor-pointer">
                            <input type="radio" wire:model="attendance" value="hadir" class="peer hidden">
                            <div
                                class="py-2.5 px-2 text-center border border-[#590d22]/20 rounded-xl text-[9px] font-poppins font-medium uppercase tracking-wider text-[#590d22]/70 peer-checked:bg-[#590d22] peer-checked:text-[#fffcf2] peer-checked:border-[#590d22] peer-checked:shadow-xs transition-all">
                                Hadir
                            </div>
                        </label>

                        <!-- Pilihan 2: Berhalangan -->
                        <label class="cursor-pointer">
                            <input type="radio" wire:model="attendance" value="berhalangan" class="peer hidden">
                            <div
                                class="py-2.5 px-2 text-center border border-[#590d22]/20 rounded-xl text-[9px] font-poppins font-medium uppercase tracking-wider text-[#590d22]/70 peer-checked:bg-[#590d22] peer-checked:text-[#fffcf2] peer-checked:border-[#590d22] peer-checked:shadow-xs transition-all">
                                Berhalangan
                            </div>
                        </label>

                        <!-- Pilihan 3: Ragu-ragu -->
                        <label class="cursor-pointer">
                            <input type="radio" wire:model="attendance" value="ragu-ragu" class="peer hidden">
                            <div
                                class="py-2.5 px-2 text-center border border-[#590d22]/20 rounded-xl text-[9px] font-poppins font-medium uppercase tracking-wider text-[#590d22]/70 peer-checked:bg-[#590d22] peer-checked:text-[#fffcf2] peer-checked:border-[#590d22] peer-checked:shadow-xs transition-all">
                                Ragu-ragu
                            </div>
                        </label>
                    </div>
                    @error('attendance')
                        <span class="text-[9px] font-poppins text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Pesan & Doa -->
                <div class="relative group">
                    <label
                        class="font-poppins text-[10px] font-medium tracking-[0.25em] uppercase text-[#590d22]/65 block mb-1 group-focus-within:text-[#590d22] transition-colors">
                        Pesan & Doa Restu
                    </label>
                    <textarea rows="3" wire:model="message"
                        class="w-full bg-transparent border border-[#590d22]/20 rounded-2xl p-3.5 font-poppins text-xs text-[#590d22] focus:border-[#590d22] outline-hidden transition-all resize-none placeholder:text-[#590d22]/30"
                        placeholder="Tuliskan ucapan dan doa tulus Anda..."></textarea>
                    @error('message')
                        <span class="text-[9px] font-poppins text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tombol Kirim -->
                <button type="submit" wire:loading.attr="disabled"
                    class="w-full bg-[#590d22] text-[#fffcf2] py-3.5 rounded-full font-poppins text-[10px] uppercase tracking-[0.3em] font-medium hover:bg-[#590d22]/90 active:scale-[0.98] transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50">
                    <span wire:loading.remove>Kirim Konfirmasi</span>
                    <span wire:loading>Mengirim...</span>
                    <svg wire:loading.remove class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>

            </form>

        </div>

    </div>

    <!-- ======================================================== -->
    <!-- WISHES & PRAYERS LIST (BUKU TAMU)                        -->
    <!-- ======================================================== -->
    <div class="relative z-10 w-full max-w-sm select-none" x-data="{ show: false }" x-intersect.once="show = true">

        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-200"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="space-y-6">

            <!-- Subheader Wishes -->
            <div class="flex items-center justify-between pb-3 border-b border-[#590d22]/15">
                <div class="flex items-center gap-2">
                    <h3 class="font-abigail text-2xl text-[#590d22] leading-none">
                        Wishes & Prayers
                    </h3>
                </div>
                <span class="text-[9px] font-poppins font-medium text-[#590d22]/60 uppercase tracking-widest">
                    {{ count($wishes) }} Pesan
                </span>
            </div>

            <!-- Scrollable Wishes Feed -->
            <div class="space-y-3.5 max-h-[500px] overflow-y-auto pr-1.5 custom-scrollbar">
                @forelse($wishes as $wish)
                    <div class="relative bg-white/70 backdrop-blur-xs border border-[#590d22]/10 rounded-2xl p-4 shadow-2xs flex flex-col gap-2"
                        wire:key="wish-{{ $wish->id }}">

                        <!-- Row Atas: Nama & Status Kehadiran -->
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex flex-col">
                                <h4 class="font-poppins font-semibold text-xs text-[#590d22] tracking-wide">
                                    {{ $wish->name }}
                                </h4>
                                <span class="text-[8px] font-poppins text-[#590d22]/45 tracking-tight mt-0.5">
                                    {{ $wish->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <!-- Tag Kehadiran -->
                            <span
                                class="text-[8px] font-poppins uppercase tracking-wider px-2.5 py-0.5 rounded-full font-medium {{ $wish->attendance === 'hadir' ? 'bg-[#590d22]/10 text-[#590d22]' : 'bg-gray-100 text-gray-500' }}">
                                @if ($wish->attendance === 'hadir')
                                    Hadir
                                @elseif($wish->attendance === 'berhalangan')
                                    Berhalangan
                                @else
                                    Ragu-ragu
                                @endif
                            </span>
                        </div>

                        <!-- Isi Ucapan -->
                        <p class="font-poppins text-xs text-[#590d22]/80 font-light leading-relaxed text-justify pt-1">
                            {{ $wish->message }}
                        </p>

                    </div>
                @empty
                    <div class="text-center py-10 bg-white/40 border border-[#590d22]/10 rounded-2xl p-6">
                        <p class="font-poppins text-xs text-[#590d22]/50 italic">
                            Belum ada ucapan. Jadilah yang pertama mengirimkan doa restu!
                        </p>
                    </div>
                @endforelse
            </div>

        </div>

    </div>

    <!-- Ornamen Latar Belakang Halus Pojok Kiri Bawah -->
    <div class="absolute -bottom-12 -left-12 w-40 scale-x-[-1] pointer-events-none opacity-20 z-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt=""
            class="w-full h-auto object-contain">
    </div>

</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 3px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(89, 13, 34, 0.15);
        border-radius: 9999px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(89, 13, 34, 0.3);
    }
</style>
