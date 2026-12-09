@extends('layouts.app')
@section('title','Editar pregunta | INUDI NeuroLab')
@section('content')
<main class="container"><a href="{{ route('teacher.questions.index') }}">Volver al banco</a><section class="card"><h1>Editar pregunta</h1><form method="POST" action="{{ route('teacher.questions.update',$item->id) }}">@method('PATCH') @include('questions.form')</form></section></main>
@endsection
