@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    @include('components.hero')

    <!-- Tentang & Portal Program Section -->
    @include('components.about')

    <!-- Kegiatan Section -->
    @include('components.kegiatan')

    <!-- Galeri Section -->
    @include('components.galeri')
@endsection
