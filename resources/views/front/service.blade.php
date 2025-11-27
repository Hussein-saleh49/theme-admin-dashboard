@extends('front.master')
@section('title', 'services')
@section('service-active', 'active')
@section('content')
@section('hero')
    @include('front.partials.item', [
        'title' => View::yieldContent('title'),
    ])
@endsection

<!-- Navbar & Hero End -->


<x-front-services-component></x-front-services-component>


<!-- Testimonial Start -->
<x-front-testmonials-component></x-front-testmonials-component>
<!-- Testimonial End -->
@endsection
