<x-mail::message>
# New Account Created

Dear {{ $user->name }},

Thank you for creating account at <strong>Professional Writer</strong>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
