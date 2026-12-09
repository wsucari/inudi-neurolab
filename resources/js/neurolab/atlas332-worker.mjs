import {volume} from './atlas331-parser.mjs';
import {catalog,extract} from './atlas332-model.mjs';
import {indexMesh,smoothMesh} from './atlas332-smooth.mjs';
// Trabajo pesado fuera del hilo de interfaz.
self.onmessage=({data:buffer})=>{try{const v=volume(buffer),data=extract(v,catalog.map(e=>e.id)),transfer=[];let done=0;for(const e of data.values()){const {raw,idx}=indexMesh(e.positions);delete e.positions;e.raw=raw;e.idx=idx;e.smooth=smoothMesh(raw,idx,Math.min(...v.spacing)*.5);transfer.push(raw.buffer,idx.buffer,e.smooth.buffer);self.postMessage({progress:++done});}self.postMessage({data},transfer);}catch(e){self.postMessage({error:e.message});}};
