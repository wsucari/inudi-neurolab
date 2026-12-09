<section class="grid" aria-label="Accesos a mi espacio académico">
@foreach($cards as $card)
<a class="card nl-dashboard-link" href="{{ route($card['route']) }}"><h2>{{ $card['label'] }}</h2>@if($card['value']!==null)<strong class="metric">{{ $card['value'] }}</strong>@endif<p>{{ $card['description'] }}</p><span class="accent">Abrir →</span></a>
@endforeach
</section>
