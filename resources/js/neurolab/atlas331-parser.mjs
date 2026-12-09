// Lectura de formatos binarios FreeSurfer; no se generan coordenadas artificiales.
export function surface(buffer){
 const d=new DataView(buffer);if(d.byteLength<20||d.getUint8(0)!==255||d.getUint8(1)!==255||d.getUint8(2)!==254)throw Error('Superficie triangular incompatible');
 let o=3;for(let i=0;i<2;i++){while(o<d.byteLength&&d.getUint8(o++)!==10){} }
 const n=d.getInt32(o),f=d.getInt32(o+4);o+=8;if(n<3||n>500000||f<1||f>1000000||o+12*(n+f)>d.byteLength)throw Error('Dimensiones de superficie incorrectas');
 const p=new Float32Array(n*3),idx=new Uint32Array(f*3);
 for(let i=0;i<n;i++){const x=d.getFloat32(o),y=d.getFloat32(o+4),z=d.getFloat32(o+8);o+=12;if(![x,y,z].every(Number.isFinite))throw Error('Coordenada invalida');p.set([x,z,-y],i*3);}
 for(let i=0;i<idx.length;i++){const j=d.getInt32(o);o+=4;if(j<0||j>=n)throw Error('Indice invalido');idx[i]=j;}
 return {p,idx,n,f};
}
export function annotation(buffer,n){
 const d=new DataView(buffer);let o=0;const read=()=>{const x=d.getInt32(o);o+=4;return x;};const str=()=>{const l=read();if(l<1||l>10000||o+l>d.byteLength)throw Error('Texto de anotacion invalido');const s=new TextDecoder().decode(new Uint8Array(buffer,o,l)).replace(/\0+$/,'');o+=l;return s;};
 if(read()!==n)throw Error('Anotacion y superficie incompatibles');const codes=new Uint32Array(n),seen=new Uint8Array(n);for(let i=0;i<n;i++){const v=read(),c=read();if(v<0||v>=n||seen[v])throw Error('Vertice de anotacion invalido');seen[v]=1;codes[v]=c&0xffffff;}
 if(read()===0)throw Error('Sin tabla de colores');const version=read();const map=new Map();const item=()=>{const name=str(),r=read(),g=read(),b=read();read();if([r,g,b].some(x=>x<0||x>255))throw Error('Color invalido');map.set(r+256*g+65536*b,{name,r,g,b});};
 if(version>0){if(version>1000)throw Error('Tabla invalida');str();for(let i=0;i<version;i++)item();}else{if(version!==-2)throw Error('Version de tabla incompatible');const max=read();str();const count=read();if(count<1||count>1000||max<count)throw Error('Tabla invalida');for(let i=0;i<count;i++){read();item();}}
 return {codes,map};
}
export function faceCode(a,b,c){return a===b||a===c?a:b===c?b:a;}
// MGH, datos ya descomprimidos. Ejes CRS nativos; solo volumen de un frame.
export function volume(buffer){const d=new DataView(buffer);if(d.byteLength<284||d.getInt32(0)!==1)throw Error('MGH incompatible');const w=d.getInt32(4),h=d.getInt32(8),z=d.getInt32(12),frames=d.getInt32(16),type=d.getInt32(20);const size=({0:1,1:4,3:4,4:2})[type];if(!size||frames!==1||[w,h,z].some(x=>x<1||x>512)||284+w*h*z*size>d.byteLength||d.getInt16(28)!==1)throw Error('Volumen incompatible');const spacing=[0,1,2].map(i=>d.getFloat32(30+i*4));if(spacing.some(x=>!Number.isFinite(x)||x<=0))throw Error('Espaciado invalido');const affine=Array.from({length:15},(_,i)=>d.getFloat32(30+i*4));if(affine.some(x=>!Number.isFinite(x)))throw Error('Cabecera espacial invalida');const get=(x,y,k)=>{const o=284+(x+w*(y+h*k))*size;return type===0?d.getUint8(o):type===1?d.getInt32(o):type===3?d.getFloat32(o):d.getInt16(o);};return {w,h,z,spacing,affine,get};}
export function sameGrid(a,b){return a.w===b.w&&a.h===b.h&&a.z===b.z&&a.affine.every((v,i)=>Math.abs(v-b.affine[i])<1e-4);}
// En espacio tkregister: C crece a izquierda, R hacia inferior, S hacia anterior.
export function sliceShape(v,axis){return axis==='sagital'?[v.z,v.h,v.w]:axis==='coronal'?[v.w,v.h,v.z]:[v.w,v.z,v.h];}
export function voxel(v,axis,k,x,y){return axis==='sagital'?[k,y,x]:axis==='coronal'?[x,y,k]:[x,k,v.z-1-y];}
