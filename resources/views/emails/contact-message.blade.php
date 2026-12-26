<!DOCTYPE html>
<html lang="en">
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; padding: 20px;">
    <h2>New message from the {{ config('site.name') }} website</h2>
    <p><strong>Name:</strong> {{ $contactMessage->name }}<br>
        <strong>Email:</strong> {{ $contactMessage->email }}<br>
        <strong>Subject:</strong> {{ $contactMessage->subject }}</p>
    <p style="white-space: pre-line;">{{ $contactMessage->message }}</p>
    <p style="font-size: 13px; color: #666;">Reply to this email to answer {{ $contactMessage->name }}. The message is also in the admin area.</p>
</body>
</html>
