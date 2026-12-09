// Malla indexada y suavizado visual acotado; no modifica el volumen original.
export function indexMesh(p){
 if(p.length%9)throw Error('Triangulos invalidos');
 const map=new Map(),a=[],idx=new Uint32Array(p.length/3);
 for(let i=0;i<p.length;i+=3){const k=`${p[i]},${p[i+1]},${p[i+2]}`;let j=map.get(k);if(j===undefined){j=a.length/3;map.set(k,j);a.push(p[i],p[i+1],p[i+2]);}idx[i/3]=j;}
 return {raw:new Float32Array(a),idx};
}
export function smoothMesh(raw,idx,limit,passes=5){
 if(!Number.isFinite(limit)||limit<0)throw Error('Limite invalido');
 const n=raw.length/3,adj=Array.from({length:n},()=>new Set()),edges=new Map(),fixed=new Uint8Array(n);
 for(let i=0;i<idx.length;i+=3)for(let j=0;j<3;j++){const a=idx[i+j],b=idx[i+(j+1)%3];adj[a].add(b);adj[b].add(a);const k=Math.min(a,b)*n+Math.max(a,b);edges.set(k,(edges.get(k)||0)+1);}
 for(const [k,count] of edges)if(count!==2){fixed[Math.floor(k/n)]=1;fixed[k%n]=1;}
 // Fijar tambien vertices con abanicos de caras desconectados.
 const links=Array.from({length:n},()=>[]);
 for(let i=0;i<idx.length;i+=3)for(let j=0;j<3;j++)links[idx[i+j]].push([idx[i+(j+1)%3],idx[i+(j+2)%3]]);
 for(let i=0;i<n;i++){if(fixed[i]||!adj[i].size)continue;const seen=new Set([links[i][0][0]]);let changed=true;while(changed){changed=false;for(const [a,b] of links[i])if(seen.has(a)!==seen.has(b)){seen.add(a);seen.add(b);changed=true;}}if(seen.size!==adj[i].size)fixed[i]=1;}
 let p=raw.slice(),q=raw.slice();
 for(let pass=0;pass<passes;pass++)for(const factor of [.5,-.53]){
  for(let i=0;i<n;i++){const k=i*3;if(fixed[i]||!adj[i].size){q.set(raw.subarray(k,k+3),k);continue;}const avg=[0,0,0];for(const j of adj[i])for(let d=0;d<3;d++)avg[d]+=p[j*3+d];for(let d=0;d<3;d++)q[k+d]=p[k+d]+factor*(avg[d]/adj[i].size-p[k+d]);const dx=q[k]-raw[k],dy=q[k+1]-raw[k+1],dz=q[k+2]-raw[k+2],len=Math.hypot(dx,dy,dz);if(len>limit){const scale=limit/len; q[k]=raw[k]+dx*scale;q[k+1]=raw[k+1]+dy*scale;q[k+2]=raw[k+2]+dz*scale;}}
  [p,q]=[q,p];
 }
 return p;
}
