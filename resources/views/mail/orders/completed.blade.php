<x-mail::message>
# Order Completed

Your order has been completed<br>
Order No. <strong>{{ $order->id }}</strong>

@if ($files_by_admin)

# File Attachment

@foreach ($files_by_admin as $file_by_admin)
<x-mail::button :url="urldecode(url('storage', $file_by_admin))">
View File
</x-mail::button>
@endforeach

@endif

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
