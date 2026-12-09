import * as T from 'three';
import {OrbitControls} from 'three/addons/controls/OrbitControls.js';
// Visualizacion original: geometria didactica, no reconstruccion microscopica.
const V=(x,y,z=0)=>new T.Vector3(x,y,z);
const root=document.querySelector('[data-visual361]');
if(root) start(root);
function start(root){
 const host=root.querySelector('.v361-host'), status=root.querySelector('[data-status]');
 let r;try{r=new T.WebGLRenderer({antialias:true});}catch{status.textContent='WebGL no disponible. Use el laboratorio original situado debajo.';return;}
 r.setPixelRatio(Math.min(devicePixelRatio,1.7));r.outputColorSpace=T.SRGBColorSpace;r.toneMapping=T.ACESFilmicToneMapping;r.toneMappingExposure=1.22;host.prepend(r.domElement);
 const scene=new T.Scene();scene.background=new T.Color(0x101d29);scene.fog=new T.FogExp2(0x101d29,.025);
 const camera=new T.PerspectiveCamera(39,1,.1,100);const neuron=root.dataset.visual361==='neuron';const initial=neuron?V(0,2,16):V(0,2.5,10.5);camera.position.copy(initial);
 const orbit=new OrbitControls(camera,r.domElement);orbit.enableDamping=true;orbit.minDistance=3;orbit.maxDistance=25;orbit.target.set(0,0,0);orbit.update();
 scene.add(new T.HemisphereLight(0xe9f0ff,0x47352d,1.8));for(const [p,c,i] of [[V(-5,7,8),0xffe0c7,3.7],[V(5,2,3),0xa4daff,2],[V(0,4,-7),0xffbb85,3]]){const l=new T.DirectionalLight(c,i);l.position.copy(p);scene.add(l);}
 const group=new T.Group();scene.add(group);let seed=361;const rnd=()=>{seed=(1664525*seed+1013904223)>>>0;return seed/4294967296;};
 // Textura de microrelieve sintetica reproducible, sin pretension histologica.
 const canvas=document.createElement('canvas');canvas.width=canvas.height=256;const ctx=canvas.getContext('2d');const img=ctx.createImageData(256,256);for(let i=0;i<img.data.length;i+=4){const n=100+Math.floor(rnd()*100);img.data[i]=img.data[i+1]=img.data[i+2]=n;img.data[i+3]=255;}ctx.putImageData(img,0,0);const bump=new T.CanvasTexture(canvas);bump.wrapS=bump.wrapT=T.RepeatWrapping;bump.repeat.set(3,3);
 const mat=(color,roughness=.48,extra={})=>new T.MeshPhysicalMaterial({color,roughness,metalness:0,bumpMap:bump,bumpScale:.035,clearcoat:.22,clearcoatRoughness:.6,...extra});
 const tissue=mat(0xb98066), membrane=mat(0xd7a38a,.43), post=mat(0x9d7060), ves=mat(0xe2b58d,.38), ion=mat(0x57b9d6,.28,{emissive:0x16495a,emissiveIntensity:.5}), receptor=mat(0x3e988c), ligand=mat(0xf6c15f,.3,{emissive:0x80510b,emissiveIntensity:.3}), myelin=mat(0xe3d6b6,.55), nucleus=mat(0x8b627f), mito=mat(0xb17b51);
 const anchors=new Map(), labels=[];const info=root.querySelector('[data-info]');
 function anchor(key,name,desc,p){anchors.set(key,{name,desc,p});const b=document.createElement('button');b.type='button';b.className='v361-label';b.textContent=name;b.addEventListener('click',()=>select(key));host.append(b);labels.push([b,p]);const q=document.createElement('button');q.type='button';q.textContent=name;q.addEventListener('click',()=>select(key));root.querySelector('[data-parts]').append(q);}
 function select(k){const a=anchors.get(k);if(a)info.textContent=a.name+' — '+a.desc;}
 function mesh(g,m,p,scale){const o=new T.Mesh(g,m);if(p)o.position.copy(p);if(scale)o.scale.set(...scale);group.add(o);return o;}
 const ball=(p,r,m,s)=>mesh(new T.SphereGeometry(r,24,16),m,p,s);
 const ring=(p,r,t,m)=>{const o=mesh(new T.TorusGeometry(r,t,10,32),m,p);o.rotation.x=Math.PI/2;return o;};
 function organic(p,rad,scale,m){const g=new T.SphereGeometry(rad,72,48),a=g.attributes.position;for(let i=0;i<a.count;i++){const x=a.getX(i),y=a.getY(i),z=a.getZ(i),f=1+.035*Math.sin(x*12+y*9)*Math.cos(z*10-y*7)+.018*Math.sin(x*29+z*16);a.setXYZ(i,x*f,y*f,z*f);}g.computeVertexNormals();return mesh(g,m,p,scale);}
 function tube(points,r0,r1,m){const curve=new T.CatmullRomCurve3(points),g=new T.TubeGeometry(curve,Math.max(24,points.length*12),1,12,false),a=g.attributes.position;for(let i=0;i<=g.parameters.tubularSegments;i++){const t=i/g.parameters.tubularSegments,p=curve.getPointAt(t),rad=r0*(1-t)+r1*t;for(let j=0;j<=12;j++){const k=i*13+j;const v=V(a.getX(k),a.getY(k),a.getZ(k)).sub(p).multiplyScalar(rad).add(p);a.setXYZ(k,v.x,v.y,v.z);}}g.computeVertexNormals();return mesh(g,m);}
 const particles=[],channels=[],receptors=[],docked=[];let release=0,phase=0;
 if(neuron){
  const soma=V(-2.6,0,0);organic(soma,1,[1.12,.92,.82],tissue);organic(V(-2.6,.05,.73),.4,[1,.92,.52],nucleus);
  for(let i=0;i<9;i++){const angle=.8+i*4.7/8;const d=V(Math.cos(angle),Math.sin(angle),.15*Math.sin(i*3));const a=soma.clone().addScaledVector(d,.65),b=a.clone().addScaledVector(d,.68),c=b.clone().addScaledVector(d,.65);tube([a,b,c],.18,.07,tissue);for(const sign of [-1,1]){const e=c.clone().add(V(Math.cos(angle+sign*.52),Math.sin(angle+sign*.52),sign*.25).multiplyScalar(.65));tube([b,c,e],.075,.028,tissue);for(const s of [-1,1]){const tip=e.clone().add(V(Math.cos(angle+sign*.52+s*.55),Math.sin(angle+sign*.52+s*.55),s*.27).multiplyScalar(.48));tube([e,tip],.034,.009,tissue);for(let q=1;q<=3;q++){const p=e.clone().lerp(tip,q/4).add(V(0,.045*s,.03));ball(p,.035,tissue,[1,.9,1]);}}}}
  tube([V(-1.7,0),V(-1.2,-.08),V(-.5,0),V(2,0),V(4.1,.03)],.21,.085,tissue);
  for(let i=0;i<5;i++){const x=-.65+i*.86;organic(V(x,0),.35,[1.08,.69,.69],myelin);for(let j=-3;j<=3;j++){const o=ring(V(x+j*.075,0),.224,.015,myelin);o.rotation.set(0,Math.PI/2,0);}}
  for(let i=-2;i<=2;i++){const tip=V(5,i*.48,Math.sin(i)*.25);tube([V(3.8,0),V(4.4,i*.24),tip],.085,.035,tissue);organic(tip,.13,[1.1,.8,.9],tissue);}
  anchor('soma','Soma','Integra señales y contiene los orgánulos.',V(-2.6,-.85,.4));anchor('nucleus','Núcleo','Se muestra parcialmente expuesto para facilitar su identificación.',V(-2.6,.05,1));anchor('dendrite','Dendritas','Arborización receptora; la forma es ilustrativa.',V(-4.3,1.45,.2));anchor('axon','Axón','Conduce potenciales de acción.',V(-.7,-.3,.15));anchor('myelin','Mielina','Aislamiento segmentario del axón.',V(1.07,.29,.1));anchor('node','Nodo de Ranvier','Intervalo entre segmentos mielinizados.',V(1.5,0,.17));anchor('terminal','Terminales','Regiones de comunicación con células diana.',V(5,.8,.1));
 }else{
  // Terminal abierta: pared posterior y superficie de liberacion. No escala anatomica.
  const profile=[[0,.40],[1.75,.40],[2.12,.56],[2.25,.9],[2.14,1.35],[1.75,1.85],[1.02,2.18],[.62,2.5],[.60,3.05]].map(([x,y])=>new T.Vector2(x,y));
  mesh(new T.LatheGeometry(profile,96,Math.PI/2,Math.PI),mat(0xbe896f,.43,{side:T.DoubleSide}));
  organic(V(0,2.55,-.2),.62,[1,1.3,1],tissue);organic(V(0,.39,0),1,[2.12,.12,1.18],membrane);
  organic(V(0,-1.12,0),1,[2.65,.58,1.45],post);organic(V(0,-.61,0),1,[2.43,.12,1.25],membrane);
  // Vesiculas con membrana translucida y contenido simbolico.
  for(let i=0;i<22;i++){const x=(rnd()-.5)*3.25,y=.85+rnd()*1.02,z=(rnd()-.5)*1.2;const p=V(x,y,z),rad=.115+rnd()*.055;ball(p,rad,ves);ball(p.clone().add(V(0,0,.035)),rad*.73,mat(0xc38552,.48));}
  for(let i=0;i<5;i++){const p=V(-1.4+i*.7,.61,.62);docked.push(ball(p,.17,ves));ring(V(p.x,.48,p.z),.135,.028,membrane);}
  const mp=V(-.75,1.55,-.34);organic(mp,.4,[1.45,.48,.57],mito);for(let i=-3;i<=3;i++){const o=ring(V(mp.x+i*.13,mp.y,mp.z+.18),.13,.018,ves);o.rotation.x=.1;}
  for(let i=0;i<4;i++){const x=-1.62+i*1.08;const ch=ring(V(x,.37,.84),.14,.065,ion);channels.push(ch);}
  for(let i=0;i<8;i++){const x=-1.68+i*.48,z=.42+Math.sin(i*1.4)*.2;const p=V(x,-.48,z);const a=ring(p,.14,.055,receptor);for(let j=0;j<5;j++){const t=j*Math.PI*2/5;ball(p.clone().add(V(Math.cos(t)*.15,0,Math.sin(t)*.15)),.09,receptor,[.7,1.6,.7]);}receptors.push(a);}
  for(let i=0;i<52;i++){const p=ball(V(0,0,0),.038,ligand,[1,.84,1]);p.visible=false;particles.push({p,x:(rnd()-.5)*3.3,z:.35+rnd()*.6,offset:rnd()});}
  anchor('pre','Terminal presináptica','La membrana y el interior se muestran en corte abierto.',V(0,2.05,-.3));anchor('ves','Vesículas','Almacenan mensajeros; las esferas son una representación, no moléculas a escala.',V(1.2,1.35,.55));anchor('ca','Canales de Ca²⁺','La despolarización favorece su apertura.',V(-1.62,.37,.84));anchor('cleft','Hendidura','Espacio extracelular exagerado para permitir la exploración.',V(-2.0,-.05,.75));anchor('rec','Receptores','La unión depende del receptor; no equivale automáticamente a una respuesta.',V(1.55,-.48,.7));anchor('post','Célula postsináptica','Recibe señales químicas mediante receptores.',V(0,-1.35,.9));
 }
 const read=(id,d)=>{const e=document.getElementById(id);return e?Number(e.value):d;};const clamp=x=>Math.max(0,Math.min(1,x));
 function state(){if(neuron)return;const syn=document.getElementById('syn-time');if(syn){const t=+syn.value,ca=read('syn-ca',100),rec=read('syn-rec',100),clear=read('syn-clear',50),dt=Math.max(0,t-5);release=t>=5?(ca/100)**2:0;phase=release*(1-Math.exp(-dt/2))*Math.exp(-dt/(22-17*clear/100));const type=document.getElementById('syn-type')?.value;ligand.color.set(type==='gaba'?0xbda2e8:type==='ach'?0x77cbe8:0xf6c15f);return {bound:clamp(rec/100*phase),calcium:t>=1&&t<10?ca/100:0};}const c=read('n36-c',4),k=read('n36-k',2),a=read('n36-a',0);release=0;phase=0;return {bound:clamp(c/(c+k*(1+a))),calcium:0};}
 const show=root.querySelector('[data-labels]');root.querySelector('[data-reset]').onclick=()=>{camera.position.copy(initial);orbit.target.set(0,0,0);orbit.update();};root.querySelector('[data-front]').onclick=()=>{camera.position.set(0,0,neuron?16:10.5);orbit.target.set(0,0,0);orbit.update();};
 function resize(){const w=host.clientWidth,h=host.clientHeight;if(w&&h){r.setSize(w,h,false);camera.aspect=w/h;camera.updateProjectionMatrix();}}new ResizeObserver(resize).observe(host);resize();select(neuron?'soma':'pre');status.textContent='Modelo 3D ilustrativo listo. Arrastre para rotar; use la rueda para acercar.';
 let frame=0;function draw(t){frame=requestAnimationFrame(draw);if(document.hidden||!host.getClientRects().length)return;orbit.update();const s=state();if(s){particles.forEach(({p,x,z,offset},i)=>{const moving=i<Math.round(phase*particles.length),bound=i<Math.round(s.bound*particles.length);p.visible=moving||bound;const f=(t*.00045+offset)%1;p.position.set(bound?(-1.68+(i%8)*.48):x+Math.sin(f*6.28+i)*.09,bound?-.30:.25-f*.61,bound?.46:z);});docked.forEach((p,i)=>p.visible=i>=Math.round(release*docked.length));channels.forEach((p,i)=>p.material.emissiveIntensity=s.calcium>0?.7:.12);receptors.forEach((p,i)=>p.scale.setScalar(1+(i<Math.round(s.bound*8)?.13:0)));}r.render(scene,camera);for(const [b,p] of labels){const v=p.clone().project(camera);b.hidden=!show.checked||v.z>1||v.z< -1||Math.abs(v.x)>1||Math.abs(v.y)>1;b.style.left=(v.x*.5+.5)*100+'%';b.style.top=(-v.y*.5+.5)*100+'%';}}
 frame=requestAnimationFrame(draw);window.addEventListener('pagehide',()=>{cancelAnimationFrame(frame);orbit.dispose();r.dispose();},{once:true});
}
