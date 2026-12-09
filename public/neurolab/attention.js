/* INUDI NeuroLab: tareas educativas originales, sin transmisión de datos. */
'use strict';
const AttentionModel=(()=>{
 const shuffle=(a,r=Math.random)=>{a=[...a];for(let i=a.length-1;i>0;i--){const j=Math.floor(r()*(i+1));[a[i],a[j]]=[a[j],a[i]];}return a;};
 const colors=['ROJO','AZUL','VERDE'];
 function plan(mode,r=Math.random){let a=[];
 if(mode==='stroop'){for(let i=0;i<3;i++)for(let j=0;j<4;j++){a.push({condition:'congruente',word:colors[i],target:colors[i]});a.push({condition:'incongruente',word:colors[(i+1+j%2)%3],target:colors[i]});}}
 if(mode==='search'){for(const n of [12,24])for(const present of [true,false])for(let i=0;i<6;i++){const cells=Array(n).fill('L');if(present)cells[Math.floor(r()*n)]='T';a.push({condition:`${n}_${present?'presente':'ausente'}`,cells,target:present?'SI':'NO'});}}
 if(mode==='sustain'){a=Array.from({length:40},(_,i)=>({condition:i<30?'go':'nogo',target:i<30?'RESPONDER':'ESPERAR'}));}
 if(mode==='reaction'){a=Array.from({length:12},()=>({condition:'simple',target:'RESPONDER',delay:900+Math.floor(r()*1800)}));}
 return shuffle(a,r);}
 function median(a){if(!a.length)return null;const b=[...a].sort((x,y)=>x-y),i=Math.floor(b.length/2);return b.length%2?b[i]:(b[i-1]+b[i])/2;}
 function score(t,response){if(response==='ANTICIPADA')return 'anticipacion';if(response==='SIN_RESPUESTA')return t.target==='ESPERAR'?'correcto':'omision';return response===t.target?'correcto':t.target==='ESPERAR'?'comision':'error';}
 return {plan,median,score};})();
