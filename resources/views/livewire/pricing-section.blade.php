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
