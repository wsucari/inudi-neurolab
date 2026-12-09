/* Captura progresiva de autoevaluaciones; no modifica su cálculo ni envío local. */
(() => {
    'use strict';
    const endpoint = document.querySelector('meta[name="neurolab-autoevaluation-url"]')?.content;
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const match = location.pathname.match(/^\/laboratorios\/([a-z0-9-]+)\/?$/);
    if (!endpoint || !token || !match) return;

    function resultFrom(form) {
        const scope = form.closest('section') || form;
        const preferred = [...scope.querySelectorAll('[id$="-score"],.nf-score,.ed-score,[id$="-answer"],[id$="-feedback"],output')];
        const texts = [...preferred.map(el => el.textContent), scope.innerText];
        for (const text of texts) {
            const found = String(text || '').match(/(?:^|\s)(\d+)\s*(?:\/|de)\s*(\d+)(?=\s|\.|$)/i);
            if (found && Number(found[2]) > 0 && Number(found[1]) <= Number(found[2])) return [Number(found[1]), Number(found[2])];
        }
        return null;
    }

    function feedbackFrom(form) {
        const scope = form.closest('section') || form;
        const lines = [...scope.querySelectorAll('output,[id*="feedback"],[class*="feedback"]')]
            .map(el => el.textContent.trim()).filter(Boolean);
        return [...new Set(lines)].join('\n').slice(0, 6000);
    }

    async function record(form) {
        const result = resultFrom(form);
        if (!result) return;
        let status = form.querySelector('.nl-evidence-status');
        if (!status) { status = document.createElement('p'); status.className = 'nl-evidence-status'; status.setAttribute('role','status'); form.append(status); }
        status.textContent = 'Registrando evidencia…';
        try {
            const response = await fetch(endpoint, {
                method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':token},
                body:JSON.stringify({module:match[1],score:result[0],max_score:result[1],feedback:feedbackFrom(form)})
            });
            if (!response.ok) throw new Error('No se pudo registrar');
            const data = await response.json();
            status.replaceChildren(document.createTextNode(`Evidencia ${data.code} registrada (${data.percentage.toFixed(2)}%). `));
            const link = document.createElement('a'); link.href=data.pdf_url; link.textContent='Descargar PDF'; status.append(link);
        } catch (_) { status.textContent='La autoevaluación fue calculada, pero la evidencia no pudo registrarse. Intente nuevamente.'; }
    }

    document.addEventListener('submit', event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !/(^|[-_])(quiz|autoevaluacion)([-_]|$)/i.test(form.id+' '+form.className)) return;
        setTimeout(() => record(form), 40);
    });
})();