if(typeof module!=='undefined'&&module.exports)module.exports=AttentionModel;
if(typeof document!=='undefined'){
 const $=id=>document.getElementById(id);const root=$('attention-lab');if(root){
 const mode=$('att-mode'),stim=$('att-stim'),actions=$('att-actions'),status=$('att-status');let rows=[],seq=[],idx=0,session=0,active=false,phase='',timer=0,frame=0,onset=0,currentMode='';
 const help={stroop:'24 ensayos. Indique el color de la tinta, no la palabra. Requiere distinguir rojo, azul y verde.',search:'24 ensayos. Indique si hay una T entre las L.',sustain:'40 ensayos. Responda solo ante GO; ante NO-GO espere. Ventana de 1200 ms.',reaction:'12 ensayos. Pulse cuando aparezca YA; no anticipe.'};
 function instructions(){$('att-help').textContent=help[mode.value];}mode.addEventListener('change',instructions);instructions();
 function button(label,fn){const b=document.createElement('button');b.type='button';b.className='btn';b.textContent=label;b.addEventListener('click',fn);actions.append(b);}
 function clear(){clearTimeout(timer);cancelAnimationFrame(frame);actions.replaceChildren();stim.replaceChildren();stim.style.color='';}
 function finish(message){clear();active=false;phase='';mode.disabled=false;$('att-start').disabled=false;$('att-stop').disabled=true;$('att-clear').disabled=false;$('att-export').disabled=!rows.length;$('att-phase').textContent=message;stim.textContent='—';}
 function render(){const body=$('att-results');body.replaceChildren();for(const r of rows){const tr=document.createElement('tr');for(const v of Object.values(r)){const td=document.createElement('td');td.textContent=v??'—';tr.append(td);}body.append(tr);}
 const groups=new Map();for(const r of rows){const key=`Sesión ${r.session} · ${r.task} · ${r.condition}`;if(!groups.has(key))groups.set(key,[]);groups.get(key).push(r);}
 $('att-summary').textContent=[...groups].map(([k,a])=>{const c=a.filter(r=>r.result==='correcto');const m=AttentionModel.median(c.map(r=>r.rt_ms).filter(v=>v!==null));return `${k}: ${c.length}/${a.length} correctos; mediana ${m===null?'—':m.toFixed(0)+' ms'}`;}).join('\n')||'Sin resultados.';}
 function record(response){if(!active||!['response','waiting'].includes(phase))return;const t=seq[idx],rt=phase==='response'&&response!=='SIN_RESPUESTA'?Math.round(performance.now()-onset):null;phase='gap';clear();rows.push({session,task:currentMode,condition:t.condition,trial:idx+1,response,result:AttentionModel.score(t,response),rt_ms:rt});render();idx++;stim.textContent='+';timer=setTimeout(next,400);}
 function show(){if(!active)return;const t=seq[idx];phase='response';onset=performance.now();stim.replaceChildren();actions.replaceChildren();
 if(currentMode==='stroop'){stim.textContent=t.word;stim.style.color={ROJO:'#ff7777',AZUL:'#77aaff',VERDE:'#59d99d'}[t.target];for(const c of ['ROJO','AZUL','VERDE'])button(c,()=>record(c));}
 if(currentMode==='search'){const g=document.createElement('div');g.className='att-grid';for(const c of t.cells){const s=document.createElement('span');s.textContent=c;g.append(s);}stim.append(g);button('Presente',()=>record('SI'));button('Ausente',()=>record('NO'));}
 if(currentMode==='sustain'){stim.textContent=t.condition==='go'?'GO':'NO-GO';button('Responder',()=>record('RESPONDER'));}
 if(currentMode==='reaction'){stim.textContent='YA';button('Responder',()=>record('RESPONDER'));}
 timer=setTimeout(()=>record('SIN_RESPUESTA'),currentMode==='sustain'?1200:currentMode==='reaction'?2000:8000);}
 function next(){if(!active)return;clear();if(idx>=seq.length){finish('Sesión finalizada');return;}$('att-phase').textContent=`Ensayo ${idx+1} de ${seq.length}`;stim.textContent='+';phase='gap';if(currentMode==='reaction'){phase='waiting';button('Responder',()=>record('ANTICIPADA'));timer=setTimeout(()=>{frame=requestAnimationFrame(show);},seq[idx].delay);}else timer=setTimeout(()=>{frame=requestAnimationFrame(show);},500);}
 $('att-start').addEventListener('click',()=>{if(active)return;currentMode=mode.value;seq=AttentionModel.plan(currentMode);idx=0;session++;active=true;mode.disabled=true;$('att-start').disabled=true;$('att-stop').disabled=false;$('att-clear').disabled=true;$('att-export').disabled=true;status.textContent='';next();});
 $('att-stop').addEventListener('click',()=>finish('Sesión cancelada'));document.addEventListener('visibilitychange',()=>{if(document.hidden&&active){finish('Sesión interrumpida');status.textContent='La página perdió visibilidad.';}});
 $('att-clear').addEventListener('click',()=>{if(active)return;rows=[];render();$('att-export').disabled=true;});
 $('att-export').addEventListener('click',()=>{if(active||!rows.length)return;const csv=['session,task,condition,trial,response,result,rt_ms',...rows.map(r=>Object.values(r).map(v=>v??'').join(','))].join('\r\n');const url=URL.createObjectURL(new Blob(['\ufeff',csv],{type:'text/csv;charset=utf-8'}));const a=document.createElement('a');a.href=url;a.download='neurolab_atencion.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);});
 $('att-reveal').addEventListener('click',()=>{$('att-guides').setAttribute('visibility','visible');$('att-illusion').textContent='Ambos segmentos horizontales tienen exactamente la misma longitud.';});render();
 }}
