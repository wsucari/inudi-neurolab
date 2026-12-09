import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

// Modelo original esquemático. Unidades gráficas, no unidades fisiológicas.
const root = document.querySelector('#neuron3d');
if (root) init(root);
function init(root) {
 const $ = s => root.querySelector(s);
 const parts = {
 dendritas:['Dendritas',0x73c9e9,'Reciben muchas de las señales sinápticas.','La integración depende también del soma y de las propiedades de membrana.'],
 soma:['Soma',0xe9a278,'Contiene orgánulos y contribuye a integrar señales.','El modelo muestra el núcleo expuesto como recurso didáctico.'],
 nucleo:['Núcleo',0x9e8ee7,'Contiene el material genético.','Regula la expresión génica; no genera por sí solo el impulso.'],
 inicial:['Cono axónico y segmento inicial',0xf3ca74,'El segmento inicial suele iniciar el potencial de acción.','El cono axónico y el segmento inicial son regiones relacionadas pero distintas.'],
 axon:['Axón',0x31c6b7,'Conduce potenciales de acción hacia las terminales.','La longitud y el diámetro reales varían ampliamente.'],
 mielina:['Vainas de mielina',0xe2e8f0,'Aumentan el aislamiento eléctrico de segmentos axónicos.','En el SNC las producen oligodendrocitos; en el SNP, células de Schwann.'],
 nodos:['Nodos de Ranvier',0xf1bd4e,'Interrupciones entre vainas donde se regenera el potencial de acción.','La corriente local se extiende bajo la mielina.'],
 terminales:['Terminales axónicas',0xf38da6,'Comunican con células diana mediante sinapsis.','En sinapsis químicas pueden liberar neurotransmisores.']};
 const buttons = {};
 let selected='soma'; const meshes=[];
 function select(key){ selected=key; const p=parts[key]; $('#n3-name').textContent=p[0]; $('#n3-desc').textContent=p[2]; $('#n3-extra').textContent=p[3]; Object.entries(buttons).forEach(([k,b])=>b.setAttribute('aria-pressed',String(k===key))); meshes.forEach(m=>{m.material.emissive.setHex(m.userData.part===key?0x34454a:0);}); }
 Object.entries(parts).forEach(([key,p])=>{const b=document.createElement('button');b.type='button';b.textContent=p[0];b.style.setProperty('--part','#'+p[1].toString(16).padStart(6,'0'));b.addEventListener('click',()=>select(key));$('#n3-parts').append(b);buttons[key]=b;});select('soma');
 // Retroalimentación independiente de WebGL.
 const correct=['0','1','2','0']; const explanations=['El núcleo se encuentra en el soma.','La mielina aísla segmentos axónicos.','Los nodos permiten regenerar el potencial de acción.','Las terminales contactan con células diana.'];
 $('#n3-quiz').addEventListener('submit',e=>{e.preventDefault();const f=new FormData(e.currentTarget);let score=0;correct.forEach((a,i)=>{const ok=f.get('q'+i)===a;score+=Number(ok);$('#n3-feedback-'+i).textContent=(ok?'Correcto. ':'Revise. ')+explanations[i];});$('#n3-score').textContent=`${score}/4 respuestas correctas`;});
 $('#n3-quiz').addEventListener('reset',()=>{correct.forEach((_,i)=>$('#n3-feedback-'+i).textContent='');$('#n3-score').textContent='';});
 const host=$('#n3-canvas'); let renderer;
 try{renderer=new THREE.WebGLRenderer({antialias:true});}catch{ $('#n3-status').textContent='WebGL no disponible. Puede consultar las estructuras y realizar la autoevaluación.';return; }
 renderer.setPixelRatio(Math.min(devicePixelRatio,2));host.append(renderer.domElement);
 const scene=new THREE.Scene();scene.background=new THREE.Color(0x07111f);
 const camera=new THREE.PerspectiveCamera(40,1,.1,100);camera.position.set(0,3,15);
 const controls=new OrbitControls(camera,renderer.domElement);controls.target.set(0,0,0);controls.enableDamping=true;controls.minDistance=4;controls.maxDistance=32;
 scene.add(new THREE.HemisphereLight(0xe4f5ff,0x223044,2.2));const light=new THREE.DirectionalLight(0xffffff,3);light.position.set(-3,6,8);scene.add(light);
 const model=new THREE.Group();scene.add(model);
 const v=(x,y,z)=>new THREE.Vector3(x,y,z);
 function mesh(g,key,pos,scale){const m=new THREE.Mesh(g,new THREE.MeshStandardMaterial({color:parts[key][1],roughness:.53}));m.userData.part=key;if(pos)m.position.copy(pos);if(scale)m.scale.set(...scale);model.add(m);meshes.push(m);return m;}
 function ball(key,pos,r,scale){return mesh(new THREE.SphereGeometry(r,32,24),key,pos,scale);}
 function tube(key,points,r){return mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points),Math.max(12,points.length*8),r,10,false),key);}
 function segment(key,a,b,r){const d=b.clone().sub(a);const m=mesh(new THREE.CylinderGeometry(r,r,d.length(),24),key,a.clone().add(b).multiplyScalar(.5));m.quaternion.setFromUnitVectors(v(0,1,0),d.normalize());return m;}
 ball('soma',v(-3,0,0),.78,[1.15,1,.72]);ball('nucleo',v(-3,.05,.58),.35);
 // Arborización determinista con ramas de distinto grosor.
 for(let i=0;i<7;i++){const a=1.05+i*4.2/6;const dir=v(Math.cos(a),Math.sin(a),.18*Math.sin(i*2));const start=v(-3,0,0).addScaledVector(dir,.6);const mid=start.clone().addScaledVector(dir,.7);const end=mid.clone().addScaledVector(dir,.65);tube('dendritas',[start,mid,end],.075);for(const sign of [-1,1]){const branch=v(Math.cos(a+sign*.55),Math.sin(a+sign*.55),sign*.25);const tip=end.clone().addScaledVector(branch,.65);tube('dendritas',[mid.clone().lerp(end,.65),end,tip],.043);for(const s of [-1,1]){const t=tip.clone().add(v(Math.cos(a+sign*.55+s*.5),Math.sin(a+sign*.55+s*.5),s*.3).multiplyScalar(.38));tube('dendritas',[tip,t],.022);}}}
 const cone=mesh(new THREE.CylinderGeometry(.13,.34,.65,24),'inicial',v(-2.08,0,0));cone.rotation.z=-Math.PI/2;segment('inicial',v(-1.75,0,0),v(-1.3,0,0),.12);
 segment('axon',v(-1.3,0,0),v(4.1,0,0),.105);
 const sheaths=[];const nodePositions=[];
 for(let i=0;i<5;i++){const x=-.92+i*.98;const m=segment('mielina',v(x,0,0),v(x+.76,0,0),.24);sheaths.push(m);if(i<4){const n=x+.87;nodePositions.push(n);segment('nodos',v(n-.055,0,0),v(n+.055,0,0),.126);}}
 for(let i=-2;i<=2;i++){const tip=v(5.05, i*.42, .2*Math.sin(i*2));tube('terminales',[v(4.05,0,0),v(4.5,i*.18,.1*i),tip],.065);ball('terminales',tip,.14);}
 select('soma');
 // Pulso luminoso conceptual: destaca sucesivamente regiones, no una partícula real.
 const pulse=new THREE.Mesh(new THREE.SphereGeometry(.32,24,16),new THREE.MeshBasicMaterial({color:0xffff99,transparent:true,opacity:.55,depthWrite:false}));pulse.visible=false;scene.add(pulse);
 let running=false,elapsed=0,speed=1;const steps=[-1.5,...nodePositions,4.1];
 $('#n3-play').onclick=()=>{elapsed=0;running=true;$('#n3-status').textContent='Animación conceptual en curso.';};
 $('#n3-stop').onclick=()=>{running=false;pulse.visible=false;$('#n3-status').textContent='Animación detenida.';};
 $('#n3-speed').oninput=e=>{speed=Number(e.target.value);$('#n3-rate').textContent=speed+'×';};
 $('#n3-myelin').onchange=e=>sheaths.forEach(m=>m.visible=e.target.checked);
 $('#n3-reset').onclick=()=>{camera.position.set(0,3,15);controls.target.set(0,0,0);controls.update();};
 const ray=new THREE.Raycaster();let down;
 renderer.domElement.addEventListener('pointerdown',e=>down=[e.clientX,e.clientY]);
 renderer.domElement.addEventListener('pointerup',e=>{if(!down||Math.hypot(e.clientX-down[0],e.clientY-down[1])>5)return;const r=renderer.domElement.getBoundingClientRect();ray.setFromCamera(new THREE.Vector2((e.clientX-r.left)/r.width*2-1,-(e.clientY-r.top)/r.height*2+1),camera);const hit=ray.intersectObjects(meshes.filter(m=>m.visible),false)[0];if(hit)select(hit.object.userData.part);});
 function resize(){const w=host.clientWidth,h=host.clientHeight;if(!w||!h)return;renderer.setSize(w,h,false);camera.aspect=w/h;camera.updateProjectionMatrix();}new ResizeObserver(resize).observe(host);resize();
 let last=performance.now();renderer.setAnimationLoop(t=>{const dt=Math.min((t-last)/1000,.1);last=t;if(running){elapsed+=dt*speed;const index=Math.floor(elapsed/.65);if(index>=steps.length){running=false;pulse.visible=false;$('#n3-status').textContent='Secuencia completada: segmento inicial, nodos y terminales.';}else{pulse.visible=true;pulse.position.set(steps[index],0,0);pulse.scale.setScalar(1+.25*Math.sin(elapsed*18));}}controls.update();renderer.render(scene,camera);});
 $('#n3-status').textContent='Modelo listo. Explore las estructuras.';
}
