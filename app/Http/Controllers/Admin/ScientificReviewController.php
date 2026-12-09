<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Neurolab\ScientificReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ScientificReviewController extends Controller
{
    public function index()
    {
        $modules=[];
        foreach(config('neurolab_labs.labs',[]) as $slug=>$lab)if($lab['published']??false)$modules[$slug]=['lab'=>$lab]+ScientificReview::state($slug);
        return view('admin.scientific-reviews',compact('modules'));
    }

    public function store(Request $request, string $module)
    {
        abort_unless(config('neurolab_labs.labs.'.$module.'.published'),404);
        $data=$request->validate(['content_hash'=>'required|string|size:64','status'=>['required',Rule::in(['pending','reviewed'])],
            'reviewer_name'=>'nullable|required_if:status,reviewed|string|max:255',
            'credentials'=>'nullable|required_if:status,reviewed|string|max:500',
            'references'=>'nullable|required_if:status,reviewed|string|max:6000','notes'=>'nullable|string|max:6000',
            'confirm'=>$request->input('status')==='reviewed'?'required|accepted':'nullable']);
        abort_unless(hash_equals(ScientificReview::version($module),$data['content_hash']),409,'El contenido cambió. Revise la nueva versión antes de registrar la revisión.');
        unset($data['confirm']);
        DB::table('scientific_reviews')->updateOrInsert(['module_slug'=>$module,'content_hash'=>$data['content_hash']],$data+['recorded_by'=>$request->user()->id,'reviewed_at'=>$data['status']==='reviewed'?now():null,'created_at'=>now(),'updated_at'=>now()]);
        $request->attributes->set('neurolab.audit_refs',['scientific_review'=>(int)DB::table('scientific_reviews')->where('module_slug',$module)->where('content_hash',$data['content_hash'])->value('id')]);
        return back()->with('success','Declaración de revisión registrada para esta versión.');
    }
}
