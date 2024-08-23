<div>
    <div class="grid grid-cols-1 gap-4 mb-8 md:grid-cols-2 pricing-field-group">
        <div class="">
            <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-white" for="type_of_paper">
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
        </div>

        <div class="">
            <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-white" for="type_of_service">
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
        </div>

        <div class="">
            <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-white" for="no_of_pages">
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
        </div>

        <div class="">
            <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-white" for="user_currency">
                Currency
            </label>
            <select wire:model="user_currency" wire:change="currency_change"
                class="w-full px-3 py-2 border rounded-lg border-inherit dark:bg-gray-700 dark:text-white dark:border-none"
                id="user_currency">
                <option value="GBP" selected>GBP</option>
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
            </select>
        </div>
    </div>


    <div class="relative">
        <div wire:loading class="absolute top-0 left-0 w-full h-full rounded-lg bg-white/[.75]">
            <div role="status" class="absolute -translate-x-1/2 -translate-y-1/2 top-2/4 left-1/2">
                <svg aria-hidden="true" class="w-8 h-8 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                    viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                        fill="currentColor" />
                    <path
                        d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                        fill="currentFill" />
                </svg>
                <span class="sr-only">Loading...</span>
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
                        <td class="border-gray-100">{{ $item['title'] }}</td>
                        <td class="border-gray-100">
                            <a wire:navigate
                                href="{{ route('order', ['paper' => $type_of_paper, 'service' => $type_of_service, 'quality' => 'Premium', 'urg' => $item['title'], 'pages' => $no_of_pages, 'currency' => $user_currency]) }}"
                                class="flex flex-col items-center justify-center w-full leading-5 min-h-12 hover:bg-primary hover:text-slate-50 group">
                                {{ Number::currency(($premium + $item['price'] * $no_of_pages) * $exchange_amount, $user_currency) }}
                                <p class="hidden text-slate-50 group-hover:block">Order Now</p>
                            </a>
                        </td>
                        <td class="border-gray-100">
                            <a wire:navigate
                                href="{{ route('order', ['paper' => $type_of_paper, 'service' => $type_of_service, 'quality' => 'Standard', 'urg' => $item['title'], 'pages' => $no_of_pages, 'currency' => $user_currency]) }}"
                                class="flex flex-col items-center justify-center w-full leading-5 min-h-12 hover:bg-primary hover:text-slate-50 group">
                                {{ Number::currency($standard + $item['price'] * $no_of_pages * $exchange_amount, $user_currency) }}
                                <p class="hidden text-slate-50 group-hover:block">Order Now</p>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
