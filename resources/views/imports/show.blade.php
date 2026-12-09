@extends('layouts.app')
@section('content')
<main class="container"><a href="{{ route($admin?'admin.imports.index':'teacher.imports.index') }}">Volver al historial</a><h1>Solicitud #{{ $batch->id }}</h1><p>{{ count($rows) }} estudiantes · {{ ['draft'=>'Borrador','pending'=>'Pendiente','approved'=>'Aprobada','rejected'=>'Rechazada'][$batch->status] ?? $batch->status }}</p>
<section class="card"><div class="table-wrapper"><table><thead><tr><th>Documento</th><th>Apellidos</th><th>Nombres</th><th>Correo</th></tr></thead><tbody>@foreach($rows as $row)<tr><td>{{ $row['document_number'] }}</td><td>{{ $row['last_names'] }}</td><td>{{ $row['first_names'] }}</td><td>{{ $row['email'] }}</td></tr>@endforeach</tbody></table></div></section><br>
@if(!$admin && $batch->status==='draft')<form method="POST" action="{{ route('teacher.imports.submit',$batch->id) }}">@csrf<button class="btn">Enviar al administrador</button></form>@endif
@if($admin && $batch->status==='pending')<form method="POST" action="{{ route('admin.imports.review',$batch->id) }}">@csrf<p>Compruebe los datos antes de aprobar. Las cuentas nuevas quedarán pendientes de activación.</p><button class="btn" name="decision" value="approved">Aprobar matrícula</button> <button class="btn" name="decision" value="rejected">Rechazar</button></form>@endif
</main>
@endsection
