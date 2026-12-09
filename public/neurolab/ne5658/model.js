// Modelos didácticos, sin parámetros ajustados a personas.
(function(g){'use strict';
function check(x,a,b){if(!Number.isFinite(x)||x<a||x>b)throw Error('Parametro fuera de rango');}
function conditioning(alpha,n,contingency){check(alpha,0,1);check(n,1,30);check(contingency,0,1);let a=0,b=0;return Array.from({length:2*n+1},(_,x)=>{if(x){let target=x<=n?1:0;a+=alpha*(target-a);b+=alpha*((x<=n?contingency:0)-b)}return {x,a,b}})}
function habit(rate,days,context){check(rate,0,1);check(days,1,90);check(context,0,1);let a=0,b=0;return Array.from({length:days+1},(_,x)=>{if(x){a+=rate*(1-a);b+=rate*context*(1-b)}return {x,a,b}})}
function memory(k,mod,initial){check(k,.01,1);check(mod,0,1);check(initial,0,1);return Array.from({length:31},(_,x)=>({x,a:initial*Math.exp(-k*x),b:initial*Math.exp(-k*(1-mod*.7)*x)}))}
const api={conditioning,habit,memory};if(typeof module==='object')module.exports=api;else g.NE5658=api;
})(typeof globalThis==='object'?globalThis:this);
