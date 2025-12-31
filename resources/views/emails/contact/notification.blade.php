@php
    $serviceLine = $contact->service ? 'Service of Interest: ' . $contact->service : null;
    $companyLine = $contact->company ? 'Company: ' . $contact->company : null;
    $phoneLine = $contact->phone ? 'Phone: ' . $contact->phone : null;
@endphp

<p>You have received a new contact enquiry from {{ $contact->name }}.</p>

<ul>
    <li><strong>Name:</strong> {{ $contact->name }}</li>
    <li><strong>Email:</strong> {{ $contact->email }}</li>
    @if ($phoneLine)
        <li><strong>Phone:</strong> {{ $contact->phone }}</li>
    @endif
    @if ($companyLine)
        <li><strong>Company:</strong> {{ $contact->company }}</li>
    @endif
    @if ($serviceLine)
        <li><strong>Service of Interest:</strong> {{ $contact->service }}</li>
    @endif
    <li><strong>Consent:</strong> {{ $contact->consent ? 'Yes' : 'No' }}</li>
    <li><strong>Submitted at:</strong> {{ $contact->created_at->format('M d, Y H:i') }}</li>
    <li><strong>IP Address:</strong> {{ $contact->ip_address ?? 'n/a' }}</li>
</ul>

<p><strong>Message</strong></p>
<p>{{ $contact->message }}</p>
