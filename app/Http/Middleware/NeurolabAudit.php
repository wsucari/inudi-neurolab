<?php
namespace App\Http\Middleware;

use App\Services\Neurolab\AuditPolicy;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final class NeurolabAudit
{
    // El middleware web debe ejecutarse despues de iniciar la sesion.
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route()?->getName();
        $method = $request->method();
        if (!AuditPolicy::records($route,$method)) return $next($request);
        $before = $request->user();
        // Laravel convierte excepciones de ruta en respuestas dentro del pipeline.
        $response = $next($request);
        $actor = $before ?? $request->user();
        $refs=[];
        foreach ($request->route()?->parameters() ?? [] as $name=>$value) {
            if (!in_array($name,['user','id','assignment','attempt','exam','participant','result'],true)) continue;
            $id=$value instanceof \Illuminate\Database\Eloquent\Model ? $value->getKey() : $value;
            if (is_numeric($id) && (int)$id>0) $refs[$name]=(int)$id;
        }
        foreach ($request->attributes->get('neurolab.audit_refs',[]) as $name=>$id) {
            if (in_array($name,['autoevaluation','scientific_review','assignment','protocol'],true) && is_int($id) && $id>0) $refs[$name]=$id;
        }
        try {
            DB::table('neurolab_audit_events')->insert([
                'actor_id'=>$actor?->id,
                'actor_role'=>AuditPolicy::role($actor?->role),
                'route_name'=>$route,
                'http_method'=>$method,
                'http_status'=>$response->getStatusCode(),
                'occurred_at'=>now(),
                'resource_refs'=>$refs ? json_encode($refs,JSON_THROW_ON_ERROR) : null,
            ]);
        } catch (\Throwable $e) {
            // No registrar la excepcion ni sus datos potencialmente sensibles.
            Log::warning('NeuroLab: no se pudo persistir un evento de auditoria.');
        }
        // Los datos privados no deben almacenarse en caches compartidas.
        if ($actor || preg_match('/^(admin|teacher|student|labs|atlas)\./',$route)) {
            $response->headers->set('Cache-Control','private, no-store');
        }
        return $response;
    }
}
