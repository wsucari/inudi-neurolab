// Interacción local: no recoge datos personales ni genera notas oficiales.
(() => {
    'use strict';
    const root = document.getElementById('nl-neuron');
    if (!root) return;
    const explanations = {
        dendritas: 'Dendritas: reciben gran parte de las señales de entrada de otras células.',
        soma: 'Soma: contiene el núcleo y gran parte de los orgánulos celulares; participa en la integración de señales.',
        axon: 'Axón: conduce potenciales de acción hacia las regiones terminales.',
        terminales: 'Terminales axónicas: establecen contactos con células diana; en las sinapsis químicas liberan neurotransmisores.'
    };
    const buttons = root.querySelectorAll('[data-part]');
    buttons.forEach(button => button.addEventListener('click', () => {
        const part = button.dataset.part;
        buttons.forEach(b => b.setAttribute('aria-pressed', String(b === button)));
        root.querySelectorAll('[data-region]').forEach(region => {
            region.classList.toggle('nl-dim', region.dataset.region !== part);
        });
        document.getElementById('nl-explanation').textContent = explanations[part];
    }));
    const quiz = document.getElementById('nl-quiz');
    const result = document.getElementById('nl-result');
    quiz.addEventListener('submit', event => {
        event.preventDefault();
        const data = new FormData(quiz);
        const answers = {q1:'a', q2:'b', q3:'a'};
        const incorrect = Object.keys(answers).filter(k => data.get(k) !== answers[k]);
        result.textContent = `${3 - incorrect.length}/3 respuestas correctas. ` + (incorrect.length ? `Revise las preguntas ${incorrect.map(k => k.slice(1)).join(', ')}. Puede volver a intentarlo.` : '¡Actividad completada!');
    });
    quiz.addEventListener('reset', () => { result.textContent = ''; });
})();
