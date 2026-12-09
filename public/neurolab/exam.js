/* Server drafts, sequential saves and final submission share one revision. */
(()=>{
 'use strict';const form=document.getElementById('exam-form');if(!form)return;
 const status=document.getElementById('exam-save-status'),clock=document.getElementById('exam-clock');
 const token=form.querySelector('input[name="_token"]').value;
 let revision=Number(form.dataset.revision),dirty=false,timer,pending=Promise.resolve(),submitting=false,closed=false;
 const deadline=performance.now()+Number(clock.dataset.seconds)*1000;
 function answers(){const result={};for(const [name,value]of new FormData(form)){const match=name.match(/^answer\[(\d+)\](\[\])?$/);if(!match)continue;if(match[2])(result[match[1]]??=[]).push(value);else result[match[1]]=value;}return result;}
 async function request(url,method,body){const res=await fetch(url,{method,headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':token},body:JSON.stringify(body)});const data=await res.json().catch(()=>({}));if(!res.ok)throw Error(res.status===419?'La sesión venció. Conserve esta página y vuelva a iniciar sesión en otra pestaña.':res.status===429?'Hay demasiadas solicitudes. Espere un momento y vuelva a guardar.':res.status>=500?'El servidor no pudo guardar el avance. Mantenga esta página abierta y reintente.':data.errors?Object.values(data.errors).flat()[0]:data.message||'No hay conexión. Mantenga esta página abierta y reintente.');return data;}
 function save(){
  pending=pending.catch(()=>{}).then(async()=>{
   if(!dirty||closed)return;
   const data=answers(),fingerprint=JSON.stringify(data);status.textContent='Guardando avance…';
   const saved=await request(form.dataset.saveUrl,'PUT',{answer:data,revision});
   revision=saved.revision;
   if(saved.closed){closed=true;dirty=false;location.reload();return;}
   dirty=JSON.stringify(answers())!==fingerprint;
   status.textContent=dirty?'Hay cambios pendientes de guardar…':'Avance guardado a las '+new Date(saved.saved_at).toLocaleTimeString('es-PE')+'.';
  }).catch(error=>{status.textContent=error.message+' Use Guardar avance para reintentar.';throw error;});
  return pending;
 }
 function changed(){dirty=true;status.textContent='Cambios pendientes de guardar…';clearTimeout(timer);timer=setTimeout(()=>save().catch(()=>{}),400);}
 form.addEventListener('input',changed);form.addEventListener('change',changed);
 document.getElementById('exam-save').addEventListener('click',()=>{dirty=true;save().catch(()=>{});});
 async function submit(){if(submitting||closed)return;submitting=true;clearTimeout(timer);status.textContent='Entregando evaluación…';try{await pending.catch(()=>{});const result=await request(form.action,'POST',{answer:answers()});dirty=false;closed=true;location.assign(result.redirect);}catch(error){status.textContent=error.message+' Sus respuestas siguen en esta página.';submitting=false;}}
 form.addEventListener('submit',e=>{e.preventDefault();submit();});
 window.addEventListener('beforeunload',e=>{if(dirty&&!closed){e.preventDefault();e.returnValue='';}});
 window.addEventListener('online',()=>{if(dirty)save().catch(()=>{});});
 document.addEventListener('visibilitychange',()=>{if(document.hidden&&dirty&&!submitting)save().catch(()=>{});});
 setInterval(()=>{if(dirty&&!submitting)save().catch(()=>{});},15000);
 function tick(){const seconds=Math.max(0,Math.ceil((deadline-performance.now())/1000));clock.textContent=`Tiempo restante: ${Math.floor(seconds/60)}:${String(seconds%60).padStart(2,'0')}`;if(seconds===0){clearInterval(interval);status.textContent='Terminó el plazo. Entregando el último avance guardado…';submit();}}
 const interval=setInterval(tick,1000);tick();
})();
