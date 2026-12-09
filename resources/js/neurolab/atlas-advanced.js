import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
// No se fabrican coordenadas ni mallas. Solo se usan nombres del GLB documentado.
const root = document.getElementById('atlas-advanced');
if (root) init(root);
function init(root) {
 const $ = id => root.querySelector('#'+id);
 const data = JSON.parse($('aa-data').textContent), byId = new Map(data.map(s=>[s.id,s]));
 const list = [...root.querySelectorAll('.aa-structure')], viewport = $('aa-viewport');
 let selected = null, meshes = [], renderer, scene, camera, controls, model, radius=1, center=new THREE.Vector3(), inverted=false;
 const plane = new THREE.Plane(new THREE.Vector3(1,0,0),0);
 const norm = s=>s.normalize('NFD').replace(/\p{Diacritic}/gu,'').toLowerCase();
 const node = (tag,text) => {const e=document.createElement(tag);e.textContent=text;return e;};
 const status = text=>{$('aa-status').textContent=text;};
 function select(id) {
   selected=byId.get(id); if(!selected)return;
   list.forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.id===id)));
   const panel=$('aa-details');panel.replaceChildren(node('p',selected.category),node('h3',selected.name),node('h4','Ubicación anatómica'),node('p',selected.description),node('h4','Función y aprendizaje'),node('p',selected.function));
   if(meshes.length && !meshes.some(m=>m.userData.aaId===id))panel.append(node('p','Esta ficha no tiene una malla reconocida en el archivo cargado.'));
   if(selected.category==='Profunda')$('aa-mode').value='deep';else if($('aa-mode').value==='deep')$('aa-mode').value='all';
   apply();
 }
 function apply(){
   const mode=$('aa-mode').value, axis=$('aa-cut').value, factor=Number($('aa-position').value)/100;
   if(axis!=='none'){const n=new THREE.Vector3();n[axis]=inverted?-1:1;const point=center.clone();point[axis]+=factor*radius;plane.setFromNormalAndCoplanarPoint(n,point);}
   for(const m of meshes){const s=byId.get(m.userData.aaId);m.visible=mode==='isolate'?s.id===selected?.id:mode==='deep'?s.category==='Profunda':s.category!=='Profunda';
      m.material.clippingPlanes=axis==='none'?[]:[plane];m.material.needsUpdate=true;m.material.emissive.set(s.id===selected?.id?0x283f3d:0x000000);}
   if(renderer)render();
 }
 function filter(){const search=norm($('aa-search').value),category=$('aa-category').value;list.forEach(b=>{const s=byId.get(b.dataset.id);b.hidden=(!norm(s.name+' '+s.description).includes(search))||(category&&category!==s.category);});}
 $('aa-search').addEventListener('input',filter);$('aa-category').addEventListener('change',filter);
 list.forEach(b=>b.addEventListener('click',()=>select(b.dataset.id)));
 for(const id of ['aa-mode','aa-cut','aa-position'])$(id).addEventListener('input',apply);
 $('aa-invert').addEventListener('click',()=>{inverted=!inverted;$('aa-invert').setAttribute('aria-pressed',String(inverted));apply();});
 $('aa-quiz-start').addEventListener('click',()=>{
   const shuffle=a=>{a=[...a];for(let i=a.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[a[i],a[j]]=[a[j],a[i]];}return a;};
   const target=shuffle(data)[0], options=shuffle([target,...shuffle(data.filter(s=>s.id!==target.id)).slice(0,3)]), panel=$('aa-quiz');
   panel.replaceChildren(node('p',target.question));for(const s of options){const b=node('button',s.name);b.type='button';b.addEventListener('click',()=>{panel.querySelectorAll('button').forEach(x=>x.disabled=true);panel.append(node('p',s.id===target.id?'Correcto.':'Respuesta correcta: '+target.name));select(target.id);});panel.append(b);}
 });
 const evidenceQuiz=$('aa-evidence-quiz');
 if(evidenceQuiz)evidenceQuiz.addEventListener('submit',event=>{event.preventDefault();const values=new FormData(evidenceQuiz);const score=data.filter((entry,i)=>values.get('q'+i)===entry.id).length;let result=$('aa-practice-score');if(!result){result=node('p','');result.id='aa-practice-score';result.setAttribute('role','status');evidenceQuiz.append(result);}result.textContent=`Práctica: ${score}/${data.length}.`;} );
 const views={left:[-1,0,0],right:[1,0,0],front:[0,0,1],back:[0,0,-1],top:[0,1,0.001],bottom:[0,-1,0.001],reset:[1,.45,1]};
 function view(id){if(!camera||!model)return;camera.position.copy(center).add(new THREE.Vector3(...views[id]).normalize().multiplyScalar(radius*3.25));controls.target.copy(center);controls.update();render();}
 root.querySelectorAll('[data-view]').forEach(b=>b.addEventListener('click',()=>view(b.dataset.view)));
 function render(){if(renderer&&scene&&camera)renderer.render(scene,camera);}
 select(data[0].id);
 if(!root.dataset.model)return;
 try{
   renderer=new THREE.WebGLRenderer({antialias:true});renderer.setPixelRatio(Math.min(window.devicePixelRatio||1,2));renderer.localClippingEnabled=true;renderer.setClearColor(0x101d2b);viewport.replaceChildren(renderer.domElement);
   scene=new THREE.Scene();camera=new THREE.PerspectiveCamera(40,1,.01,10000);controls=new OrbitControls(camera,renderer.domElement);controls.enableDamping=false;controls.addEventListener('change',render);
   scene.add(new THREE.HemisphereLight(0xf4f9ff,0x576371,2.2));const light=new THREE.DirectionalLight(0xffffff,2.4);light.position.set(1,2,3);scene.add(light);const fill=new THREE.DirectionalLight(0xffffff,1);fill.position.set(-2,1,-2);scene.add(fill);
   const resize=()=>{const w=Math.max(1,viewport.clientWidth),h=Math.max(1,viewport.clientHeight);renderer.setSize(w,h);camera.aspect=w/h;camera.updateProjectionMatrix();render();};new ResizeObserver(resize).observe(viewport);resize();
   new GLTFLoader().load(root.dataset.model,gltf=>{
      model=gltf.scene;scene.add(model);model.updateMatrixWorld(true);
      // GLTFLoader puede asignar nombres unicos: se acepta solo coincidencia exacta o sufijo numerico.
      model.traverse(o=>{if(!o.isMesh)return;let id=null;for(let n=o;n&&n!==model;n=n.parent){const name=n.name.replace(/_\d+$/,'');if(byId.has(name)){id=name;break;}}if(!id){o.visible=false;return;}o.userData.aaId=id;const s=byId.get(id);o.material=new THREE.MeshStandardMaterial({color:s.color,roughness:.78,side:THREE.DoubleSide});meshes.push(o);});
      if(!meshes.length){status('No se reconocen mallas anatómicas.');return;}
      const box=new THREE.Box3();for(const m of meshes)box.expandByObject(m);const sphere=box.getBoundingSphere(new THREE.Sphere());center.copy(sphere.center);radius=Math.max(sphere.radius,.01);camera.near=radius/100;camera.far=radius*100;camera.updateProjectionMatrix();controls.minDistance=radius*.15;controls.maxDistance=radius*12;
      const count=new Set(meshes.map(m=>m.userData.aaId)).size;status(`${count}/${data.length} grupos de mallas reconocidos`);view('reset');select(selected.id);
   },undefined,()=>status('No se pudo leer el GLB. Compruebe el archivo y la consola.'));
   const pointer=new THREE.Vector2(), ray=new THREE.Raycaster();let start=null;
   renderer.domElement.addEventListener('pointerdown',e=>{start=[e.clientX,e.clientY];});renderer.domElement.addEventListener('pointerup',e=>{if(!start||Math.hypot(e.clientX-start[0],e.clientY-start[1])>5)return;const r=renderer.domElement.getBoundingClientRect();pointer.set((e.clientX-r.left)/r.width*2-1,-(e.clientY-r.top)/r.height*2+1);ray.setFromCamera(pointer,camera);const hits=ray.intersectObjects(meshes.filter(m=>m.visible),false);const hit=hits.find(h=>$('aa-cut').value==='none'||plane.distanceToPoint(h.point)>=0);if(hit)select(hit.object.userData.aaId);});
 }catch(e){status('WebGL no disponible. Puede consultar las fichas y autoevaluación.');viewport.replaceChildren(node('p','No se pudo inicializar el visor 3D.'));}
}
