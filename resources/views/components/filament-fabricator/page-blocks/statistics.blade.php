@aware(['page'])



<section id="section-statistics" class="py-12 lg:py-16"
    @if ($bgcolor) style="background-color: {{ $bgcolor }}" @endif>
    <style type="text/css">
        @keyframes counter {
            from {
                --num-student: 0;
                --num-delivered: 0;
                --num-ongoing: 0;
                --num-rate: 0;
            }

            to {
                --num-student: {{ $studentsvalue }};
                --num-delivered: {{ $deliveredvalue }};
                --num-ongoing: {{ $ongoingvalue }};
                --num-rate: {{ $ratevalue }};
            }
        }
    </style>
    <div class="container">
        @if ($heading)
            <h2 class="mb-6 text-3xl font-bold text-center text-gray-800 md:text-3xl lg:text-4xl">{{ $heading }}
            </h2>
        @endif

        @if ($description)
            <p class="max-w-2xl mx-auto text-center text-gray-500 lg:max-w-5xl">{{ $description }}
            </p>
        @endif

        {{-- <div class="flex justify-center mt-8">
            <div class="inline-flex w-16 h-1 bg-blue-500 rounded-full"></div>
        </div> --}}

        <div class="flex flex-wrap mt-10">
            <div class="flex flex-col items-center w-full p-4 text-center md:w-1/2 lg:w-1/4">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-20 h-20 mb-5 text-blue-500 rounded-full bg-blue-50">
                    <x-heroicon-o-hand-thumb-up class="w-14 h-14" />
                </div>
                <div class="flex-grow">
                    <h4>
                        <span
                            class="flex justify-center text-slate-900 text-5xl font-bold mb-2 tabular-nums [counter-set:_num_var(--num-student)] before:content-[counter(num)]"
                            x-data="{ shown: false }" x-intersect="shown = true"
                            :class="shown && 'animate-[counter_3s_ease-out_forwards]'">
                            <span class="sr-only">{{ $studentsvalue }}</span>+
                        </span>
                        <span
                            class="inline-flex mb-2 font-semibold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-400">{{ $studentstitle }}</span>
                    </h4>
                </div>
            </div>
            <div class="flex flex-col items-center w-full p-4 text-center md:w-1/2 lg:w-1/4">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-20 h-20 mb-5 text-blue-500 rounded-full bg-blue-50">
                    <x-heroicon-o-document-check class="w-14 h-14" />
                </div>
                <div class="flex-grow">
                    <h4>
                        <span
                            class="flex justify-center text-slate-900 text-5xl font-bold mb-2 tabular-nums [counter-set:_num_var(--num-delivered)] before:content-[counter(num)]"
                            x-data="{ shown: false }" x-intersect="shown = true"
                            :class="shown && 'animate-[counter_3s_ease-out_forwards]'">
                            <span class="sr-only">{{ $deliveredvalue }}</span>+
                        </span>
                        <span
                            class="inline-flex mb-2 font-semibold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-400">{{ $deliveredtitle }}</span>
                    </h4>
                </div>
            </div>
            <div class="flex flex-col items-center w-full p-4 text-center md:w-1/2 lg:w-1/4">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-20 h-20 mb-5 text-blue-500 rounded-full bg-blue-50">
                    <x-heroicon-o-arrow-path class="w-14 h-14" />
                </div>
                <div class="flex-grow">
                    <h4>
                        <span
                            class="flex justify-center text-slate-900 text-5xl font-bold mb-2 tabular-nums [counter-set:_num_var(--num-ongoing)] before:content-[counter(num)]"
                            x-data="{ shown: false }" x-intersect="shown = true"
                            :class="shown && 'animate-[counter_3s_ease-out_forwards]'">
                            <span class="sr-only">{{ $ongoingvalue }}</span>+
                        </span>
                        <span
                            class="inline-flex mb-2 font-semibold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-400">{{ $ongoingtitle }}</span>
                    </h4>
                </div>
            </div>
            <div class="flex flex-col items-center w-full p-4 text-center md:w-1/2 lg:w-1/4">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-20 h-20 mb-5 text-blue-500 rounded-full bg-blue-50">
                    <x-heroicon-o-face-smile class="w-14 h-14" />
                </div>
                <div class="flex-grow">
                    <h4>
                        <span
                            class="flex justify-center text-slate-900 text-5xl font-bold mb-2 tabular-nums [counter-set:_num_var(--num-rate)] before:content-[counter(num)]"
                            x-data="{ shown: false }" x-intersect="shown = true"
                            :class="shown && 'animate-[counter_3s_ease-out_forwards]'">
                            <span class="sr-only">{{ $ratevalue }}</span>%
                        </span>
                        <span
                            class="inline-flex mb-2 font-semibold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-400">{{ $ratetitle }}</span>
                    </h4>
                </div>
            </div>
        </div>
    </div>
</section>
