<?php

namespace App\Services\Neurolab;

use Illuminate\Validation\ValidationException;

/** Authoritative answer keys, shared with the existing educational activities. */
final class AutoevaluationQuestions
{
    public static function definition(string $slug): ?array
    {
        $static = [
            'neurona-intro' => ['#nl-quiz', ['q1'=>'a','q2'=>'b','q3'=>'a']],
            'atlas-cerebral' => ['#atlas-quiz', ['q1'=>'occipital','q2'=>'cerebelo','q3'=>'tronco']],
            'neurona-3d' => ['#n3-quiz', ['0','1','2','0']],
            'potencial-accion' => ['#ap-quiz', ['1','0','1','2']],
            'sinapsis' => ['#syn-quiz', ['0','1','1','2','0']],
            'vision' => ['#vis-quiz', ['q1'=>'a','q2'=>'b','q3'=>'a','q4'=>'b']],
            'neurotransmisores' => ['#n36-quiz', ['b','a','b','a','b','a']],
            'sistema-nervioso' => ['#n35-quiz', ['dorsal','alpha','ganglion','sweat','mixed']],
            'audicion' => ['#hear-quiz', ['0','1','2','0'], 'hear-q', '#hear-grade'],
            'lenguaje' => ['#lang-quiz', ['1','0','1','0','0','1'], 'lang-q', '#lang-grade'],
            'emociones' => ['#em-quiz', ['0','1','0','0'], 'em-q', '#em-grade'],
            'plasticidad' => ['#pl-quiz', ['0','1','0','1'], 'pl-q', '#pl-grade'],
        ];
        if (isset($static[$slug])) {
            [$selector, $keys] = $static[$slug];
            $prefix = $static[$slug][2] ?? 'q';
            $answers = array_is_list($keys) ? array_combine(array_map(fn($i)=>$prefix.$i, array_keys($keys)), $keys) : $keys;
            return self::make($slug, $selector, $answers, $static[$slug][3] ?? null);
        }
        $catalogs = [
            'neurodesarrollo'=>[37,'#d37-quiz','q'],
            'lateralizacion'=>[38,'#lat-quiz','latq'],
            'neurobiologia-aprendizaje'=>[39,'#learn-quiz','learnq'],
            'sueno-circadiano'=>[40,'#sl-quiz','slq'],
            'estres-cognicion'=>[41,'#sl-quiz','slq'],
            'motivacion-recompensa'=>[42,'#rw-quiz','rwq'],
            'cognicion-superior'=>[43,'#c43-quiz','c43q'],
            'neuroeducacion-inclusiva'=>[44,'#d44-quiz','d44q'],
            'conduccion-nerviosa'=>[48,'.nf-quiz','q'],
            'redes-neuronales-biologicas'=>[49,'.nf-quiz','q'],
            'eeg-simulado'=>[50,'.nf-quiz','q'],
            'sistema-somatosensorial'=>[51,'.nf-quiz','q'],
            'sistema-olfativo'=>[52,'.nf-quiz','q'],
            'sistema-gustativo'=>[53,'.nf-quiz','q'],
            'sistema-vestibular'=>[54,'.nf-quiz','q'],
            'integracion-multisensorial'=>[55,'.nf-quiz','q'],
            'condicionamiento'=>[56,'.nf-quiz','q'],
            'formacion-habitos'=>[57,'.nf-quiz','q'],
            'emocion-memoria'=>[58,'.nf-quiz','q'],
            'neurociencias-lectura'=>[59,'.ed-quiz','q'],
            'neurociencias-escritura'=>[60,'.ed-quiz','q'],
            'neurociencias-matematicas'=>[61,'.ed-quiz','q'],
            'aprendizaje-autorregulado'=>[62,'.ed-quiz','q'],
        ];
        if (isset($catalogs[$slug])) {
            [$number,$selector,$prefix] = $catalogs[$slug];
            $data = json_decode(file_get_contents(public_path("neurolab/images/$number/catalog.json")), true, 512, JSON_THROW_ON_ERROR);
            $questions = $number === 37 ? $data : $data['quiz'];
            $answers = [];
            foreach ($questions as $i=>$question) {
                $answers[$prefix.$i] = (string) ($question['correct'] ?? $question[($number>=48 && $number<=58) ? 3 : 2]);
            }
            return self::make($slug, $selector, $answers);
        }
        if ($slug === 'nervios-craneales') {
            $data = json_decode(file_get_contents(public_path('neurolab/na623/catalog.json')), true, 512, JSON_THROW_ON_ERROR);
            $answers = []; foreach ($data['nerves'] as $i=>$nerve) $answers['q'.$i] = $nerve['id'];
            return self::make($slug, '#na-quiz', $answers);
        }
        if ($slug === 'atlas-cerebral-avanzado') {
            $answers = []; foreach (config('neurolab_atlas.structures') as $i=>$structure) $answers['q'.$i] = $structure['id'];
            return self::make($slug, '#aa-evidence-quiz', $answers);
        }
        return null;
    }

    private static function make(string $slug, string $selector, array $answers, ?string $trigger = null): array
    {
        return ['selector'=>$selector, 'trigger'=>$trigger, 'answers'=>$answers,
            'version'=>hash('sha256', json_encode([$slug,$answers], JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR))];
    }

    public static function contract(string $slug): ?array
    {
        $quiz = self::definition($slug);
        return $quiz ? ['module'=>$slug,'selector'=>$quiz['selector'],'trigger'=>$quiz['trigger'],'fields'=>array_keys($quiz['answers']),'version'=>$quiz['version']] : null;
    }

    public static function score(string $slug, string $version, array $answers): array
    {
        $quiz = self::definition($slug);
        abort_unless($quiz, 422, 'Este laboratorio no tiene un cuestionario registrable.');
        abort_unless(hash_equals($quiz['version'], $version), 409, 'El cuestionario cambió. Recargue la página antes de responder.');
        if (array_diff(array_keys($answers), array_keys($quiz['answers'])) || array_diff(array_keys($quiz['answers']), array_keys($answers))) {
            throw ValidationException::withMessages(['answers'=>'Responda todas las preguntas del cuestionario.']);
        }
        $score = 0;
        foreach ($quiz['answers'] as $key=>$expected) {
            if (!is_string($answers[$key]) || $answers[$key] === '' || mb_strlen($answers[$key])>500) {
                throw ValidationException::withMessages(['answers'=>'Seleccione una respuesta válida en cada pregunta.']);
            }
            $score += (int) hash_equals((string)$expected, $answers[$key]);
        }
        return ['score'=>$score,'max_score'=>count($quiz['answers']), 'feedback'=>"Resultado calculado en el servidor: $score de ".count($quiz['answers']).' respuestas correctas.'];
    }
}
