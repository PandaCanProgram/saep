<x-mail::message>
# New website inquiry

A visitor has contacted the SAEP Secretariat.

**Name:** {{ $inquiry->name }}

**Email:** {{ $inquiry->email }}

**Subject:** {{ $inquiry->subject }}

## Message

<p style="white-space: pre-line">{{ $inquiry->message }}</p>

Reply to this email to respond directly to the visitor.

SAEP Website
</x-mail::message>
