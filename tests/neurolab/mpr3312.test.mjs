import assert from 'node:assert/strict';
import {project,ras,scenePoint,planes} from '../../resources/js/neurolab/atlas331-mpr.mjs';
import {voxel} from '../../resources/js/neurolab/atlas331-parser.mjs';
const v={w:256,h:256,z:256,spacing:[.9,.9,.9],affine:[.9,.9,.9,-1,0,0,0,0,-1,0,1,0,.081398,39.01956,-25.560745]};let n=0;
for(const p of [[0,0,0],[255,255,255],[128,128,128],[11,42,205]])for(const axis of planes){assert.deepEqual(voxel(v,axis,...project(axis,p,v)),p);n++;}
assert.deepEqual(ras(v,[128,128,128]),v.affine.slice(12));n++;
assert.deepEqual(scenePoint(v,[128,128,128]),[0,0,0]);n++;
assert.deepEqual(scenePoint(v,[129,130,131]),[-.9,-1.8,-2.7]);n++;
assert.ok(Math.abs(ras(v,[129,128,128])[0]-(v.affine[12]-.9))<1e-10);n++;
console.log(`${n} comprobaciones correctas.`);
