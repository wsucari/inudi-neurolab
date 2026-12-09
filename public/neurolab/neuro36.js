(function () {
'use strict';
// Modelo de equilibrio de un sitio, sin cooperatividad; unidades arbitrarias.
function occupancy(c,k,a=0){if(![c,k,a].every(Number.isFinite)||c<0||k<=0||a<0)throw new RangeError('Parametros invalidos');return c/(c+k*(1+a));}
// Eliminacion de primer orden tras un pulso, sin nueva liberacion.
function concentration(c,k,t){if(![c,k,t].every(Number.isFinite)||Math.min(c,k,t)<0)throw new RangeError('Parametros invalidos');return c*Math.exp(-k*t);}
const receptors={AMPA:['Glutamato','Canal catiónico; habitualmente despolarizante.'],NMDA:['Glutamato','Canal catiónico; requiere coagonista y depende del voltaje.'],GABAA:['GABA','Canal aniónico; efecto dependiente del gradiente de cloruro.'],GABAB:['GABA','Gi/o; modulación de canales y señalización.'],nACh:['Acetilcolina','Canal catiónico nicotínico.'],M2:['Acetilcolina','Gi/o; modulación de señalización y canales.'],D1:['Dopamina','Gs/olf; suele aumentar AMPc.'],D2:['Dopamina','Gi/o; suele reducir AMPc.'],HT3:['Serotonina','Canal catiónico 5-HT3.'],HT1A:['Serotonina','Gi/o; receptor 5-HT1A.'],alpha2:['Noradrenalina','Gi/o; receptor alfa-2.'],beta:['Noradrenalina','Gs; receptor beta-adrenérgico.']};
if(typeof module!=='undefined'&&module.exports)module.exports={occupancy,concentration,receptors};
if(typeof document==='undefined')return;
const root=document.getElementById('neuro36');if(!root)return;
const el=id=>root.querySelector('#'+id);
for(const [id,[name,desc]] of Object.entries(receptors)){const o=document.createElement('option');o.value=id;o.textContent=id+' · '+name;el('n36-receptor').append(o);}
function render(){const c=+el('n36-c').value,k=+el('n36-k').value,a=+el('n36-a').value,r=+el('n36-r').value;
for(const [id,v] of Object.entries({c,k,a,r}))el('n36-'+id+'v').textContent=v.toFixed(2);
const f=occupancy(c,k,a);el('n36-result').textContent=(100*f).toFixed(1)+' %';el('n36-meter').value=f;
const path=(fn,max)=>Array.from({length:101},(_,i)=>`${i?'L':'M'}${40+i*2.8} ${180-150*fn(i*max/100)}`).join(' ');
el('n36-curve').setAttribute('d',path(x=>occupancy(x,k,a),10));el('n36-base').setAttribute('d',path(x=>occupancy(x,k,0),10));el('n36-decay').setAttribute('d',path(t=>concentration(c,r,t)/10,10));
const [name,desc]=receptors[el('n36-receptor').value];el('n36-info').textContent=name+': '+desc+' El modelo de unión es genérico, no parametrizado para este receptor.';
el('n36-table').textContent=[0,2,4,6,8,10].map(t=>`${t}\t${concentration(c,r,t).toFixed(3)}`).join('\n');}
root.addEventListener('input',render);render();
el('n36-quiz').addEventListener('submit',e=>{e.preventDefault();const data=new FormData(e.target),answers=['b','a','b','a','b','a'];let n=0;answers.forEach((a,i)=>{const ok=data.get('q'+i)===a;n+=Number(ok);el('n36-f'+i).textContent=ok?'Correcto.':'Revise la explicación de la sección correspondiente.';});el('n36-score').textContent=n+' / '+answers.length;});
})();
