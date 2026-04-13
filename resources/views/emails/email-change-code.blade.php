<x-mail::message>
# Verify your new email address

Use this verification code to confirm your email change:

<h2 style="letter-spacing:4px;font-family:monospace">{{ $code }}</h2>

This code expires in {{ $expiresMinutes }} minutes.

If you did not request this change, you can safely ignore this email.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
