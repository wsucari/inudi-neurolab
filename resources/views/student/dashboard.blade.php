@extends('layouts.app')
@section('title','Panel estudiante | INUDI NeuroLab')
@section('content')
<main class="container"><p class="accent">ESPACIO DE APRENDIZAJE</p><h1>Bienvenido, {{ auth()->user()->name }}</h1><p>Consulte sus actividades disponibles, continúe sus evaluaciones y revise su progreso.</p>
@include('components.dashboard-cards')
</main>
@endsection
