@component('mail::message')
# Chatbot visitor shared contact details

**Name:** {{ $contact['name'] }}

**Email:** {{ $contact['email'] }}

@if(!empty($contact['phone']))
**Phone:** {{ $contact['phone'] }}
@endif

@if($inquiry)
**Original inquiry:**  
{{ $inquiry->question }}

**Assistant answer:**  
{{ $inquiry->answer }}
@endif

Please reach out and continue the conversation.

Thanks,  
{{ config('app.name') }}
@endcomponent

