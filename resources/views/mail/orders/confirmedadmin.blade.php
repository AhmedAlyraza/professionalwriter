<x-mail::message>
# Order Confirmed

Payment has been received for Order No. <strong>{{ $order->id }}</strong>

# Customer Details

Full name: <strong>{{ $order->full_name }}</strong><br>
Email: <strong>{{ $order->email }}</strong>

# Order Summary
<x-mail::table>
|                                  |                            |
| -------------------------------- | -------------------------- |
| <strong>Subtotal:</strong>       | <strong>£{{ $order->grand_total }}</strong> |
| <strong>Payment Method:</strong> | <strong><span style="text-transform: capitalize;">{{ $payment_method }}</span></strong>      |
| <strong>Total:</strong>          | <strong>£{{ $order->grand_total }}</strong> |
</x-mail::table>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
