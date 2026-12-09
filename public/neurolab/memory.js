/* INUDI NeuroLab: tareas educativas, sin almacenamiento remoto. */
(function(){
'use strict';
const shuffle=(a,r=Math.random)=>{a=[...a];for(let i=a.length-1;i>0;i--){const j=Math.floor(r()*(i+1));[a[i],a[j]]=[a[j],a[i]];}return a;};
const digits=(n,r=Math.random)=>Array.from({length:n},()=>Math.floor(r()*10)).join('');
const expected=(s,reverse)=>reverse?[...s].reverse().join(''):s;
const rate=rows=>rows.length?rows.filter(x=>x.correct).length/rows.length:0;
const csv=rows=>['sesion,practica,bloque,ensayo,acierto,tiempo_ms',...rows.map(x=>[x.session,x.mode,x.block,x.trial,Number(x.correct),x.ms].join(','))].join('\r\n');
if(typeof module!=='undefined')module.exports={shuffle,digits,expected,rate,csv};
if(typeof document==='undefined')return;
const $=id=>document.getElementById('mem-'+id);if(!$('mode'))return;
const instructions={direct:'Observe los dígitos uno por uno. Repita en el mismo orden. Seis ensayos, longitudes de 3 a 8.',reverse:'Observe los dígitos y escríbalos en orden inverso. Seis ensayos, longitudes de 3 a 8.',visual:'Estudie seis símbolos. Después indique si cada símbolo estaba presente. Doce ensayos.',pairs:'Estudie seis pares de palabras. Tres bloques de recuperación con retroalimentación, seguidos de 60 segundos de espera y recuerdo sin retroalimentación.'};
let rows=[],run=0,busy=false,timers=new Set(),respond=null,session=0;
const mode=$('mode'),stage=$('stimulus'),status=$('status'),form=$('answer'),choices=$('choices');
function later(fn,ms){const token=run;const t=setTimeout(()=>{timers.delete(t);if(token===run)fn();},ms);timers.add(t);}
function cleanup(){run++;timers.forEach(clearTimeout);timers.clear();respond=null;form.hidden=true;choices.replaceChildren();busy=false;mode.disabled=false;$('start').disabled=false;$('cancel').disabled=true;}
function show(phase,text,info=''){ $('phase').textContent=phase;stage.textContent=text;status.textContent=info; }
function study(items,ms,after,i=0){if(i===items.length){after();return;}show('Estudio',items[i],`${i+1} de ${items.length}`);later(()=>study(items,ms,after,i+1),ms);}
function ask(prompt,opts,answer,done){show('Respuesta',prompt);const started=performance.now();let answered=false;respond=value=>{if(answered||!busy)return;answered=true;respond=null;form.hidden=true;choices.replaceChildren();done(value===answer,Math.round(performance.now()-started));};if(opts){opts.forEach(value=>{const b=document.createElement('button');b.type='button';b.className='btn';b.textContent=value;b.onclick=()=>respond?.(value);choices.append(b);});}else{form.hidden=false;$('input').value='';$('input').focus();}}
form.onsubmit=e=>{e.preventDefault();const value=$('input').value.trim();if(value)respond?.(value);};
function record(m,block,trial,correct,ms){rows.push({session,mode:m,block,trial,correct,ms});render();}
function finish(){cleanup();show('Práctica finalizada','✓','Revise sus resultados. Puede exportarlos o iniciar otra práctica.');}
function digitTrial(m,i=0){if(i===6){finish();return;}const s=digits(i+3);study([...s],1000,()=>{show('Pausa','+');later(()=>ask('Escriba la secuencia',null,expected(s,m==='reverse'),(ok,ms)=>{record(m,1,i+1,ok,ms);show('Retroalimentación',ok?'Correcto':'Incorrecto');later(()=>digitTrial(m,i+1),800);}),300);});}
const symbols=['●','▲','■','◆','★','☀','☂','♫','♥','✚','✿','☾'];
function visual(){const order=shuffle(symbols),targets=order.slice(0,6),trials=shuffle(order);study(targets,1400,()=>{function next(i){if(i===trials.length){finish();return;}const s=trials[i];ask(s,['Estudiado','Nuevo'],targets.includes(s)?'Estudiado':'Nuevo',(ok,ms)=>{record('visual',1,i+1,ok,ms);next(i+1);});}next(0);});}
const pairs=[['Luna','Papel'],['Río','Llave'],['Pino','Reloj'],['Nube','Vaso'],['Sol','Libro'],['Flor','Puerta']];
function associative(){const mapping=shuffle(pairs.map(p=>p[1]));const p=pairs.map((a,i)=>[a[0],mapping[i]]);function block(b){const order=shuffle(p);function trial(i){if(i===order.length){if(b<3){later(()=>block(b+1),600);}else if(b===3){let remaining=60;function wait(){show('Intervalo de retención',String(remaining)+' s','No repase las parejas durante este intervalo.');if(remaining===0){block(4);return;}remaining--;later(wait,1000);}wait();}else finish();return;}const [cue,target]=order[i];ask(cue,shuffle(p.map(x=>x[1])),target,(ok,ms)=>{record('pairs',b,i+1,ok,ms);if(b===4){trial(i+1);}else{show('Retroalimentación',ok?'Correcto':cue+' → '+target);later(()=>trial(i+1),900);}});}trial(0);}study(p.map(x=>x.join(' — ')),2000,()=>block(1));}
function render(){const body=$('results');body.replaceChildren();for(const r of rows){const tr=document.createElement('tr');for(const v of [instructions[r.mode]?({direct:'Directa',reverse:'Inversa',visual:'Visual',pairs:'Asociativa'})[r.mode]:r.mode,r.block,r.trial,r.correct?'Sí':'No',r.ms]){const td=document.createElement('td');td.textContent=v;tr.append(td);}body.append(tr);}const latest=rows.filter(r=>r.session===session);$('summary').textContent=latest.length?`Última práctica: ${latest.filter(x=>x.correct).length}/${latest.length} aciertos (${Math.round(rate(latest)*100)}%). Total de ensayos: ${rows.length}.`:'Sin ensayos registrados.';$('export').disabled=!rows.length;
const svg=$('chart');svg.replaceChildren();const ns='http://www.w3.org/2000/svg';function el(tag,attrs,text){const e=document.createElementNS(ns,tag);Object.entries(attrs).forEach(([k,v])=>e.setAttribute(k,v));if(text)e.textContent=text;svg.append(e);return e;}const pairRows=rows.filter(r=>r.mode==='pairs');const last=pairRows.at(-1)?.session;const points=[];for(let b=1;b<=4;b++){const rr=pairRows.filter(r=>r.session===last&&r.block===b);if(rr.length!==6)continue;const x=80+(b-1)*145,y=190-rate(rr)*150;points.push([x,y]);el('circle',{cx:x,cy:y,r:6,fill:'#2dd4bf'});el('text',{x,y:y-12,fill:'currentColor','text-anchor':'middle'},Math.round(rate(rr)*100)+'%');el('text',{x,y:215,fill:'currentColor','text-anchor':'middle'},b===4?'Diferido':'Bloque '+b);}if(points.length)el('polyline',{points:points.map(p=>p.join(',')).join(' '),fill:'none',stroke:'#2dd4bf','stroke-width':2});else el('text',{x:20,y:45,fill:'currentColor'},'La curva aparecerá al completar bloques asociativos.');}
mode.onchange=()=>{$('instructions').textContent=instructions[mode.value];};mode.onchange();
$('start').onclick=()=>{cleanup();session++;busy=true;mode.disabled=true;$('start').disabled=true;$('cancel').disabled=false;const m=mode.value;if(m==='direct'||m==='reverse')digitTrial(m);else if(m==='visual')visual();else associative();};
$('cancel').onclick=()=>{cleanup();show('Cancelado','—','Los ensayos parciales permanecen en la tabla.');};
$('clear').onclick=()=>{cleanup();rows=[];render();show('Preparado','—');};
$('export').onclick=()=>{const url=URL.createObjectURL(new Blob(['\ufeff'+csv(rows)],{type:'text/csv;charset=utf-8'}));const a=document.createElement('a');a.href=url;a.download='neurolab-memoria.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);};render();
})();
