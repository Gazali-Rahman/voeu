<?php

use Livewire\Component;

new class extends Component {
    public $invitation;
    public $stories = [];

    public function mount($invitation = null)
    {
        $this->invitation = $invitation;
        $this->stories = collect($this->invitation->content['love_stories'] ?? [])->toArray();
    }
};
?>

<section class="relative w-full bg-[#fbf7f5] text-[#3f2b33] font-poppins py-16 px-7 overflow-hidden">

    <!-- Siluet Pohon Sakura Halus (Tengah Kanan) -->
    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute top-[30%] -right-24 w-[62%] opacity-[0.06] mix-blend-multiply pointer-events-none select-none z-0">

    <!-- Aksen Ranting Sakura Halus (Pojok Kiri Bawah) -->
    <img src="{{ asset('assets/png/sakura-whisper/ranting.png') }}" alt=""
        class="absolute -bottom-8 -left-12 w-32 opacity-45 rotate-12 pointer-events-none select-none z-0">

    <!-- 1. SECTION EDITORIAL HEADER -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 mb-14">
        <div x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="flex items-center gap-3 mb-7 select-none">
            <span class="text-[0.55rem] font-semibold tracking-[0.38em] uppercase text-[#b84a66] shrink-0">
                05 — Story
            </span>
            <span class="h-px flex-1 bg-[#3f2b33]/15"></span>
            <span class="text-[0.54rem] font-medium tracking-[0.3em] uppercase text-[#3f2b33]/45 shrink-0">
                Our Journey
            </span>
        </div>

        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-150"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="text-left">
            <h2 class="font-abigail text-[2.85rem] leading-[0.92] text-[#3f2b33] tracking-tight select-none">
                Love <span class="text-[#b84a66]">Story</span>
            </h2>
        </div>
    </div>

    <!-- 2. ALTERNATING ASYMMETRIC EDITORIAL CHAPTERS -->
    @if (count($stories) > 0)
        <div class="relative z-10 flex flex-col space-y-16">
            @foreach ($stories as $index => $story)
                @php
                    $chapterNum = sprintf('%02d', $index + 1);
                    $year = $story['year'] ?? ($story['tahun'] ?? '');
                    $title = $story['title'] ?? ($story['judul'] ?? 'Our Story');
                    $storyText = $story['story'] ?? ($story['description'] ?? '');
                    $isLeft = $index % 2 === 0;
                @endphp

                <div x-data="{ show: false }" x-intersect.once="show = true" class="relative w-full">
                    @if ($isLeft)
                        <!-- Left Chapter -->
                        <div x-show="show" x-transition:enter="transition ease-out duration-800"
                            x-transition:enter-start="opacity-0 -translate-x-5"
                            x-transition:enter-end="opacity-100 translate-x-0"
                            class="relative flex flex-col items-start text-left">

                            @if (!empty($year))
                                <span
                                    class="absolute -top-8 -left-1 font-abigail text-[6.5rem] leading-none text-[#e98ba4]/18 select-none pointer-events-none z-0">
                                    {{ $year }}
                                </span>
                            @endif

                            <div class="relative z-10 flex items-baseline gap-2.5 mb-2 select-none">
                                <span class="text-[0.55rem] font-semibold tracking-[0.35em] uppercase text-[#b84a66]">
                                    Chapter {{ $chapterNum }}
                                </span>
                                @if (!empty($year))
                                    <span class="text-[#3f2b33]/30 text-xs">·</span>
                                    <span class="font-abigail text-2xl leading-none text-[#3f2b33]">
                                        {{ $year }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="relative z-10 font-abigail text-[1.9rem] leading-[1.05] text-[#3f2b33] mb-3">
                                {{ $title }}
                            </h3>

                            <div class="relative z-10 pl-4 border-l border-[#b84a66]/35 max-w-[310px]">
                                <p class="text-[0.75rem] font-light leading-[1.85] text-[#3f2b33]/80">
                                    {{ $storyText }}
                                </p>
                            </div>
                        </div>
                    @else
                        <!-- Right Chapter (Mirrored) -->
                        <div x-show="show" x-transition:enter="transition ease-out duration-800"
                            x-transition:enter-start="opacity-0 translate-x-5"
                            x-transition:enter-end="opacity-100 translate-x-0"
                            class="relative flex flex-col items-end text-right ml-auto">

                            @if (!empty($year))
                                <span
                                    class="absolute -top-8 -right-1 font-abigail text-[6.5rem] leading-none text-[#e98ba4]/18 select-none pointer-events-none z-0">
                                    {{ $year }}
                                </span>
                            @endif

                            <div class="relative z-10 flex items-baseline justify-end gap-2.5 mb-2 select-none">
                                @if (!empty($year))
                                    <span class="font-abigail text-2xl leading-none text-[#3f2b33]">
                                        {{ $year }}
                                    </span>
                                    <span class="text-[#3f2b33]/30 text-xs">·</span>
                                @endif
                                <span class="text-[0.55rem] font-semibold tracking-[0.35em] uppercase text-[#b84a66]">
                                    Chapter {{ $chapterNum }}
                                </span>
                            </div>

                            <h3 class="relative z-10 font-abigail text-[1.9rem] leading-[1.05] text-[#3f2b33] mb-3">
                                {{ $title }}
                            </h3>

                            <div class="relative z-10 pr-4 border-r border-[#b84a66]/35 max-w-[310px] text-right ml-auto">
                                <p class="text-[0.75rem] font-light leading-[1.85] text-[#3f2b33]/80">
                                    {{ $storyText }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Closing Editorial Signature Rule -->
        <div x-data="{ show: false }" x-intersect.once="show = true"
            class="relative z-10 mt-14 pt-4 border-t border-[#3f2b33]/12 flex items-baseline justify-between select-none">
            <span x-show="show" x-transition:enter="transition ease-out duration-700"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                class="text-[0.52rem] font-medium tracking-[0.34em] uppercase text-[#3f2b33]/45">
                And The Story Continues
            </span>
            <span x-show="show" x-transition:enter="transition ease-out duration-700 delay-150"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                class="font-abigail text-2xl leading-none text-[#b84a66]">
                Forever
            </span>
        </div>
    @else
        <!-- Empty Fallback -->
        <div class="relative z-10 pl-4 border-l border-[#b84a66]/35">
            <p class="text-[0.75rem] font-light italic text-[#3f2b33]/65">
                Kisah cinta kami akan segera dibagikan di sini.
            </p>
        </div>
    @endif

</section>
