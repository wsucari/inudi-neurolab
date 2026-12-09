(function(){'use strict';
// Modelo ilustrativo: unidades normalizadas, no ajustado a datos humanos.
function model(wake,peak){
 if(!Number.isInteger(wake)||wake<14||wake>20||!Number.isInteger(peak)||peak<14||peak>22)throw new RangeError('Parametros fuera del intervalo didactico.');
 const rows=[];let s=.25;
 for(let i=0;i<=96;i++){
 const t=i/4, hour=(7+t)%24;
 if(i){const awake=(i-1)/4<wake;const target=awake?1:0;const tau=awake?16:4;s=target+(s-target)*Math.exp(-.25/tau);}
 rows.push({elapsed:t,hour,pressure:s,circadian:.5+.45*Math.cos(2*Math.PI*(hour-peak)/24),state:t<wake?'Vigilia':t<24?'Sueño':'Fin'});
 }return rows;
}
// Secuencia ficticia de 480 minutos, separada del modelo anterior.
const example=[['N1',10],['N2',30],['N3',40],['N2',15],['REM',10],['N2',25],['N3',30],['N2',15],['REM',20],['N2',40],['N3',15],['N2',20],['REM',30],['N2',45],['REM',35],['N2',50],['REM',50]];
function hypnogram(){let minute=0;return example.map(([stage,duration])=>{const start=minute;minute+=duration;return {stage,start,end:minute,duration};});}
if(typeof module!=='undefined'&&module.exports){module.exports={model,hypnogram};return;}
const root=document.getElementById('sleep40');if(!root)return;
const $=id=>root.querySelector('#'+id);const ns='http://www.w3.org/2000/svg';
function svg(tag,attrs={},text=''){const e=document.createElementNS(ns,tag);for(const [k,v] of Object.entries(attrs))e.setAttribute(k,v);if(text)e.textContent=text;return e;}
function chartBase(el,labels,xlabels){el.replaceChildren();for(const [y,label] of labels){el.append(svg('line',{x1:48,x2:720,y1:y,y2:y,stroke:'#385064'}),svg('text',{x:41,y:y+4,'text-anchor':'end',fill:'#c8d8e6','font-size':12},label));}for(const [x,label] of xlabels)el.append(svg('text',{x,y:227,'text-anchor':'middle',fill:'#c8d8e6','font-size':12},label));}
let last=[];
function update(){try{const w=Number($('sl-wake').value),p=Number($('sl-peak').value);last=model(w,p);const el=$('sl-chart');chartBase(el,[0,.25,.5,.75,1].map(v=>[200-175*v,String(v)]),Array.from({length:7},(_,i)=>[48+i*112,String((7+4*i)%24).padStart(2,'0')+':00']));el.append(svg('rect',{x:48+672*w/24,y:25,width:672*(24-w)/24,height:175,fill:'#405080',opacity:.24}));for(const [key,color] of [['pressure','#5eead4'],['circadian','#fbbf24']])el.append(svg('polyline',{points:last.map(r=>`${48+672*r.elapsed/24},${200-175*r[key]}`).join(' '),fill:'none',stroke:color,'stroke-width':3}));$('sl-result').textContent=`Vigilia hipotética: ${w} h; sueño programado: ${24-w} h. Pico circadiano de alerta: ${p}:00. No es una recomendación de horario.`;}catch(e){$('sl-result').textContent=e.message;}}
const h=hypnogram(), stages=['REM','N1','N2','N3'];const y=s=>35+stages.indexOf(s)*53;const he=$('sl-hyp');chartBase(he,stages.map(s=>[y(s),s]),Array.from({length:5},(_,i)=>[48+i*168,String(i*2)+' h']));let d='';h.forEach((r,i)=>{const x1=48+672*r.start/480,x2=48+672*r.end/480;d+=`${i?'L':'M'}${x1} ${y(r.stage)}L${x2} ${y(r.stage)}`;});he.append(svg('path',{d,stroke:'#5eead4','stroke-width':3,fill:'none'}));for(const stage of stages){const min=h.filter(r=>r.stage===stage).reduce((a,b)=>a+b.duration,0);const tr=document.createElement('tr');for(const t of [stage,String(min),(min/480*100).toFixed(1)+' %']){const td=document.createElement('td');td.textContent=t;tr.append(td);}$('sl-stages').append(tr);}
$('sl-wake').addEventListener('change',update);$('sl-peak').addEventListener('change',update);$('sl-run').addEventListener('click',update);
$('sl-csv').addEventListener('click',()=>{if(!last.length)return;const data='elapsed_hours,clock_hour,pressure_normalized,circadian_normalized,state\n'+last.map(r=>[r.elapsed,r.hour,r.pressure.toFixed(6),r.circadian.toFixed(6),r.state].join(',')).join('\n');const url=URL.createObjectURL(new Blob([data],{type:'text/csv;charset=utf-8'}));const a=document.createElement('a');a.href=url;a.download='neurolab40_datos_sinteticos.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);});
$('sl-quiz').addEventListener('submit',e=>{e.preventDefault();let score=0;const sets=[...e.currentTarget.querySelectorAll('fieldset')];sets.forEach(f=>{const v=f.querySelector('input:checked');const correct=v&&v.value===f.dataset.correct;score+=Number(!!correct);f.querySelector('output').textContent=(correct?'Correcto. ':'Revisar. ')+f.dataset.explanation;});$('sl-score').textContent=`${score} de ${sets.length} respuestas correctas.`;});update();
})();
