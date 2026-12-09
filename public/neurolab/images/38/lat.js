// Modelo didactico de campos visuales; no mide dominancia individual.
(function(){
function hemisphere(field){if(field==='izquierdo')return 'derecho';if(field==='derecho')return 'izquierdo';throw new RangeError('Campo invalido');}
if(typeof module!=='undefined'&&module.exports)module.exports={hemisphere};
if(typeof document==='undefined')return;
const root=document.getElementById('lat38');if(!root)return;
const field=root.querySelector('#lat-field'),answer=root.querySelector('#lat-answer'),result=root.querySelector('#lat-result');
function render(){const f=field.value,h=hemisphere(f);root.querySelectorAll('[data-field]').forEach(e=>e.classList.toggle('active',e.dataset.field===f));root.querySelectorAll('[data-hemi]').forEach(e=>e.classList.toggle('active',e.dataset.hemi===h));result.textContent='Campo '+f+' → corteza visual del hemisferio '+h+'. Ambos ojos contribuyen en la zona binocular.';}
field.addEventListener('change',render);render();
root.querySelector('#lat-quiz').addEventListener('submit',e=>{e.preventDefault();let n=0;for(const q of e.target.querySelectorAll('fieldset')){const v=q.querySelector('input:checked');const ok=v&&v.value===q.dataset.correct;n+=ok?1:0;q.querySelector('output').textContent=ok?'Correcto. '+q.dataset.explanation:'Revise: '+q.dataset.explanation;}answer.textContent=n+'/'+e.target.querySelectorAll('fieldset').length+' respuestas correctas.';});
})();
