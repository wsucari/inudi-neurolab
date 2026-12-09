<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Classroom extends Model {
    protected $fillable = ['teacher_id','academic_program_id','academic_period_id','name','section'];
    public function program() { return $this->belongsTo(AcademicProgram::class, 'academic_program_id'); }
    public function period() { return $this->belongsTo(AcademicPeriod::class, 'academic_period_id'); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
}
