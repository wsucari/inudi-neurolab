/* INUDI NeuroLab: modelo de lente delgada y exploraciones cualitativas. */
'use strict';
function focus(distanceCm,power,correction=0){
    // Vergencias en dioptrías; distancia de imagen en milímetros.
    const vergence=power+correction-100/distanceCm;
    const image=1000/vergence;
    return {image,error:image-17};
}
function idealPower(distanceCm,correction=0){return 1000/17+100/distanceCm-correction;}
function response(light){const x=light/100;return {rods:1-Math.exp(-10*x),cones:x*x};}
function hemisphere(field){return field==='left'?'derecho':'izquierdo';}
if(typeof module!=='undefined')module.exports={focus,idealPower,response,hemisphere};
if(typeof document!=='undefined'){
 const root=document.getElementById('vision-lab');
 if(root){
 const el=id=>document.getElementById('vis-'+id);
 const parts={'Córnea':'Superficie transparente anterior que aporta gran parte de la refracción ocular.','Iris':'Regula el diámetro pupilar y la cantidad de luz que entra.','Cristalino':'Modifica su forma para ajustar el enfoque.','Vítreo':'Gel transparente que ocupa gran parte del globo ocular.','Retina':'Contiene fotorreceptores y circuitos que transforman la luz en señales neuronales.','Nervio óptico':'Conduce axones de células ganglionares hacia el encéfalo.'};
 for(const [name,info] of Object.entries(parts)){
  const button=document.createElement('button');button.type='button';button.className='btn';button.textContent=name;button.setAttribute('aria-pressed','false');
  button.addEventListener('click',()=>{for(const b of el('parts').children)b.setAttribute('aria-pressed','false');button.setAttribute('aria-pressed','true');el('part-title').textContent=name;el('part-info').textContent=info;});el('parts').append(button);
 }el('parts').firstElementChild.click();
 function draw(){const d=+el('distance').value,p=+el('power').value,c=+el('correction').value;const f=focus(d,p,c);el('distance-out').textContent=d+' cm';el('power-out').textContent=p.toFixed(1)+' D';el('correction-out').textContent=c.toFixed(1)+' D';el('image').textContent=f.image.toFixed(2)+' mm';el('error').textContent=(f.error>=0?'+':'')+f.error.toFixed(2)+' mm';el('result').textContent=Math.abs(f.error)<.1?'Foco próximo a la retina.':f.error<0?'Foco anterior a la retina.':'Foco posterior a la retina.';
 const x=282+f.image*(278/17);el('focus').setAttribute('cx',Math.min(635,x));el('focus').setAttribute('visibility',x>635?'hidden':'visible');el('lens').setAttribute('rx',18+(p-50)*.6);
 for(const [i,y] of [[1,125],[2,170],[3,215]]){const end=560;const endY=170+(170-y)*(end-x)/(x-282);document.getElementById('ray'+i).setAttribute('d',`M70 170 L282 ${y} L${end} ${endY}`);}
 }
 for(const id of ['distance','power','correction'])el(id).addEventListener('input',draw);
 el('auto').addEventListener('click',()=>{el('power').value=Math.max(50,Math.min(70,idealPower(+el('distance').value,+el('correction').value)));draw();});
 function retina(){const l=+el('light').value,r=response(l);el('light-out').textContent=l+'%';el('rods').value=r.rods;el('cones').value=r.cones;el('light-info').textContent=l===0?'Sin iluminación en el modelo.':l<30?'Los bastones responden con mayor sensibilidad a la luz débil.':'La contribución de los conos aumenta con la iluminación; los bastones pueden saturarse.';}
 function pathway(){const field=el('field').value;root.querySelectorAll('[data-field]').forEach(p=>{p.setAttribute('stroke',p.dataset.field===field?'#2dd4bf':'#41536b');p.setAttribute('opacity',p.dataset.field===field?'1':'.45');});el('field-info').textContent='El hemicampo '+(field==='left'?'izquierdo':'derecho')+' se proyecta principalmente al hemisferio '+hemisphere(field)+'.';}
 el('light').addEventListener('input',retina);el('field').addEventListener('change',pathway);
 el('reset').addEventListener('click',()=>{el('distance').value=100;el('power').value=60;el('correction').value=0;draw();});
 el('quiz').addEventListener('submit',e=>{e.preventDefault();const data=new FormData(e.target);const correct=['a','b','a','b'];const explanations=['La retina contiene los fotorreceptores.','Un objeto cercano exige mayor potencia de enfoque.','El hemicampo izquierdo se proyecta principalmente al hemisferio derecho.','Los bastones predominan con baja iluminación.'];let score=0;el('feedback').replaceChildren();correct.forEach((answer,i)=>{const ok=data.get('q'+(i+1))===answer;if(ok)score++;const p=document.createElement('p');p.textContent=(i+1)+'. '+(ok?'Correcto. ':'Incorrecto. ')+explanations[i];el('feedback').append(p);});const h=document.createElement('h3');h.textContent=score+'/4 respuestas correctas';el('feedback').prepend(h);});
 draw();retina();pathway();
 }
}
