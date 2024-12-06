<div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
    <h1 class="text-2xl font-bold text-gray-800">My Orders</h1>
    <div class="flex flex-col p-5 mt-4 bg-white rounded shadow-lg">
        @if (!$orders->isEmpty())
            <div class="-m-1.5 overflow-x-auto">
                <div class="p-1.5 min-w-full inline-block align-middle">
                    <div class="overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-xs font-medium text-gray-500 uppercase text-start">Order
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-xs font-medium text-gray-500 uppercase text-start">Date
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-xs font-medium text-gray-500 uppercase text-start">Order
                                        Status</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-xs font-medium text-gray-500 uppercase text-start">Payment
                                        Status</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-xs font-medium text-gray-500 uppercase text-start">Order
                                        Amount</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-xs font-medium text-gray-500 uppercase text-end">Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    @php
                                        $status = '';
                                        $payment_status = '';

                                        if ($order->status == 'new') {
                                            $status =
                                                '<span class="px-3 py-1 text-white rounded shadow bg-primary">New</span>';
                                        }

                                        if ($order->status == 'procesing') {
                                            $status =
                                                '<span class="px-3 py-1 text-white bg-yellow-500 rounded shadow">Processing</span>';
                                        }

                                        if ($order->status == 'delivered') {
                                            $status =
                                                '<span class="px-3 py-1 text-white bg-green-600 rounded shadow">Delivered</span>';
                                        }

                                        if ($order->status == 'cancelled') {
                                            $status =
                                                '<span class="px-3 py-1 text-white bg-red-500 rounded shadow">Cancelled</span>';
                                        }

                                        if ($order->payment_status == 'pending') {
                                            $payment_status =
                                                '<span class="px-3 py-1 text-white rounded shadow bg-primary">Pending</span>';
                                        }

                                        if ($order->payment_status == 'paid') {
                                            $payment_status =
                                                '<span class="px-3 py-1 text-white bg-green-600 rounded shadow">Paid</span>';
                                        }

                                        if ($order->payment_status == 'failed') {
                                            $payment_status =
                                                '<span class="px-3 py-1 text-white bg-red-500 rounded shadow">Failed</span>';
                                        }

                                    @endphp

                                    <tr class="odd:bg-white even:bg-gray-100 dark:odd:bg-slate-900 dark:even:bg-slate-800"
                                        wire:key="{{ $order->id }}">
                                        <td
                                            class="px-6 py-4 text-sm font-medium text-gray-800 whitespace-nowrap dark:text-gray-200">
                                            {{ $order->id }}</td>
                                        <td
                                            class="px-6 py-4 text-sm text-gray-800 whitespace-nowrap dark:text-gray-200">
                                            {{ $order->created_at->format('d-m-Y') }}</td>
                                        <td
                                            class="px-6 py-4 text-sm text-gray-800 whitespace-nowrap dark:text-gray-200">
                                            {!! $status !!}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm text-gray-800 whitespace-nowrap dark:text-gray-200">
                                            {!! $payment_status !!}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm text-gray-800 whitespace-nowrap dark:text-gray-200">
                                            {{ Number::currency($order->grand_total, 'GBP') }}</td>
                                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap text-end">
                                            <a wire:navigate href="/my-orders/{{ $order->id }}"
                                                class="px-4 py-2 text-white rounded-md bg-primary hover:bg-slate-500">View
                                                Details</a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="flex justify-center mt-6 pagination-container">
                    {{ $orders->links() }}
                </div>
            </div>
        @else
            <p class="py-2 text-base text-center text-gray-900">No records found.</p>
        @endif

    </div>
</div>
