@extends('layouts.app')

@section('header_overlay', '1')

@section('content')
    @include('sections.home.hero')
    @include('sections.home.work')
    @include('sections.home.about')
    @include('sections.home.contact')
@endsection
