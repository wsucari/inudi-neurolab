@extends('layouts.app')
@section('title','Panel docente | INUDI NeuroLab')
@section('content')
<main class="container"><p class="accent">GESTIÓN ACADÉMICA</p><h1>Bienvenido, {{ auth()->user()->name }}</h1><p class="muted">{{ auth()->user()->institution }}</p>
@include('components.dashboard-cards')
<div class="nl-page-actions"><a class="btn" href="{{ route('labs.index') }}">Explorar biblioteca científica</a><a class="btn" href="{{ route('atlas.advanced.index') }}">Abrir atlas cerebral avanzado</a></div></main>
@endsection
