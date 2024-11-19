<x-mail::message>

# Contact Form

<strong>Full Name:</strong> {{ $contact['name'] }}<br>
<strong>Email:</strong> {{ $contact['email'] }}<br>
<strong>Phone Number:</strong> {{ $contact['phone'] }}<br>
<strong>Subject:</strong> {{ $contact['subject'] }}<br>
<strong>Message:</strong> {{ $contact['content'] }}<br>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
