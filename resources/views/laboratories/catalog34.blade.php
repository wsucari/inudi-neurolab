@extends('layouts.app')
@section('title','Biblioteca científica | INUDI NeuroLab')
@push('styles')
<link rel="stylesheet" href="{{ \App\Services\Neurolab\Assets::url('neurolab/catalog34.css') }}">
@endpush
@section('content')
<div class="nl34">
<header class="nl34-hero"><p class="nl34-kicker">INUDI NEUROLAB / FORMACIÓN UNIVERSITARIA</p><h1>Biblioteca científica</h1><p>Neurociencias, neuroeducación y experimentación. Explore el catálogo curricular por área, código y disponibilidad.</p><div class="nl34-metrics"><span><strong>{{ $total }}</strong> componentes</span><span><strong>{{ $accessible }}</strong> accesibles para su perfil</span><span><strong>{{ count($areas) }}</strong> áreas</span></div></header>
<nav class="nl34-areas" aria-label="Áreas científicas">
@foreach($areas as $key => $area)
<a href="{{ route('labs.index',['category'=>$key]) }}" @if($category === $key) aria-current="page" @endif><span>{{ $key }}</span><strong>{{ $area['name'] }}</strong><small>{{ count($area['items']) }} componentes</small></a>
@endforeach
</nav>
<form method="GET" action="{{ route('labs.index') }}" class="nl34-filter">
<div><label for="nl34-q">Buscar por nombre o código</label><input id="nl34-q" name="q" value="{{ $q }}" maxlength="100" placeholder="Ej. memoria, NA-01"></div>
<div><label for="nl34-category">Área</label><select id="nl34-category" name="category"><option value="">Todas</option>@foreach($areas as $key=>$area)<option value="{{ $key }}" @selected($category === $key)>{{ $area['name'] }}</option>@endforeach</select></div>
<div><label for="nl34-availability">Disponibilidad</label><select id="nl34-availability" name="availability"><option value="">Todas</option>@foreach(['available'=>'Accesibles','integrated'=>'Integrados en otro laboratorio','planned'=>'Planificados','restricted'=>'Restringidos por perfil','missing'=>'No disponibles'] as $value=>$label)<option value="{{ $value }}" @selected($availability === $value)>{{ $label }}</option>@endforeach</select></div>
<button type="submit" class="nl34-action">Filtrar</button><a href="{{ route('labs.index') }}">Limpiar</a>
</form>
<p class="nl34-muted">{{ $results }} resultados · Un componente integrado abre el laboratorio que contiene la actividad; no es un módulo independiente.</p>
@forelse($filtered as $key=>$area)
<section class="nl34-section" aria-labelledby="nl34-{{ $key }}"><h2 id="nl34-{{ $key }}">{{ $area['name'] }}</h2><p class="nl34-muted">{{ $area['objective'] }}</p><div class="nl34-cards">
@foreach($area['items'] as $item)
<article class="nl34-card"><div class="nl34-meta"><span>{{ $item['code'] }}</span><span class="nl34-state nl34-{{ $item['state'] }}">{{ ['available'=>'Disponible','integrated'=>'Integrado','planned'=>'Planificado','restricted'=>'Solo docente','missing'=>'No disponible'][$item['state']] }}</span></div><h3>{{ $item['title'] }}</h3><p>{{ $item['objective'] }}</p>
@if($item['route'])<a class="nl34-action" href="{{ route($item['route'],$item['params']) }}">{{ $item['integrated'] ? 'Abrir laboratorio relacionado' : 'Abrir componente' }}</a>@else<p class="nl34-muted">{{ $item['state']==='planned' ? 'Contenido por desarrollar' : ($item['state']==='restricted' ? 'Acceso reservado al docente' : 'Verificar instalación o publicación') }}</p>@endif
</article>
@endforeach
</div></section>
@empty<p>No hay componentes que coincidan con la búsqueda.</p>@endforelse
@if($legacy)<aside class="nl34-legacy"><h2>Recurso complementario</h2><a href="{{ route('labs.show',['slug'=>'atlas-cerebral']) }}">Atlas cerebral original (modelo esquemático)</a></aside>@endif
<footer class="nl34-muted">Catálogo curricular, no certificación científica. Las tareas experimentales son educativas y no diagnósticas.</footer>
</div>
@endsection
