<div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
    <h1 class="mb-4 text-2xl font-bold text-gray-800 dark:text-white">
        Order Form
    </h1>
    <form wire:submit.prevent="placeOrder">
        <div class="grid grid-cols-12 gap-8">
            <div class="col-span-12 md:col-span-12 lg:col-span-8">
                <!-- Card -->
                <div class="p-4 bg-white shadow rounded-xl sm:p-7 dark:bg-slate-900">
                    <div class="text-lg font-semibold dark:text-white">
                        Customer Information
                    </div>
                    <div class="mt-4 mb-6">
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block mb-1 text-gray-700 dark:text-white" for="full_name">
                                    Full Name
                                </label>
                                <input wire:model="full_name"
                                    class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('full_name') border-red-500 @enderror"
                                    id="full_name" type="text">
                                </input>
                                @error('full_name')
                                    <div class="text-sm text-red-500">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block mb-1 text-gray-700 dark:text-white" for="email">
                                    Email Address
                                </label>
                                <input wire:model="email"
                                    class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('email') border-red-500 @enderror"
                                    id="email" type="email">
                                </input>
                                @error('email')
                                    <div class="text-sm text-red-500">{{ $message }}</div>
                                @enderror
                            </div>
                            @guest
                                <div>
                                    <label class="block mb-1 text-gray-700 dark:text-white" for="account">
                                        Create Account
                                    </label>
                                    <input wire:model.live="account"
                                        class="w-4 h-4 text-blue-600 border-gray-400 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 "
                                        id="account" type="checkbox">
                                    </input>
                                    @error('account')
                                        <div class="text-sm text-red-500">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endguest
                            <div>
                                <label class="block mb-1 text-gray-700 dark:text-white" for="phone">
                                    Phone Number
                                </label>
                                <input wire:model="phone"
                                    class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('phone') border-red-500 @enderror"
                                    id="phone" type="tel">
                                </input>
                                @error('phone')
                                    <div class="text-sm text-red-500">{{ $message }}</div>
                                @enderror
                            </div>
                            @guest
                                @if ($account)
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="password">
                                            Password
                                        </label>
                                        <input wire:model="password"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('password') border-red-500 @enderror"
                                            id="password" type="password">
                                        </input>
                                        @error('password')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                            @endguest
                        </div>
                        <div class="mt-6 text-lg font-semibold dark:text-white">
                            Order Pricing
                        </div>
                        <div class="mt-4">
                            <div class="grid grid-cols-3 gap-4">
                                @if ($order_settings['type_of_paper']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Type of Paper
                                        </label>
                                        <select wire:model="type_of_paper" wire:change="field_change"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('type_of_paper') border-red-500 @enderror"
                                            id="type_of_paper">
                                            <option data-price="0" value="">Select One</option>
                                            @foreach ($order_settings['type_of_paper']['items'] as $item)
                                                <option data-price="{{ $item['price'] }}" value="{{ $item['title'] }}">
                                                    {{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('type_of_paper')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['type_of_service']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Type of Service
                                        </label>
                                        <select wire:model="type_of_service" wire:change="field_change"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('type_of_service') border-red-500 @enderror"
                                            id="type_of_service">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['type_of_service']['items'] as $item)
                                                <option data-price="{{ $item['price'] }}" value="{{ $item['title'] }}">
                                                    {{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('type_of_service')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['urgency']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Urgency
                                        </label>
                                        <select wire:model="urgency" wire:change="field_change"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('urgency') border-red-500 @enderror"
                                            id="urgency">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['urgency']['items'] as $item)
                                                <option data-price="{{ $item['price'] }}"
                                                    value="{{ $item['title'] }}">{{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('urgency')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['quality_level']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Quality Level
                                        </label>
                                        <select wire:model="quality_level" wire:change="field_change"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('quality_level') border-red-500 @enderror"
                                            id="quality_level">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['quality_level']['items'] as $item)
                                                <option data-price="{{ $item['price'] }}"
                                                    value="{{ $item['title'] }}">{{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('quality_level')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['software_service']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Software Service
                                        </label>
                                        <select wire:model="software_service" wire:change="field_change"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('software_service') border-red-500 @enderror"
                                            id="software_service">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['software_service']['items'] as $item)
                                                <option data-price="{{ $item['price'] }}"
                                                    value="{{ $item['title'] }}">{{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('software_service')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['no_of_pages']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="no_of_pages">
                                            No of Pages
                                        </label>
                                        <select wire:model="no_of_pages" wire:change="field_change"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('no_of_pages') border-red-500 @enderror"
                                            id="no_of_pages">
                                            <option value="">Select One</option>

                                            @for ($i = 1; $i <= $order_settings['no_of_pages']['pages']; $i++)
                                                <option value="{{ $i }}">{{ $i }}
                                                    {{ $i == 1 ? 'Page' : 'Pages' }} -
                                                    ({{ Number::format($order_settings['no_of_pages']['words'] * $i) }}
                                                    words)</option>
                                            @endfor
                                        </select>
                                        @error('no_of_pages')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['plagiarism_report']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Plagiarism Report
                                        </label>
                                        <div class="flex py-2">
                                            <div class="flex items-center me-4">
                                                <input wire:model="plagiarism_report" wire:change="field_change"
                                                    id="plagiarism-report-yes" type="radio" value="Yes"
                                                    name="plagiarism-report-group"
                                                    class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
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
                                                    class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                                <label for="plagiarism-report-no"
                                                    class="text-sm font-medium text-gray-700 ms-2 dark:text-gray-300">No</label>
                                            </div>
                                            {{-- @foreach ($order_settings['plagiarism_report']['items'] as $item)
                                        @endforeach --}}
                                        </div>
                                        @error('plagiarism_report')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                <div class="col-span-2">

                                    <label class="block mb-1 text-gray-700 dark:text-white" for="attach_files">Attach
                                        Files</label>
                                    <input wire:model="attach_files"
                                        class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                        aria-describedby="attach_files_help" id="attach_files" type="file"
                                        accept="application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,text/plain,image/gif,image/jpeg,image/png,image/svg+xml,image/tiff,image/webp"
                                        multiple>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="attach_files_help">
                                        SVG,
                                        XLSX, DOC, DOCX, PPT, PPTX, TXT or IMAGES (MAX. 20 MB).</p>

                                    {{-- <label class="block mb-1 text-gray-700 dark:text-white" for="attach_files">Attach
                                        Files</label>
                                    <input wire:model="attach_files"
                                        class="block w-full px-3 py-2 text-sm text-gray-900 border rounded-lg cursor-pointer dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                        id="attach_files" type="file"
                                        accept="application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,text/plain,image/gif,image/jpeg,image/png,image/svg+xml,image/tiff,image/webp"
                                        multiple>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_help">XLS,
                                        XLSX, DOC, DOCX, PPT, PPTX, TXT or IMAGES (MAX. 20 MB).</p> --}}
                                    @error('attach_files')
                                        <div class="text-sm text-red-500">{{ $message }}</div>
                                    @enderror
                                    @error('attach_files.*')
                                        <div class="text-sm text-red-500">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 text-lg font-semibold dark:text-white">
                            Order Information
                        </div>
                        <div class="mt-4">
                            <div class="grid grid-cols-3 gap-4">
                                @if ($order_settings['subject_area']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Subject Area
                                        </label>
                                        <select wire:model="subject_area"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('subject_area') border-red-500 @enderror"
                                            id="subject_area">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['subject_area']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('subject_area')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['your_topic']['active'])
                                    <div class="col-span-2">
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Your Topic
                                        </label>
                                        <input wire:model="your_topic"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('your_topic') border-red-500 @enderror"
                                            id="your_topic" type="text">
                                        </input>
                                        @error('your_topic')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['academic_level']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Academic Level
                                        </label>
                                        <select wire:model="academic_level"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('academic_level') border-red-500 @enderror"
                                            id="academic_level">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['academic_level']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('academic_level')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['writing_style']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Writing Style
                                        </label>
                                        <select wire:model="writing_style"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('writing_style') border-red-500 @enderror"
                                            id="writing_style">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['writing_style']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('writing_style')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['preferred_language']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Preferred Language
                                        </label>
                                        <select wire:model="preferred_language"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('preferred_language') border-red-500 @enderror"
                                            id="preferred_language">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['preferred_language']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('preferred_language')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['required_references']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Required References
                                        </label>
                                        <select wire:model="required_references"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('required_references') border-red-500 @enderror"
                                            id="required_references">
                                            <option value="">Select One</option>
                                            <option value="Not Required">Not Required</option>
                                            @for ($i = 1; $i <= $order_settings['required_references']['last_number']; $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                        @error('required_references')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['find_us']['active'])
                                    <div>
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            How Did You Find Us?
                                        </label>
                                        <select wire:model="find_us"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('find_us') border-red-500 @enderror"
                                            id="find_us">
                                            <option value="">Select One</option>
                                            @foreach ($order_settings['find_us']['items'] as $item)
                                                <option value="{{ $item['title'] }}">{{ $item['title'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('find_us')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                @if ($order_settings['detailed_instructions']['active'])
                                    <div class="col-span-3">
                                        <label class="block mb-1 text-gray-700 dark:text-white" for="address">
                                            Detailed Instructions
                                        </label>
                                        <textarea wire:model="detailed_instructions" rows="4"
                                            class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('detailed_instructions') border-red-500 @enderror"
                                            id="detailed_instructions" type="text">
                                    </textarea>
                                        @error('detailed_instructions')
                                            <div class="text-sm text-red-500">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mb-4 text-lg font-semibold">
                        Select Payment Method
                    </div>
                    <ul class="grid w-full gap-6 md:grid-cols-2">
                        <li>
                            <input wire:model="payment_method" class="hidden peer" id="hosting-small" required=""
                                type="radio" value="cod" />
                            <label
                                class="inline-flex items-center justify-between w-full p-5 text-gray-500 bg-white border border-gray-200 rounded-lg cursor-pointer dark:hover:text-gray-300 dark:border-gray-700 dark:peer-checked:text-blue-500 peer-checked:border-blue-600 peer-checked:text-blue-600 hover:text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:bg-gray-800 dark:hover:bg-gray-700"
                                for="hosting-small">
                                <div class="block">
                                    <div class="w-full text-lg font-semibold">
                                        Cash on Delivery
                                    </div>
                                </div>
                                <svg aria-hidden="true" class="w-5 h-5 ms-3 rtl:rotate-180" fill="none"
                                    viewbox="0 0 14 10" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 5h12m0 0L9 1m4 4L9 9" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2">
                                    </path>
                                </svg>
                            </label>
                        </li>
                        <li>
                            <input wire:model="payment_method" class="hidden peer" id="hosting-big" type="radio"
                                value="stripe">
                            <label
                                class="inline-flex items-center justify-between w-full p-5 text-gray-500 bg-white border border-gray-200 rounded-lg cursor-pointer dark:hover:text-gray-300 dark:border-gray-700 dark:peer-checked:text-blue-500 peer-checked:border-blue-600 peer-checked:text-blue-600 hover:text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:bg-gray-800 dark:hover:bg-gray-700"
                                for="hosting-big">
                                <div class="block">
                                    <div class="w-full text-lg font-semibold">
                                        Stripe
                                    </div>
                                </div>
                                <svg aria-hidden="true" class="w-5 h-5 ms-3 rtl:rotate-180" fill="none"
                                    viewbox="0 0 14 10" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 5h12m0 0L9 1m4 4L9 9" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2">
                                    </path>
                                </svg>
                            </label>
                            </input>
                        </li>
                    </ul>
                    @error('payment_method')
                        <div class="text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>
                <!-- End Card -->
            </div>
            <div class="col-span-12 md:col-span-12 lg:col-span-4">
                <div class="lg:sticky lg:top-[90px]">
                    <div class="p-4 bg-white shadow rounded-xl sm:p-7 dark:bg-slate-900">
                        <div class="mb-2 text-lg font-semibold dark:text-white">
                            ORDER SUMMARY
                        </div>
                        <div class="flex justify-between mb-2 font-bold">
                            <span>
                                Price per Page
                            </span>
                            <span wire:model="calculated_price">
                                {{-- {{$calculated_price}} --}}
                                {{ Number::currency($price_per_page, 'GBP') }}
                            </span>
                        </div>

                        @if ($no_of_pages != null)
                            <div class="flex justify-between mb-2 font-bold">
                                <span>
                                    No of Pages
                                </span>
                                <span>
                                    {{ $no_of_pages }} {{ $no_of_pages == 1 ? 'Page' : 'Pages' }}
                                </span>
                            </div>
                        @endif

                        @if ($plagiarism_report == 'Yes')
                            <div class="flex justify-between mb-2 font-bold">
                                <span>
                                    Plagiarism Report
                                </span>
                                <span>
                                    {{ Number::currency($plag_price, 'GBP') }}
                                </span>
                            </div>
                        @endif
                        <div class="flex justify-between mb-2 font-bold">
                            <span>
                                Subtotal
                            </span>
                            <span>
                                {{ Number::currency($subtotal, 'GBP') }}
                            </span>
                        </div>
                        @if ($discounted_price)
                            <div class="flex justify-between mb-2 font-bold text-green-600">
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
                        <hr class="h-1 my-4 rounded bg-slate-400">
                        <div class="flex justify-between mb-2 font-bold">
                            <span>
                                Grand Total
                            </span>
                            <span>
                                {{ Number::currency($calculated_price, 'GBP') }}
                            </span>
                        </div>
                        </hr>
                    </div>
                    <div class="p-4 mt-8 bg-white shadow rounded-xl sm:p-7 dark:bg-slate-900">
                        <div class="mb-2 text-lg font-semibold dark:text-white">
                            APPLY COUPON
                        </div>
                        <div class="flex gap-2">
                            <div class="w-full">
                                <input wire:model="coupon_code" @if ($coupon_disabled) disabled @endif
                                    class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none disabled:cursor-not-allowed @error('coupon_code') border-red-500 @enderror"
                                    id="coupon_code" type="text">
                                </input>
                                @error('coupon_code')
                                    <div class="text-sm text-red-500">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <button type="button" wire:click='discount'
                                    @if ($coupon_disabled) disabled @endif
                                    class="px-4 py-2 text-white bg-blue-500 rounded-lg hover:bg-blue-600 disabled:bg-blue-400 disabled:cursor-not-allowed">Apply</button>
                            </div>
                        </div>
                    </div>
                    <button type="submit"
                        class="w-full p-3 mt-4 text-lg text-white bg-green-500 rounded-lg hover:bg-green-600">
                        <span wire:loading.remove>Place Order</span>
                        <span wire:loading>Processing...</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
