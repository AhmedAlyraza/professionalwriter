<div class="px-4 py-10 mx-auto sm:px-6 lg:px-8 bg-[#f9f9f9]">
    <div class="container">
        <form wire:submit.prevent="placeOrder">
            <div class="grid grid-cols-12 gap-8 md:gap-20">
                <div class="col-span-12 md:col-span-12 lg:col-span-8">
                    <!-- Card -->
                    <div class=" dark:bg-slate-900">
                        <div class="text-lg font-semibold dark:text-white">
                            Order Details
                        </div>
                        <div class="mt-6">
                            <div class="grid grid-cols-2 gap-x-12 gap-y-5 md:grid-cols-2">
                                @if ($order_settings['type_of_paper']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="type_of_paper">
                                            Type of Paper
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="type_of_paper" wire:change="field_change"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('type_of_paper') border-red-500 @enderror"
                                            id="type_of_paper">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['type_of_paper']['items'] as $item)
                                                <option value="{{ $item['title'] }}">
                                                    {{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('type_of_paper')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['type_of_service']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="type_of_service">
                                            Type of Service
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="type_of_service" wire:change="field_change"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('type_of_service') border-red-500 @enderror"
                                            id="type_of_service">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['type_of_service']['items'] as $item)
                                                <option value="{{ $item['title'] }}">
                                                    {{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('type_of_service')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['urgency']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="urgency">
                                            Urgency
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="urgency" wire:change="field_change"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('urgency') border-red-500 @enderror"
                                            id="urgency">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['urgency']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('urgency')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['software_service']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="software_service">
                                            Software Service
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="software_service" wire:change="field_change"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('software_service') border-red-500 @enderror"
                                            id="software_service">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['software_service']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('software_service')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['no_of_pages']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="no_of_pages">
                                            No of Pages
                                        </label>
                                        <div class="relative flex items-center mb-2">
                                            <button type="button" id="decrement-button"
                                                wire:click="decrementCount('page')"
                                                data-input-counter-decrement="no_of_pages"
                                                class="p-3 border border-gray-200 bg-gray-50 dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600 hover:bg-gray-200 rounded-s-lg h-11 focus:ring-gray-100 dark:focus:ring-gray-700 focus:ring-2 focus:outline-none">
                                                <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 18 2">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2" d="M1 1h16" />
                                                </svg>
                                            </button>
                                            <input wire:model="no_of_pages" wire:change="field_change" type="text"
                                                id="no_of_pages" data-input-counter="no_of_pages"
                                                data-input-counter-min="1"
                                                data-input-counter-max="{{ $order_settings['no_of_pages']['pages'] }}"
                                                class="block w-full pb-6 text-sm font-medium text-center text-gray-900 bg-white border-gray-200 border-x-0 h-11 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                placeholder="" required />
                                            <div
                                                class="absolute flex items-center space-x-1 text-xs text-gray-400 -translate-x-1/2 bottom-1 start-1/2 rtl:translate-x-1/2 rtl:space-x-reverse">
                                                <svg class="w-3 h-3 text-gray-400" aria-hidden="true"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 20 20">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7h1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h11.5M7 14h6m-6 3h6m0-10h.5m-.5 3h.5M7 7h3v3H7V7Z" />
                                                </svg>

                                                <span>{{ $no_of_pages == 1 ? 'Page' : 'Pages' }} -
                                                    ({{ Number::format($order_settings['no_of_pages']['words'] * $no_of_pages) }}
                                                    words)</span>
                                            </div>
                                            <button type="button" id="increment-button"
                                                wire:click="incrementCount('page')"
                                                data-input-counter-increment="no_of_pages"
                                                class="p-3 border border-gray-200 bg-gray-50 dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600 hover:bg-gray-200 rounded-e-lg h-11 focus:ring-gray-100 dark:focus:ring-gray-700 focus:ring-2 focus:outline-none">
                                                <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 18 18">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2" d="M9 1v16M1 9h16" />
                                                </svg>
                                            </button>
                                        </div>
                                        @error('no_of_pages')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['plagiarism_report']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="plagiarism-report-group">
                                            Plagiarism Report
                                        </label>
                                        <div class="flex py-2">
                                            <div class="flex items-center me-4">
                                                <input wire:model="plagiarism_report" wire:change="field_change"
                                                    id="plagiarism-report-yes" type="radio" value="Yes"
                                                    name="plagiarism-report-group"
                                                    class="w-4 h-4 bg-white border-gray-400 text-primary dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0">
                                                <label for="plagiarism-report-yes"
                                                    class="text-sm font-medium text-gray-700 ms-2 dark:text-gray-300">Yes
                                                    <span
                                                        class="text-xs font-normal">({{ Number::currency($order_settings['plagiarism_report']['price'], 'GBP') }}
                                                        for
                                                        {{ Number::format($order_settings['plagiarism_report']['words']) }}
                                                        words)</span></label>
                                            </div>
                                            <div class="flex items-center me-4">
                                                <input wire:model="plagiarism_report" wire:change="field_change"
                                                    id="plagiarism-report-no" type="radio" value="No"
                                                    name="plagiarism-report-group"
                                                    class="w-4 h-4 bg-white border-gray-400 text-primary dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0">
                                                <label for="plagiarism-report-no"
                                                    class="text-sm font-medium text-gray-700 ms-2 dark:text-gray-300">No</label>
                                            </div>
                                            {{-- @foreach ($order_settings['plagiarism_report']['items'] as $item)
                                        @endforeach --}}
                                        </div>
                                        @error('plagiarism_report')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['quality_level']['active'])
                                    <div class="col-span-2">
                                        <label class="block mb-2 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="quality_level">
                                            Quality Level
                                            <span class="text-red-500">*</span>
                                        </label>

                                        <ul class="grid w-full gap-6 md:grid-cols-3">
                                            @foreach (array_reverse($order_settings['quality_level']['items']) as $item)
                                                <li class="">
                                                    <label
                                                        class="inline-flex items-start justify-between w-full p-4 text-gray-500 bg-white border border-gray-200 rounded-lg cursor-pointer md:p-5 dark:hover:text-gray-300 dark:border-gray-700 has-[:checked]:border-primary  hover:text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:bg-gray-800 dark:hover:bg-gray-700"
                                                        for="quality_level_{{ $loop->index }}">
                                                        <div class="block">
                                                            <div class="text-xl font-bold text-gray-900">
                                                                {{ $item['title'] }}
                                                            </div>
                                                            <div class="mt-2.5 text-xs">
                                                                <span class="font-bold text-gray-900">
                                                                    +{{ Number::currency($item['price'], 'GBP') }}
                                                                </span>
                                                                <span> / per page</span>
                                                            </div>
                                                            <div class="mt-2.5 text-xs">
                                                                {{ $item['description'] }}
                                                            </div>
                                                        </div>

                                                        <input wire:model="quality_level" wire:change="field_change"
                                                            class="focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0"
                                                            id="quality_level_{{ $loop->index }}" type="radio"
                                                            name="quality_level" value="{{ $item['title'] }}" />
                                                    </label>
                                                </li>
                                            @endforeach
                                        </ul>
                                        @error('quality_level')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                <div class="col-span-2">
                                    <label class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-white"
                                        for="attach_files">Attach Files</label>
                                    <input wire:model="attach_files"
                                        class="block w-full text-sm text-gray-900 bg-white border border-gray-300 rounded-lg cursor-pointer dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                        aria-describedby="attach_files_help" id="attach_files" type="file"
                                        accept="application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,text/plain,image/gif,image/jpeg,image/png,image/svg+xml,image/tiff,image/webp"
                                        multiple>
                                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-300" id="attach_files_help">
                                        SVG,
                                        XLSX, DOC, DOCX, PPT, PPTX, TXT or IMAGES (MAX. 20 MB).</p>

                                    @error('attach_files')
                                        <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                    @enderror
                                    @error('attach_files.*')
                                        <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 text-lg font-semibold dark:text-white">
                            Additional Information
                        </div>
                        <div class="mt-4">
                            <div class="grid grid-cols-2 gap-x-8 gap-y-4 md:grid-cols-2">
                                @if ($order_settings['your_topic']['active'])
                                    <div class="col-span-2">
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="your_topic">
                                            Your Topic
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <input wire:model="your_topic"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('your_topic') border-red-500 @enderror"
                                            id="your_topic" type="text">
                                        </input>
                                        @error('your_topic')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['subject_area']['active'])
                                    <div class="col-span-2 md:col-span-1">
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="subject_area">
                                            Subject Area
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="subject_area"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('subject_area') border-red-500 @enderror"
                                            id="subject_area">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['subject_area']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('subject_area')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['academic_level']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="academic_level">
                                            Academic Level
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="academic_level"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('academic_level') border-red-500 @enderror"
                                            id="academic_level">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['academic_level']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('academic_level')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['writing_style']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="writing_style">
                                            Writing Style
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="writing_style"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('writing_style') border-red-500 @enderror"
                                            id="writing_style">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['writing_style']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('writing_style')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['preferred_language']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="preferred_language">
                                            Preferred Language
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="preferred_language"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('preferred_language') border-red-500 @enderror"
                                            id="preferred_language">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['preferred_language']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('preferred_language')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['required_references']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="required_references">
                                            Required References
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="required_references"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('required_references') border-red-500 @enderror"
                                            id="required_references">
                                            <option value="">Select One</option>
                                            <option value="Not Required">Not Required</option>
                                            @for ($i = 1; $i <= $order_settings['required_references']['last_number']; $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>

                                        {{-- <div class="relative flex items-center mb-2">
                                            <button type="button" id="decrement-button"
                                                wire:click="decrementCount('reference')"
                                                data-input-counter-decrement="required_references"
                                                class="p-3 border border-gray-200 bg-gray-50 dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600 hover:bg-gray-200 rounded-s-lg h-11 focus:ring-gray-100 dark:focus:ring-gray-700 focus:ring-2 focus:outline-none">
                                                <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 18 2">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2" d="M1 1h16" />
                                                </svg>
                                            </button>
                                            <input wire:model="required_references" type="text"
                                                id="required_references" data-input-counter="required_references"
                                                data-input-counter-min="0"
                                                data-input-counter-max="{{ $order_settings['required_references']['last_number'] }}"
                                                class="block w-full pb-6 text-sm font-medium text-center text-gray-900 bg-white border-gray-200 border-x-0 h-11 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                placeholder="" required />
                                            <div
                                                class="absolute flex items-center space-x-1 text-xs text-gray-400 -translate-x-1/2 bottom-1 start-1/2 rtl:translate-x-1/2 rtl:space-x-reverse">
                                                <svg class="w-3 h-3 text-gray-400" aria-hidden="true"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 20 20">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7h1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h11.5M7 14h6m-6 3h6m0-10h.5m-.5 3h.5M7 7h3v3H7V7Z" />
                                                </svg>

                                                <span>References</span>
                                            </div>
                                            <button type="button" id="increment-button"
                                                wire:click="incrementCount('reference')"
                                                data-input-counter-increment="required_references"
                                                class="p-3 border border-gray-200 bg-gray-50 dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600 hover:bg-gray-200 rounded-e-lg h-11 focus:ring-gray-100 dark:focus:ring-gray-700 focus:ring-2 focus:outline-none">
                                                <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 18 18">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2" d="M9 1v16M1 9h16" />
                                                </svg>
                                            </button>
                                        </div> --}}
                                        @error('required_references')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['find_us']['active'])
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="find_us">
                                            How Did You Find Us?
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="find_us"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('find_us') border-red-500 @enderror"
                                            id="find_us">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['find_us']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('find_us')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['detailed_instructions']['active'])
                                    <div class="col-span-2 md:col-span-2">
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="detailed_instructions">
                                            Detailed Instructions
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <textarea wire:model="detailed_instructions" rows="4"
                                            class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('detailed_instructions') border-red-500 @enderror"
                                            id="detailed_instructions" type="text">
                                    </textarea>
                                        @error('detailed_instructions')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="mt-6 text-lg font-semibold dark:text-white">
                            Customer Information
                        </div>
                        <div class="mt-4">
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                <div>
                                    <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                        for="full_name">
                                        Full Name
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm0 5a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 13a8.949 8.949 0 0 1-4.951-1.488A3.987 3.987 0 0 1 9 13h2a3.987 3.987 0 0 1 3.951 3.512A8.949 8.949 0 0 1 10 18Z" />
                                            </svg>
                                        </div>
                                        <input wire:model="full_name"
                                            class="w-full text-sm bg-white border-0 border-b-2 border-gray-300 ps-10 py-2.5 px-2.5 dark:bg-gray-700 dark:text-white dark:border-none focus:outline-none focus:ring-0 focus:border-primary @error('full_name') border-red-500 @enderror"
                                            id="full_name" type="text">
                                        </input>
                                    </div>
                                    @error('full_name')
                                        <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                        for="email">
                                        Email Address
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                viewBox="0 0 20 16">
                                                <path
                                                    d="m10.036 8.278 9.258-7.79A1.979 1.979 0 0 0 18 0H2A1.987 1.987 0 0 0 .641.541l9.395 7.737Z" />
                                                <path
                                                    d="M11.241 9.817c-.36.275-.801.425-1.255.427-.428 0-.845-.138-1.187-.395L0 2.6V14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2.5l-8.759 7.317Z" />
                                            </svg>
                                        </div>
                                        <input wire:model="email"
                                            class="w-full text-sm bg-white border-0 border-b-2 border-gray-300 ps-10 py-2.5 px-2.5 placeholder:text-gray-400 dark:bg-gray-700 dark:text-white dark:border-none focus:outline-none focus:ring-0 focus:border-primary @error('email') border-red-500 @enderror"
                                            id="email" placeholder="example@example.com" type="email">
                                        </input>
                                    </div>
                                    @error('email')
                                        <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                        for="phone">
                                        Phone Number
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                viewBox="0 0 19 18">
                                                <path
                                                    d="M18 13.446a3.02 3.02 0 0 0-.946-1.985l-1.4-1.4a3.054 3.054 0 0 0-4.218 0l-.7.7a.983.983 0 0 1-1.39 0l-2.1-2.1a.983.983 0 0 1 0-1.389l.7-.7a2.98 2.98 0 0 0 0-4.217l-1.4-1.4a2.824 2.824 0 0 0-4.218 0c-3.619 3.619-3 8.229 1.752 12.979C6.785 16.639 9.45 18 11.912 18a7.175 7.175 0 0 0 5.139-2.325A2.9 2.9 0 0 0 18 13.446Z" />
                                            </svg>
                                        </div>
                                        <input wire:model="phone"
                                            class="w-full text-sm bg-white border-0 border-b-2 border-gray-300 ps-10 py-2.5 px-2.5 dark:bg-gray-700 dark:text-white dark:border-none focus:outline-none focus:ring-0 focus:border-primary @error('phone') border-red-500 @enderror"
                                            id="phone" type="tel">
                                        </input>
                                    </div>
                                    @error('phone')
                                        <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                    @enderror
                                </div>
                                @guest
                                    <div>
                                        <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                            for="account">
                                            Create Account
                                        </label>
                                        <input wire:model.live="account"
                                            class="w-4 h-4 border-gray-400 rounded text-primary dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-offset-0"
                                            id="account" type="checkbox">
                                        </input>
                                        @error('account')
                                            <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @if ($account)
                                        <div>
                                            <label class="block mb-1 text-xs font-semibold text-gray-700 dark:text-white"
                                                for="password">
                                                Password
                                            </label>
                                            <input wire:model="password"
                                                class="block py-2.5 ps-2.5 w-full text-sm bg-white border-0 border-b-2 border-gray-300 appearance-none rounded-t-lg dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-primary peer @error('password') border-red-500 @enderror"
                                                id="password" type="password">
                                            </input>
                                            @error('password')
                                                <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    @endif
                                @endguest
                            </div>
                        </div>
                        <div class="mt-6 text-lg font-semibold dark:text-white">
                            Select Payment Method
                        </div>
                        <div class="mt-4">
                            <ul class="grid w-full gap-6 md:grid-cols-2">
                                <li class="hidden pointer-events-none disabled">
                                    <input wire:model="payment_method" class="hidden peer" id="hosting-small"
                                        required="" type="radio" value="cod" />
                                    <label
                                        class="inline-flex items-center justify-between w-full p-4 text-gray-500 bg-white border border-gray-200 rounded-lg cursor-pointer md:p-5 dark:hover:text-gray-300 dark:border-gray-700 dark:peer-checked:text-blue-500 peer-checked:border-primary peer-checked:text-primary hover:text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:bg-gray-800 dark:hover:bg-gray-700"
                                        for="hosting-small">
                                        <div class="block">
                                            <div class="w-full text-lg font-semibold">
                                                Cash on Delivery
                                            </div>
                                        </div>
                                        <svg aria-hidden="true" class="w-5 h-5 ms-3 rtl:rotate-180" fill="none"
                                            viewbox="0 0 14 10" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 5h12m0 0L9 1m4 4L9 9" stroke="currentColor"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            </path>
                                        </svg>
                                    </label>
                                </li>
                                <li>
                                    <label
                                        class="inline-flex items-center justify-between w-full p-4 text-gray-500 bg-white border border-gray-200 rounded-lg cursor-pointer md:p-5 dark:hover:text-gray-300 dark:border-gray-700  peer-checked:text-primary hover:text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:bg-gray-800 dark:hover:bg-gray-700 has-[:checked]:border-primary"
                                        for="hosting-big">
                                        <div class="block">
                                            <div class="w-full text-lg font-semibold">
                                                <img src="{{ url('storage', 'stripe-img.svg') }}" alt="Stripe"
                                                    class="w-[174px]" />
                                            </div>
                                        </div>
                                        <input wire:model="payment_method"
                                            class="focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0"
                                            id="hosting-big" type="radio" value="stripe">
                                    </label>
                                    </input>
                                </li>
                            </ul>
                            @error('payment_method')
                                <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>
                    <!-- End Card -->
                </div>
                <div class="col-span-12 md:col-span-12 lg:col-span-4">
                    <div class="lg:sticky lg:top-[90px]">
                        <div class="p-4 bg-white rounded-lg shadow sm:p-7 dark:bg-slate-900">
                            <div class="mb-2 text-lg font-semibold dark:text-white">
                                ORDER SUMMARY
                            </div>
                            <div class="flex justify-between mb-2 text-sm font-medium text-gray-600">
                                <span>
                                    Price per Page
                                </span>
                                <span wire:model="calculated_price">
                                    {{-- {{$calculated_price}} --}}
                                    {{ Number::currency($price_per_page, 'GBP') }}
                                </span>
                            </div>

                            @if ($no_of_pages != null)
                                <div class="flex justify-between mb-2 text-sm font-medium text-gray-600">
                                    <span>
                                        No of Pages
                                    </span>
                                    <span>
                                        {{ $no_of_pages }} {{ $no_of_pages == 1 ? 'Page' : 'Pages' }}
                                    </span>
                                </div>
                            @endif

                            @if ($plagiarism_report == 'Yes')
                                <div class="flex justify-between mb-2 text-sm font-medium text-gray-600">
                                    <span>
                                        Plagiarism Report
                                    </span>
                                    <span>
                                        {{ Number::currency($plag_price, 'GBP') }}
                                    </span>
                                </div>
                            @endif
                            <div class="flex justify-between mb-2 text-sm font-medium text-gray-600">
                                <span>
                                    Subtotal
                                </span>
                                <span>
                                    {{ Number::currency($subtotal, 'GBP') }}
                                </span>
                            </div>
                            @if ($discounted_price)
                                <div class="flex justify-between mb-2 text-sm font-bold text-green-600">
                                    <div class="flex items-center gap-2">
                                        Discount <div
                                            class="flex items-center gap-1 px-2 py-1 text-sm font-medium text-white bg-green-600 rounded">
                                            <x-heroicon-o-tag
                                                class="w-5 h-5 text-white -scale-x-100 " />{{ $coupon_code }}
                                        </div>
                                    </div>
                                    <span>
                                        - {{ Number::currency($discounted_price, 'GBP') }}
                                    </span>
                                </div>
                            @endif
                            <hr class="h-1 my-4 rounded bg-slate-400" />
                            <div class="flex justify-between mb-2 font-bold">
                                <span class="uppercase">
                                    Grand Total
                                </span>
                                <span class="text-primary">
                                    {{ Number::currency($calculated_price, 'GBP') }}
                                </span>
                            </div>
                            <div class="mt-2.5">
                                @if (!$showCoupon)
                                    <p wire:click="$set('showCoupon', true)"
                                        class="text-sm font-semibold cursor-pointer text-primary hover:text-blue-800 w-fit">
                                        Enter coupon code</p>
                                @else
                                    <div class="flex mt-4">
                                        <div class="w-full">
                                            <input wire:model="coupon_code"
                                                @if ($coupon_disabled) disabled @endif
                                                class="w-full rounded-l text-sm md:text-base border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none disabled:cursor-not-allowed focus:outline-none focus:ring-0  @error('coupon_code') border-red-500 @enderror"
                                                id="coupon_code" placeholder="Enter coupon code" type="text">
                                            </input>
                                            @error('coupon_code')
                                                <div class="mt-1 text-xs text-red-500">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div>
                                            <button type="button" wire:click='discount'
                                                @if ($coupon_disabled) disabled @endif
                                                class="px-4 py-2 text-white rounded-r bg-primary hover:bg-blue-700 disabled:bg-blue-400 disabled:cursor-not-allowed">Apply</button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        {{-- <div class="p-4 mt-4 bg-white rounded-lg shadow sm:p-7 dark:bg-slate-900">
                            <div class="mb-2 text-lg font-semibold dark:text-white">
                                APPLY COUPON
                            </div>
                        </div> --}}
                        <button type="submit"
                            class="w-full p-3 mt-8 text-lg font-semibold text-white border rounded-lg bg-primary border-primary hover:bg-blue-700">
                            <span wire:loading.remove>Checkout</span>
                            <span wire:loading>Processing...</span>
                        </button>
                        {{-- <div class="mt-4">
                            <img src="{{ url('storage', 'payment.png') }}"
                                class="w-auto mx-auto lg:w-9/12 grayscale" />
                        </div> --}}
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
