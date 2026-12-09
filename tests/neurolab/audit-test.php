<?php
require __DIR__.'/../../app/Services/Neurolab/AuditPolicy.php';
use App\Services\Neurolab\AuditPolicy as P;
$tests=[P::records('login.store','POST'),P::records('logout','POST'),P::records('teacher.grades.publish','POST'),P::records('student.exams.show','GET'),P::records('admin.audit.index','GET'),P::records('labs.show','GET'),!P::records(null,'GET'),!P::records('home','GET'),!P::records('teacher.secret?token=x','GET'),!P::records('teacher.exams.show','TRACE'),P::role('admin')==='admin',P::role('other')===null];
foreach($tests as $i=>$ok) if (!$ok) {fwrite(STDERR,'Fallo: '.($i+1).PHP_EOL);exit(1);}
echo count($tests).' comprobaciones de politica de auditoria: correctas.'.PHP_EOL;
