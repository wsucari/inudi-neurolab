<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
final class AuditController extends Controller
{
    public function index(Request $request) {
        abort_unless($request->user()?->role === 'admin' && $request->user()?->status === 'active',403);
        $filters = $request->validate(['actor'=>'nullable|integer|min:1','role'=>'nullable|in:admin,teacher,student','status'=>'nullable|in:2,3,4,5']);
        $query = DB::table('neurolab_audit_events');
        if (!empty($filters['actor'])) $query->where('actor_id',$filters['actor']);
        if (!empty($filters['role'])) $query->where('actor_role',$filters['role']);
        if (!empty($filters['status'])) $query->whereBetween('http_status',[(int)$filters['status']*100,(int)$filters['status']*100+99]);
        $events = $query->orderByDesc('id')->paginate(50)->withQueryString();
        return response()->view('admin.audit.index',compact('events','filters'))->header('Cache-Control','private, no-store');
    }
}
