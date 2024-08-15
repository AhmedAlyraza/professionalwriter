<div>
    <div class="grid grid-cols-2 gap-4 mb-8 md:grid-cols-3 pricing-field-group">
        <div class="">
            <label class="block mb-1 text-sm text-gray-700 dark:text-white" for="type_of_paper">
                Type of Paper
            </label>
            <select wire:model="type_of_paper" wire:change="field_change"
                class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('type_of_paper') border-red-500 @enderror"
                id="type_of_paper">
                @foreach ($settings['type_of_paper']['items'] as $item)
                    <option value="{{ $item['title'] }}">
                        {{ $item['title'] }}</option>
                @endforeach
            </select>
            @error('type_of_paper')
                <div class="text-sm text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <div class="">
            <label class="block mb-1 text-sm text-gray-700 dark:text-white" for="type_of_service">
                Type of Service
            </label>
            <select wire:model="type_of_service" wire:change="field_change"
                class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('type_of_service') border-red-500 @enderror"
                id="type_of_service">
                @foreach ($settings['type_of_service']['items'] as $item)
                    <option value="{{ $item['title'] }}" @if ($loop->index == 0) selected @endif>
                        {{ $item['title'] }}</option>
                @endforeach
            </select>
            @error('type_of_service')
                <div class="text-sm text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-span-2 md:col-span-1">
            <label class="block mb-1 text-sm text-gray-700 dark:text-white" for="no_of_pages">
                No of Pages
            </label>
            <select wire:model="no_of_pages" wire:change="field_change"
                class="w-full rounded-lg border border-inherit py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('no_of_pages') border-red-500 @enderror"
                id="no_of_pages">
                @for ($i = 1; $i <= $settings['no_of_pages']['pages']; $i++)
                    <option value="{{ $i }}" wire:key='{{ $i }}'>
                        {{ $i }}
                        {{ $i == 1 ? 'Page' : 'Pages' }} -
                        ({{ Number::format($settings['no_of_pages']['words'] * $i) }}
                        words)</option>
                @endfor
            </select>
            @error('no_of_pages')
                <div class="text-sm text-red-500">{{ $message }}</div>
            @enderror
        </div>
    </div>


    <table class="w-full text-center whitespace-no-wrap table-auto pricing-table">
        <thead>
            <tr class="">
                <th class="px-4 py-3 font-medium tracking-wider text-gray-900 bg-gray-100 rounded-tl-lg title-font">
                    Urgency</th>
                <th class="px-4 py-3 font-medium tracking-wider text-gray-900 bg-gray-100 title-font">
                    Premium</th>
                <th class="px-4 py-3 font-medium tracking-wider text-gray-900 bg-gray-100 rounded-tr-lg title-font">
                    Standard</th>
            </tr>
        </thead>
        <tbody class="divide-y-2 divide">
            @foreach (array_reverse($settings['urgency']['items']) as $item)
                <tr class="border-gray-100 divide-x-2 divide">
                    <td class="px-4 py-3 border-gray-100">{{ $item['title'] }}</td>
                    <td class="px-4 py-3 border-gray-100">
                        {{ Number::currency($premium + $item['price'] * $no_of_pages, 'GBP') }}
                    </td>
                    <td class="px-4 py-3 border-gray-100">
                        {{ Number::currency($standard + $item['price'] * $no_of_pages, 'GBP') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>



    <div class="mt-8 text-center">
        <a wire:navigate
            href="{{ route('checkout', ['paper' => $type_of_paper, 'service' => $type_of_service, 'pages' => $no_of_pages]) }}"
            class="inline-flex items-center justify-center px-5 py-3 text-base font-medium text-center text-white transition-all bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
            Order Now
            <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 14 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M1 5h12m0 0L9 1m4 4L9 9" />
            </svg>
        </a>
    </div>
</div>
