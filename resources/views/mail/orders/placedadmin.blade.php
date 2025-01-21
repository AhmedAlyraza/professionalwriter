<x-mail::message>
# Unpaid Order..!

ORDER ID: <strong>{{ $order->id }}</strong>

# Customer Details

Full name: <strong>{{ $order->full_name }}</strong><br>
Email: <strong>{{ $order->email }}</strong>

# Order Details

<strong>Type of Paper:</strong> {{ $orderinfo->type_of_paper }}<br>
<strong>Type of Service:</strong> {{ $orderinfo->type_of_service }}<br>
<strong>Urgency:</strong> {{ $orderinfo->urgency }}<br>
<strong>Quality Level:</strong> {{ $orderinfo->quality_level }}<br>
<strong>Software Service:</strong> {{ $orderinfo->software_service }}<br>
<strong>No of Pages:</strong> {{ $orderinfo->no_of_pages }}<br>
<strong>Plagiarism Report:</strong> {{ $orderinfo->plagiarism_report }}

# Additional Information

<strong>Subject Area:</strong> {{ $orderinfo->subject_area }}<br>
<strong>Your Topic:</strong> {{ $orderinfo->your_topic }}<br>
<strong>Academic Level:</strong> {{ $orderinfo->academic_level }}<br>
<strong>Writing Style:</strong> {{ $orderinfo->writing_style }}<br>
<strong>Preferred Language:</strong> {{ $orderinfo->preferred_language }}<br>
<strong>Required References:</strong> {{ $orderinfo->required_references }}<br>
<strong>How Did You Find Us?</strong> {{ $orderinfo->find_us }}<br>
<strong>Detailed Instructions:</strong> {{ $orderinfo->detailed_instructions }}


@if ($attach_files)

# File Attachment

@foreach ($attach_files as $attach_file)
<x-mail::button :url="urldecode(url('storage', $attach_file))">
View File
</x-mail::button>
@endforeach

@endif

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
