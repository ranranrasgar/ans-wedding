@extends('legal._layout', [
    'title' => \App\Support\SiteContent::text('legal_privacy_title'),
    'updatedAt' => \App\Support\SiteContent::text('legal_privacy_updated'),
    'intro' => \App\Support\SiteContent::text('legal_privacy_intro'),
])

@section('legal')
{!! \App\Support\SiteContent::renderLegalHtml('legal_privacy_body', \App\Models\Booking::DP_PERCENT) !!}
@endsection
