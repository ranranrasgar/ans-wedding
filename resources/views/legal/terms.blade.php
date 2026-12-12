@php
    $dp = \App\Models\Booking::DP_PERCENT;
@endphp
@extends('legal._layout', [
    'title' => \App\Support\SiteContent::text('legal_terms_title'),
    'updatedAt' => \App\Support\SiteContent::text('legal_terms_updated'),
    'intro' => \App\Support\SiteContent::text('legal_terms_intro'),
])

@section('legal')
{!! \App\Support\SiteContent::renderLegalHtml('legal_terms_body', $dp) !!}
@endsection
