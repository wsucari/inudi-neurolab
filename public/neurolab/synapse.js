/* INUDI NeuroLab: modelo fenomenológico de transmisión química. */
(function () {
    'use strict';
    const types = {
        glu: { peak: 12, color: '#f5ca76', info: 'AMPA: respuesta despolarizante típica. Eliminación por transportadores neuronales y gliales.' },
        gaba: { peak: -8, color: '#b6a0ec', info: 'GABA-A: ejemplo hiperpolarizante con gradiente de cloruro supuesto. También puede producir inhibición por derivación sin hiperpolarizar.' },
        ach: { peak: 10, color: '#73c9e9', info: 'Receptor nicotínico: ejemplo despolarizante. La acetilcolinesterasa degrada la acetilcolina; otros receptores pueden producir efectos distintos.' }
    };
    // Curvas normalizadas, no constantes cinéticas ni concentraciones reales.
    function model(t, ca, rec, clear, type) {
        const release = (ca / 100) ** 2;
        const dt = Math.max(0, t - 5);
        const tau = 22 - 17 * clear / 100;
        const cleft = release * (1 - Math.exp(-dt / 2)) * Math.exp(-dt / tau);
        const bound = rec / 100 * cleft;
        return { release: t >= 5 ? release : 0, cleft, bound, voltage: -70 + types[type].peak * bound };
    }
    // Permite probar el modelo puro con Node sin inicializar el DOM.
    if (typeof module !== 'undefined' && module.exports) module.exports = { model };
    if (typeof document === 'undefined') return;
    const $ = id => document.getElementById('syn-' + id);
    if (!$('lab')) return;
    const ns = 'http://www.w3.org/2000/svg';
    const el = (parent, tag, attrs, text) => {
        const n = document.createElementNS(ns, tag);
        Object.entries(attrs).forEach(([k,v]) => n.setAttribute(k, v));
        if (text !== undefined) n.textContent = text;
        parent.appendChild(n); return n;
    };
    const clearGroup = id => $(id).replaceChildren();
    let time = 0, playing = false, last = 0, frame = 0;
    const params = () => [+$('ca').value, +$('rec').value, +$('clear').value, $('type').value];
    function graph(p) {
        const svg = $('graph'); svg.replaceChildren();
        const x = t => 55 + t / 60 * 640;
        const y = v => 16 + ( -55 - v) / 30 * 205;
        [-85,-80,-75,-70,-65,-60,-55].forEach(v => {
            el(svg,'line',{x1:55,x2:695,y1:y(v),y2:y(v),stroke:v===-70?'#94a3b8':'#294056','stroke-dasharray':v===-70?'5 4':'0'});
            el(svg,'text',{x:48,y:y(v)+4,'text-anchor':'end'},v);
        });
        [0,10,20,30,40,50,60].forEach(t=>el(svg,'text',{x:x(t),y:239,'text-anchor':'middle'},t));
        el(svg,'text',{x:12,y:12},'mV'); el(svg,'text',{x:375,y:255,'text-anchor':'middle'},'Tiempo ilustrativo (ms)');
        const d = Array.from({length:301},(_,i)=>`${i?'L':'M'}${x(i/5)} ${y(model(i/5,...p).voltage)}`).join(' ');
        el(svg,'path',{d,fill:'none',stroke:types[p[3]].color,'stroke-width':3});
        el(svg,'line',{x1:x(time),x2:x(time),y1:16,y2:221,stroke:'#ffffff'});
        el(svg,'circle',{cx:x(time),cy:y(model(time,...p).voltage),r:5,fill:'#ffffff'});
    }
    function render() {
        const p = params(), [ca,rec,clear,type] = p, m = model(time,...p), color = types[type].color;
        $('time').value = time; $('t').textContent = time.toFixed(1)+' ms';
        $('ca-out').textContent=ca+'%'; $('rec-out').textContent=rec+'%'; $('clear-out').textContent=clear+'%';
        $('type-info').textContent=types[type].info;
        $('release').textContent=Math.round(m.release*100)+'%'; $('bound').textContent=Math.round(m.bound*100)+'%'; $('voltage').textContent=m.voltage.toFixed(2)+' mV';
        const phase = time<1?0:time<5?1:time<10?2:time<22?3:4;
        $('phase').textContent=['Reposo','Llegada de señal y entrada de calcio','Liberación y difusión','Interacción con receptores','Eliminación y recuperación'][phase];
        $('explain').textContent=['Las vesículas contienen neurotransmisores.','La despolarización favorece la apertura de canales de Ca²⁺.','El calcio facilita la fusión de vesículas con la membrana.','Los receptores compatibles modifican la respuesta de la célula diana.','La eliminación reduce la disponibilidad del mensajero.'][phase];
        $('outcome').textContent = ca===0?'Sin liberación modelada: canales de calcio no disponibles.':rec===0?'Puede existir liberación sin respuesta: no hay receptores disponibles.':type==='gaba'?'Ejemplo inhibitorio hiperpolarizante.':'Ejemplo de respuesta excitatoria graduada.';
        ['vesicles','calcium','particles','receptors','signal'].forEach(clearGroup);
        for(let i=0;i<8;i++){
            const x=170+(i%4)*95,y=145+Math.floor(i/4)*55;
            el($('vesicles'),'circle',{cx:x,cy:y,r:18,fill:'#101e30',stroke:color,'stroke-width':2,opacity:time>=5&&i>=8-Math.round(m.release*8)?0.3:1});
            for(let j=0;j<4;j++)el($('vesicles'),'circle',{cx:x+Math.cos(j*1.57)*8,cy:y+Math.sin(j*1.57)*8,r:3,fill:color});
        }
        for(let i=0;i<4;i++){
            const x=145+i*115;
            el($('calcium'),'rect',{x:x-8,y:224,width:16,height:18,rx:4,fill:'#60a5fa',opacity:i<Math.ceil(ca/25)?1:.25});
            if(time>=1&&time<10&&i<Math.ceil(ca/25)) el($('calcium'),'path',{d:`M${x} 262V205l-5 7m5 -7 5 7`,stroke:'#60a5fa','stroke-width':2,fill:'none'});
        }
        for(let i=0;i<Math.round(m.cleft*40);i++){
            const x=140+(i*73)%360,y=251+(i*19+time*3)%49;
            el($('particles'),'circle',{cx:x,cy:y,r:4,fill:color});
        }
        for(let i=0;i<8;i++){
            const x=145+i*50, available=i<Math.round(rec/100*8), occupied=i<Math.round(m.bound*8);
            el($('receptors'),'path',{d:`M${x-9} 301v29h18v-29l-9 8z`,fill:available?color:'#475569',opacity:available?1:.4});
            if(occupied)el($('receptors'),'circle',{cx:x,cy:298,r:5,fill:color,stroke:'#fff'});
        }
        if(time>=1&&time<5)el($('signal'),'text',{x:320,y:76,'text-anchor':'middle',style:'fill:#f5ca76'},'Señal eléctrica');
        graph(p);
    }
    function pause(){playing=false;cancelAnimationFrame(frame);}
    function tick(now){if(!playing)return; if(last)time=Math.min(60,time+(now-last)*.015);last=now;render();if(time>=60){pause();return;}frame=requestAnimationFrame(tick);}
    $('play').addEventListener('click',()=>{if(playing)return;if(time>=60)time=0;playing=true;last=0;frame=requestAnimationFrame(tick);});
    $('pause').addEventListener('click',pause);
    $('reset').addEventListener('click',()=>{pause();time=0;$('ca').value=80;$('rec').value=80;$('clear').value=50;$('type').value='glu';render();});
    $('time').addEventListener('input',()=>{pause();time=+$('time').value;render();});
    ['ca','rec','clear','type'].forEach(id=>$(id).addEventListener('input',render));
    const answers=[0,1,1,2,0], explanations=['El Ca²⁺ facilita la fusión vesicular.','Sin receptores compatibles no hay respuesta modelada.','AMPA es un receptor ionotrópico de glutamato.','Una eliminación más rápida reduce la permanencia del mensajero.','La respuesta depende del receptor y del contexto celular.'];
    $('quiz').addEventListener('submit',e=>{e.preventDefault();const data=new FormData(e.currentTarget);let score=0;answers.forEach((a,i)=>{const ok=Number(data.get('q'+i))===a;score+=Number(ok);$('feedback-'+i).textContent=(ok?'Correcto. ':'Revise. ')+explanations[i];});$('score').textContent=`${score} de ${answers.length} respuestas correctas.`;});
    $('quiz').addEventListener('reset',()=>{answers.forEach((_,i)=>$('feedback-'+i).textContent='');$('score').textContent='';});
    render();
})();
