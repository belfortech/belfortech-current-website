@component('mail::message')
# New AI chatbot inquiry

**Question:**  
{{ $inquiry->question }}

**Response provided:**  
{{ $inquiry->answer }}

@if(!empty($inquiry->meta))
    @php
        $contactMeta = $inquiry->meta['contact'] ?? null;
        $otherMeta = collect($inquiry->meta)->except('contact');
    @endphp

    @if($contactMeta)
**Visitor contact details:**  
- **Name:** {{ $contactMeta['name'] ?? 'N/A' }}  
- **Email:** {{ $contactMeta['email'] ?? 'N/A' }}  
@if(!empty($contactMeta['phone']))
- **Phone:** {{ $contactMeta['phone'] }}
@endif
    @endif

    @if($otherMeta->isNotEmpty())
**Metadata:**  
@foreach($otherMeta as $key => $value)
- **{{ \Illuminate\Support\Str::title(str_replace('_', ' ', $key)) }}:** {{ is_scalar($value) ? $value : json_encode($value) }}
@endforeach
    @endif
@endif

@if(!empty($history))
**Conversation history**
@foreach($history as $entry)
- {{ ucfirst($entry['role']) }}: {{ $entry['content'] }}
@endforeach
@endif

Thanks,  
{{ config('app.name') }}
@endcomponent
