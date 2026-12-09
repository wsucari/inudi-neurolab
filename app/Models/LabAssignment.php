<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabAssignment extends Model {
    protected $fillable = ['classroom_id','lab_slug','title','instructions','starts_at','due_at','max_attempts','max_score','status'];
    protected $casts = ['starts_at'=>'datetime','due_at'=>'datetime','max_attempts'=>'integer','max_score'=>'integer'];
    public function classroom() { return $this->belongsTo(Classroom::class); }
    // El estado temporal se calcula, no se guarda como un dato obsoleto.
    public function availability(): string {
        if ($this->status !== 'published') return 'retirada';
        if (!$this->classroom->active) return 'aula inactiva';
        if (!config('neurolab_labs.labs.'.$this->lab_slug.'.published', false)) return 'laboratorio no disponible';
        if (now()->lt($this->starts_at)) return 'programada';
        if (now()->gt($this->due_at)) return 'vencida';
        return 'disponible';
    }
}
