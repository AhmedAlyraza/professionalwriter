<x-mail::message>
# Order Confirmed

We have received your payment for Order No. <strong>{{ $order->id }}</strong>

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
