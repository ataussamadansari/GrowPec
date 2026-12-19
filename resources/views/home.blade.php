@extends('layouts.app')

@section('title', $siteSettings['general.seo_title'] ?? 'GrowPec - Your Career Deserves A Better College | Admission Guidance')
@section('meta_description', $siteSettings['general.site_description'] ?? '')

@push('styles')
    @vite(['resources/css/pages/home.css'])
@endpush

@section('content')
    @include('home.partials.hero')
    @include('home.partials.partners')
    @include('home.partials.discovery')
    @include('home.partials.college-sections')
    @include('home.partials.leadership')
    @include('home.partials.cities-and-why')
    @include('home.partials.programs')
    @include('home.partials.reviews')
@endsection

@push('scripts')
    @php
        $hasReviewErrors = $errors->hasAny(['reviewer_name', 'email', 'rating', 'review', 'website_hp']);
    @endphp
    <script>
        window.GP_HOME_CONFIG = {
            liveSearchUrl: @json(route('api.liveSearch')),
            collegeBaseUrl: @json(url('/college')),
            regularCollegesUrl: @json(route('colleges.regular')),
            writeReviewUrl: @json(route('website.reviews.write')),
            hasReviewErrors: @json($hasReviewErrors),
        };
    </script>
    @vite(['resources/js/pages/home.js'])
@endpush
