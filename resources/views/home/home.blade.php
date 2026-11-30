
@extends('layouts.app')

@section('title', 'EcoCycle | Home')

@section('content')
    @include('components.navbar')
    @include('components.hero')
    @include('components.about')
    @include('components.choose-path')
@endsection
