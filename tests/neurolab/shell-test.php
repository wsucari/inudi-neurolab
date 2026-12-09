<?php
// Comprobaciones estructurales de la plantilla; no sustituyen la compilación Blade.
$root = dirname(__DIR__, 2);
$view = file_get_contents($root.'/resources/views/layouts/app.blade.php');
$routes = ['admin.dashboard','admin.academic.index','admin.imports.index','admin.students.index','admin.audit.index','teacher.dashboard','teacher.classrooms.index','teacher.imports.index','teacher.analytics.index','teacher.assignments.index','teacher.attempts.index','teacher.questions.index','teacher.question-import.index','teacher.exams.index','teacher.grades.index','teacher.research.index','teacher.research-stats.index','teacher.reports.index','student.dashboard','student.classrooms.index','student.assignments.index','student.attempts.index','student.progress.index','student.exams.index','student.grades.index','student.reports.index','labs.index','home','dashboard','logout','login','register'];
$checks = [];
foreach ($routes as $route) $checks['ruta '.$route] = str_contains($view, "'".$route."'");
foreach (['if'=>'endif','auth'=>'endauth','foreach'=>'endforeach','php'=>'endphp'] as $a=>$b) {
    $checks['balance '.$a] = preg_match_all('/@'.$a.'\b/', $view) === preg_match_all('/@'.$b.'\b/', $view);
}
foreach (["@yield('content')","@stack('styles')","@stack('scripts')",'@csrf','aria-current="page"','Route::has($name)','nl-sidebar'] as $needle) $checks[$needle] = str_contains($view,$needle);
foreach (['shell.css','shell.js'] as $file) $checks[$file] = is_file($root.'/public/neurolab/'.$file);
foreach ($checks as $label=>$ok) if (!$ok) {fwrite(STDERR,"Fallo: $label\n");exit(1);}
echo count($checks)." comprobaciones estructurales: correctas.\n";
