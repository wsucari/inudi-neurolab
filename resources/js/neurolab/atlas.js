import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

// Coordenadas didácticas: X anterior/posterior, Y superior, Z izquierda/derecha.
const root = document.getElementById('atlas-neurolab');
const regions = {
 frontal:['Frontal','#f28b82','Zona anterior de cada hemisferio.','Participa en planificación, control motor y funciones ejecutivas.','Ejemplo: organizar los pasos de una tarea.'],
 parietal:['Parietal','#f5ca76','Región superior posterior al frontal.','Integra información somatosensorial y espacial.','Ejemplo: orientar objetos en el espacio.'],
 temporal:['Temporal','#7fc7e8','Región lateral inferior.','Participa en procesamiento auditivo y redes de memoria y lenguaje.','Ejemplo: comprender una explicación oral.'],
 occipital:['Occipital','#b6a0ec','Región posterior.','Incluye áreas de procesamiento visual.','Ejemplo: reconocer características de un estímulo visual.'],
 cerebelo:['Cerebelo','#77cba5','Posterior al tronco encefálico e inferior al cerebro.','Contribuye a coordinación, equilibrio y ajuste motor.','Ejemplo: perfeccionar movimientos mediante práctica.'],
 tronco:['Tronco encefálico','#dfaa88','Entre el cerebro y la médula espinal.','Contiene vías de comunicación y centros que regulan funciones vitales.','Ejemplo: mantiene funciones básicas necesarias para la actividad.']
};
if(root) init();
function init(){
 const host=root.querySelector('#atlas-canvas'), status=root.querySelector('#atlas-status');
 let selected='frontal', hemi='both'; const meshes=[];
 const buttons=root.querySelector('#atlas-regions');
 function select(id){selected=id;const r=regions[id];['name','location','function','learning'].forEach((key,i)=>root.querySelector('#atlas-'+key).textContent=r[[0,2,3,4][i]]); buttons.querySelectorAll('button').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.region===id)));meshes.forEach(m=>{m.material.emissive.set(m.userData.region===id?0x424242:0x000000);m.material.emissiveIntensity=.7;});}
 Object.entries(regions).forEach(([id,r])=>{const b=document.createElement('button');b.type='button';b.dataset.region=id;b.style.setProperty('--region',r[1]);b.textContent=r[0];b.addEventListener('click',()=>select(id));buttons.append(b);}); select(selected);
 const quiz=root.querySelector('#atlas-quiz'), score=root.querySelector('#atlas-score');quiz.addEventListener('submit',e=>{e.preventDefault();const d=new FormData(quiz);const n=[['q1','occipital'],['q2','cerebelo'],['q3','tronco']].filter(([k,v])=>d.get(k)===v).length;score.textContent=`${n}/3. Respuestas: occipital, cerebelo y tronco encefálico.`;});quiz.addEventListener('reset',()=>score.textContent='');
 let renderer;try{renderer=new THREE.WebGLRenderer({antialias:true});}catch(e){status.textContent='WebGL no está disponible. Puede estudiar las regiones y responder la autoevaluación.';return;}
 renderer.setPixelRatio(Math.min(devicePixelRatio,2));host.append(renderer.domElement); const scene=new THREE.Scene();scene.background=new THREE.Color('#07111f');const camera=new THREE.PerspectiveCamera(38,1,.1,100); const controls=new OrbitControls(camera,renderer.domElement);controls.enableDamping=true;controls.minDistance=3;controls.maxDistance=12;controls.target.set(0,-.05,0);scene.add(new THREE.HemisphereLight(0xe2eeff,0x344150,2.5));const light=new THREE.DirectionalLight(0xffffff,3);light.position.set(4,6,5);scene.add(light);
 // Superficie continua por hemisferio, con clasificación cromática aproximada.
 function classify(x,y){if(x < -.87)return 'occipital'; if(y < -.20 && x < .65)return 'temporal';return x > .12?'frontal':'parietal';}
 for(const side of [-1,1]){
  const base=new THREE.SphereGeometry(1,112,80);const p=base.attributes.position;
  for(let i=0;i<p.count;i++){const x=p.getX(i),y=p.getY(i),z=p.getZ(i);const outer=Math.abs(z);const folds=.025*Math.sin(25*x+6*Math.sin(9*y))*Math.cos(21*y+4*Math.sin(8*z));const f=1+folds; p.setXYZ(i,x*1.62*f,y*1.03*f+.12,side*(.07+(z+1)*.54*f));}base.computeVertexNormals();
  const g=base.toNonIndexed();base.dispose();const pos=g.attributes.position;const buckets={};for(let i=0;i<pos.count;i+=3){const x=(pos.getX(i)+pos.getX(i+1)+pos.getX(i+2))/3;const y=(pos.getY(i)+pos.getY(i+1)+pos.getY(i+2))/3;const id=classify(x,y);const bucket=buckets[id]??=( {p:[],n:[]} );for(let j=i;j<i+3;j++){bucket.p.push(pos.getX(j),pos.getY(j),pos.getZ(j));const n=g.attributes.normal;bucket.n.push(n.getX(j),n.getY(j),n.getZ(j));}}
  for(const [id,b] of Object.entries(buckets)){const geo=new THREE.BufferGeometry();geo.setAttribute('position',new THREE.Float32BufferAttribute(b.p,3));geo.setAttribute('normal',new THREE.Float32BufferAttribute(b.n,3));add(geo,id,side); }g.dispose();
 }
 function add(geo,id,side=0){const m=new THREE.Mesh(geo,new THREE.MeshStandardMaterial({color:regions[id][1],roughness:.75,side:THREE.DoubleSide}));m.userData={region:id,side};scene.add(m);meshes.push(m);return m;}
 for(const side of [-1,1]){const g=new THREE.SphereGeometry(1,72,48);const p=g.attributes.position;for(let i=0;i<p.count;i++){const y=p.getY(i),f=1+.035*Math.cos(48*y);p.setXYZ(i,p.getX(i)*.70*f-.78,y*.43-.82,p.getZ(i)*.44*f+side*.42);}g.computeVertexNormals();add(g,'cerebelo');}
 const stem=add(new THREE.CylinderGeometry(.23,.15,1.04,40),'tronco');stem.position.set(-.15,-.91,0);stem.rotation.z=-.18;const pons=add(new THREE.SphereGeometry(.30,36,24),'tronco');pons.scale.set(1,.8,.95);pons.position.set(-.02,-.78,0);
 function view(which){const positions={left:[0,.3,6],right:[0,.3,-6],top:[0,6,.01],front:[6,.3,0],reset:[3,2.3,5.2]};camera.position.set(...positions[which]);controls.target.set(0,-.05,0);controls.update();}view('reset');
 root.querySelectorAll('[data-view]').forEach(b=>b.addEventListener('click',()=>view(b.dataset.view)));root.querySelectorAll('[data-hemi]').forEach(b=>b.addEventListener('click',()=>{hemi=b.dataset.hemi;meshes.forEach(m=>m.visible=!m.userData.side||hemi==='both'||m.userData.side===(hemi==='left'?1:-1));status.textContent='Vista: '+({both:'ambos hemisferios',left:'hemisferio izquierdo',right:'hemisferio derecho'}[hemi]);}));
 function zoom(f){const d=camera.position.clone().sub(controls.target);d.setLength(THREE.MathUtils.clamp(d.length()*f,3,12));camera.position.copy(controls.target).add(d);controls.update();}root.querySelector('#atlas-zoom-in').onclick=()=>zoom(.83);root.querySelector('#atlas-zoom-out').onclick=()=>zoom(1.2);
 const ray=new THREE.Raycaster();let start;renderer.domElement.addEventListener('pointerdown',e=>start=[e.clientX,e.clientY]);renderer.domElement.addEventListener('pointerup',e=>{if(!start||Math.hypot(e.clientX-start[0],e.clientY-start[1])>5)return;const r=renderer.domElement.getBoundingClientRect();ray.setFromCamera(new THREE.Vector2((e.clientX-r.left)/r.width*2-1,-(e.clientY-r.top)/r.height*2+1),camera);const hit=ray.intersectObjects(meshes.filter(m=>m.visible))[0];if(hit)select(hit.object.userData.region);});
 new ResizeObserver(()=>{const w=host.clientWidth,h=host.clientHeight;if(w&&h){renderer.setSize(w,h,false);camera.aspect=w/h;camera.updateProjectionMatrix();}}).observe(host);select(selected);status.textContent='Modelo listo. Anterior = frontal; posterior = occipital.';renderer.setAnimationLoop(()=>{controls.update();renderer.render(scene,camera);});
}
