@extends('layouts.landingpage')

@section('title', 'EcoCycle | Give Your Clothes a Second Life')

@section('content')
    @include('components.navbar')
    @include('components.hero')
    @include('components.about')
    @include('components.how-it-works')
    @include('components.choose-path')
    @include('components.impact')
    @include('components.footer')
@endsection