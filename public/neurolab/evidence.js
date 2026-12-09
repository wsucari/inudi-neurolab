/* Evidence sends versioned answers; the server calculates the score. */
(() => {
 'use strict';
 const endpoint=document.querySelector('meta[name="neurolab-autoevaluation-url"]')?.content;
 const token=document.querySelector('meta[name="csrf-token"]')?.content;
 const descriptor=document.getElementById('nl-evidence-contract');
 if(!endpoint||!token||!descriptor)return;
 const contract=JSON.parse(descriptor.textContent);
 let pending=false,submission=null,lastAnswers=null;
 const uuid=()=>crypto.randomUUID?crypto.randomUUID():'10000000-1000-4000-8000-100000000000'.replace(/[018]/g,c=>(Number(c)^crypto.getRandomValues(new Uint8Array(1))[0]&15>>Number(c)/4).toString(16));
 async function record(){
  const scope=document.querySelector(contract.selector);if(!scope||pending)return;
  let status=scope.querySelector('.nl-evidence-status');
  if(!status){status=document.createElement('p');status.className='nl-evidence-status';status.setAttribute('role','status');scope.append(status);}
  const answers={};
  for(const field of contract.fields){
   const controls=[...scope.querySelectorAll('[name="'+CSS.escape(field)+'"]')];
   const control=controls.find(c=>!['radio','checkbox'].includes(c.type)||c.checked);
   if(!control||control.value===''){status.textContent='Complete todas las respuestas para registrar la autoevaluación.';return;}
   answers[field]=control.value;
  }
  const fingerprint=JSON.stringify(answers);
  if(lastAnswers!==fingerprint){submission=uuid();lastAnswers=fingerprint;}
  pending=true;status.textContent='Guardando respuestas y calculando el resultado…';
  try{
   const attempt=document.querySelector('meta[name="neurolab-attempt"]')?.content;
   const response=await fetch(endpoint,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':token},body:JSON.stringify({module:contract.module,quiz_version:contract.version,answers,submission_id:submission,lab_attempt_id:attempt?Number(attempt):null})});
   const data=await response.json();
   if(!response.ok)throw Error(response.status===419?'La sesión venció. Inicie sesión de nuevo antes de registrar la evidencia.':response.status===429?'Se alcanzó el límite de envíos. Espere un minuto y reintente.':response.status>=500?'El servidor no pudo guardar la evidencia. Reintente en unos momentos.':data.errors?Object.values(data.errors).flat()[0]:data.message||'No se pudo guardar.');
   status.replaceChildren(document.createTextNode(`Resultado calculado en el servidor: ${data.score}/${data.max_score} (${data.percentage.toFixed(2)}%). `));
   const link=document.createElement('a');link.href=data.pdf_url;link.textContent='Descargar evidencia PDF';status.append(link);
   document.dispatchEvent(new CustomEvent('neurolab:evidence-saved',{detail:{module:contract.module,code:data.code,score:data.score,max_score:data.max_score}}));
  }catch(error){
   status.replaceChildren(document.createTextNode(error.message+' '));
   const retry=document.createElement('button');retry.type='button';retry.textContent='Reintentar guardado';retry.addEventListener('click',record);status.append(retry);
  }finally{pending=false;}
 }
 document.addEventListener('submit',event=>{if(event.target.matches(contract.selector)){event.preventDefault();record();}});
 if(contract.trigger)document.addEventListener('click',event=>{if(event.target.closest(contract.trigger))record();});
})();
