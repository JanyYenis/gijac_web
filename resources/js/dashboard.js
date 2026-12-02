/* GIJAC WEB — Dashboard premium */
$(function(){
  if(window.AOS) AOS.init({duration:700, once:true, offset:30});

  /* Clock + sync time */
  function pad(n){return n<10?'0'+n:n}
  function tick(){
    const d = new Date();
    $('#clock').text(pad(d.getHours())+':'+pad(d.getMinutes()));
    $('#today').text(d.toLocaleDateString('es-ES',{weekday:'long',day:'numeric',month:'long'}));
    $('#syncTime').text(pad(d.getHours())+':'+pad(d.getMinutes())+':'+pad(d.getSeconds()));
  }
  tick(); setInterval(tick, 1000);

  /* Sidebar toggle (mobile) */
  $('#toggleSidebar').on('click', e=>{ e.stopPropagation(); $('#sidebar').toggleClass('open'); });
  $(document).on('click', e=>{
    if($(window).width()<992 && !$(e.target).closest('#sidebar,#toggleSidebar').length){
      $('#sidebar').removeClass('open');
    }
  });

  /* Theme toggle (visual only) */
  $('#themeToggle').on('click', function(){
    $('body').toggleClass('light');
    $(this).find('i').toggleClass('bi-moon-stars bi-sun');
  });

  /* Sidebar active state */
  $('.gw-side-link').on('click', function(e){
    e.preventDefault();
    $('.gw-side-link').removeClass('active');
    $(this).addClass('active');
  });

  /* ============ THREE.js NEURAL BACKGROUND ============ */
  (function(){
    const canvas = document.getElementById('dashBg');
    if(!canvas || typeof THREE === 'undefined') return;
    if(window.innerWidth < 720) return;

    const scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x03060f, 0.022);
    const camera = new THREE.PerspectiveCamera(60, innerWidth/innerHeight, 0.1, 1000);
    camera.position.set(0,0,32);
    const renderer = new THREE.WebGLRenderer({canvas, antialias:true, alpha:true});
    renderer.setPixelRatio(Math.min(devicePixelRatio,2));
    renderer.setSize(innerWidth, innerHeight, false);
    renderer.setClearColor(0x000000,0);

    const group = new THREE.Group(); scene.add(group);
    const colors=[0x3B82F6,0x22d3ee,0x8B5CF6,0x1e90ff];
    const NODES=[]; const geo=new THREE.SphereGeometry(0.12,8,8);
    for(let i=0;i<140;i++){
      const m=new THREE.MeshBasicMaterial({color:colors[i%4], transparent:true, opacity:.8});
      const s=new THREE.Mesh(geo,m);
      const r=14+Math.random()*12, th=Math.random()*Math.PI*2, ph=Math.acos(2*Math.random()-1);
      s.position.set(r*Math.sin(ph)*Math.cos(th), r*Math.sin(ph)*Math.sin(th)*.6, r*Math.cos(ph)*.7);
      s.userData={base:s.position.clone(), sp:.3+Math.random()*.6, p:Math.random()*Math.PI*2};
      group.add(s); NODES.push(s);
    }
    const linePos=[], pairs=[];
    for(let i=0;i<NODES.length;i++) for(let j=i+1;j<NODES.length;j++){
      if(NODES[i].position.distanceTo(NODES[j].position)<5){
        linePos.push(NODES[i].position.x,NODES[i].position.y,NODES[i].position.z,NODES[j].position.x,NODES[j].position.y,NODES[j].position.z);
        pairs.push([i,j]);
      }
    }
    const lg=new THREE.BufferGeometry();
    lg.setAttribute('position', new THREE.Float32BufferAttribute(linePos,3));
    const lines=new THREE.LineSegments(lg, new THREE.LineBasicMaterial({color:0x3B82F6, transparent:true, opacity:.18}));
    group.add(lines);

    const mouse={x:0,y:0,tx:0,ty:0};
    addEventListener('mousemove', e=>{ mouse.tx=(e.clientX/innerWidth-.5)*2; mouse.ty=(e.clientY/innerHeight-.5)*2; });
    addEventListener('resize', ()=>{ renderer.setSize(innerWidth,innerHeight,false); camera.aspect=innerWidth/innerHeight; camera.updateProjectionMatrix(); });
    const clock=new THREE.Clock();
    (function loop(){
      const t=clock.getElapsedTime();
      mouse.x+=(mouse.tx-mouse.x)*.04; mouse.y+=(mouse.ty-mouse.y)*.04;
      group.rotation.y=t*.04+mouse.x*.25;
      group.rotation.x=mouse.y*.15;
      NODES.forEach(n=>{
        n.userData.p+=.04*n.userData.sp;
        n.scale.setScalar(1+Math.sin(n.userData.p)*.25);
        n.position.y=n.userData.base.y+Math.sin(t*n.userData.sp+n.userData.p)*.3;
        n.material.opacity=.5+Math.sin(n.userData.p)*.3;
      });
      const arr=lines.geometry.attributes.position.array;
      for(let k=0;k<pairs.length;k++){
        const [a,b]=pairs[k];
        arr[k*6]=NODES[a].position.x; arr[k*6+1]=NODES[a].position.y; arr[k*6+2]=NODES[a].position.z;
        arr[k*6+3]=NODES[b].position.x; arr[k*6+4]=NODES[b].position.y; arr[k*6+5]=NODES[b].position.z;
      }
      lines.geometry.attributes.position.needsUpdate=true;
      renderer.render(scene,camera);
      requestAnimationFrame(loop);
    })();
  })();

  /* ============ COUNTERS (GSAP) ============ */
  function animateCounter(el){
    const target=+el.dataset.count||0;
    const prefix=el.dataset.prefix||'';
    if(!window.gsap){ el.textContent=prefix+target.toLocaleString(); return; }
    const obj={v:0};
    gsap.to(obj,{v:target, duration:1.8, ease:'power2.out',
      onUpdate(){ el.textContent=prefix+Math.floor(obj.v).toLocaleString(); }});
  }
  const io = new IntersectionObserver(es=>es.forEach(e=>{
    if(e.isIntersecting){ animateCounter(e.target); io.unobserve(e.target); }
  }),{threshold:.3});
  document.querySelectorAll('[data-count]').forEach(el=>io.observe(el));

  /* ============ UPTIME BARS ============ */
  (function(){
    const $u=$('.gw-uptime-bars'); if(!$u.length) return;
    let html='';
    for(let i=0;i<30;i++){
      const cls = (i===8) ? 'warn' : (i===17 ? 'warn' : '');
      const h = 50 + Math.random()*50;
      html += `<span class="${cls}" style="height:${h}%"></span>`;
    }
    $u.html(html);
  })();

  /* ============ ANALYTICS CHART (canvas, no library) ============ */
  (function(){
    const cv=document.getElementById('analyticsChart'); if(!cv) return;
    const ctx=cv.getContext('2d');
    let W,H,dpr=devicePixelRatio||1;
    const labels=['Jul','Ago','Sep','Oct','Nov','Dic','Ene','Feb','Mar','Abr','May','Jun'];
    const data = {
      '12m':{
        a:[22,28,31,34,38,42,40,46,52,48,55,62],
        b:[35,40,38,46,50,55,58,62,70,75,82,90],
        c:[14,18,22,26,30,28,34,40,42,48,55,60]
      }
    };
    let current = data['12m'];
    let hoverX = -1;

    function resize(){
      W = cv.width = cv.offsetWidth*dpr;
      H = cv.height = cv.offsetHeight*dpr;
      draw();
    }
    function draw(){
      ctx.clearRect(0,0,W,H);
      const padL=40*dpr, padR=20*dpr, padT=20*dpr, padB=30*dpr;
      const cw=W-padL-padR, ch=H-padT-padB;
      const all=[...current.a,...current.b,...current.c];
      const max=Math.max(...all)*1.1;
      // grid
      ctx.strokeStyle='rgba(120,160,255,.08)'; ctx.lineWidth=1;
      for(let i=0;i<=4;i++){
        const y=padT+ch*(i/4);
        ctx.beginPath(); ctx.moveTo(padL,y); ctx.lineTo(W-padR,y); ctx.stroke();
        ctx.fillStyle='rgba(139,154,192,.6)'; ctx.font=(10*dpr)+'px Inter';
        ctx.textAlign='right'; ctx.fillText(Math.round(max-(max/4)*i), padL-8*dpr, y+3*dpr);
      }
      // x labels
      ctx.fillStyle='rgba(139,154,192,.7)'; ctx.textAlign='center';
      labels.forEach((l,i)=>{
        const x=padL+cw*(i/(labels.length-1));
        ctx.fillText(l, x, H-8*dpr);
      });
      function plot(arr, color, fill){
        ctx.beginPath();
        arr.forEach((v,i)=>{
          const x=padL+cw*(i/(arr.length-1));
          const y=padT+ch-(v/max)*ch;
          if(i===0) ctx.moveTo(x,y); else {
            const px=padL+cw*((i-1)/(arr.length-1));
            const py=padT+ch-(arr[i-1]/max)*ch;
            const cpx=(x+px)/2;
            ctx.bezierCurveTo(cpx,py,cpx,y,x,y);
          }
        });
        if(fill){
          const last=padL+cw;
          ctx.lineTo(last, padT+ch); ctx.lineTo(padL, padT+ch); ctx.closePath();
          const g=ctx.createLinearGradient(0,padT,0,padT+ch);
          g.addColorStop(0,color+'66'); g.addColorStop(1,color+'00');
          ctx.fillStyle=g; ctx.fill();
        } else {
          ctx.strokeStyle=color; ctx.lineWidth=2.2*dpr;
          ctx.shadowColor=color; ctx.shadowBlur=8*dpr;
          ctx.stroke(); ctx.shadowBlur=0;
        }
      }
      plot(current.a,'#3B82F6',true);  plot(current.a,'#3B82F6',false);
      plot(current.b,'#22d3ee',true);  plot(current.b,'#22d3ee',false);
      plot(current.c,'#8B5CF6',true);  plot(current.c,'#8B5CF6',false);

      // points
      [['a','#3B82F6'],['b','#22d3ee'],['c','#8B5CF6']].forEach(([k,col])=>{
        current[k].forEach((v,i)=>{
          const x=padL+cw*(i/(current[k].length-1));
          const y=padT+ch-(v/max)*ch;
          ctx.fillStyle='#03060f'; ctx.beginPath(); ctx.arc(x,y,3.5*dpr,0,Math.PI*2); ctx.fill();
          ctx.fillStyle=col; ctx.beginPath(); ctx.arc(x,y,2.4*dpr,0,Math.PI*2); ctx.fill();
        });
      });
    }
    resize(); addEventListener('resize', resize);

    $('.gw-tabs button').on('click', function(){
      $(this).siblings().removeClass('active'); $(this).addClass('active');
      // animate values toward random variations for visual feedback
      const factor = {'12m':1,'6m':.85,'30d':.55,'7d':.3}[$(this).data('range')]||1;
      current = {
        a: data['12m'].a.map(v=>Math.round(v*factor*(.9+Math.random()*.25))),
        b: data['12m'].b.map(v=>Math.round(v*factor*(.9+Math.random()*.25))),
        c: data['12m'].c.map(v=>Math.round(v*factor*(.9+Math.random()*.25)))
      };
      draw();
    });
  })();

  /* ============ FLOW CANVAS (animated lines) ============ */
  (function(){
    const cv=document.getElementById('flowCanvas'); if(!cv) return;
    const ctx=cv.getContext('2d');
    const wrap=cv.parentElement;
    let W,H,dpr=devicePixelRatio||1, packets=[];
    const links = [
      ['5%','50%','22%','18%'],
      ['5%','50%','22%','82%'],
      ['22%','18%','45%','50%'],
      ['22%','82%','45%','50%'],
      ['45%','50%','68%','20%'],
      ['45%','50%','68%','80%'],
      ['68%','20%','88%','35%'],
      ['68%','80%','88%','65%'],
      ['88%','35%','88%','65%']
    ];
    function pct(v,d){return parseFloat(v)/100 * d}
    function resize(){
      W=cv.width=wrap.clientWidth*dpr; H=cv.height=wrap.clientHeight*dpr;
    }
    function drawLine(x1,y1,x2,y2,color){
      ctx.strokeStyle=color; ctx.lineWidth=1.4*dpr;
      ctx.beginPath();
      const cx=(x1+x2)/2;
      ctx.moveTo(x1,y1); ctx.bezierCurveTo(cx,y1,cx,y2,x2,y2);
      ctx.stroke();
    }
    function bezPoint(t,x1,y1,x2,y2){
      const cx=(x1+x2)/2;
      const u=1-t;
      const x = u*u*u*x1 + 3*u*u*t*cx + 3*u*t*t*cx + t*t*t*x2;
      const y = u*u*u*y1 + 3*u*u*t*y1 + 3*u*t*t*y2 + t*t*t*y2;
      return {x,y};
    }
    function spawn(){
      const l=links[Math.floor(Math.random()*links.length)];
      packets.push({l, t:0, sp:.005+Math.random()*.008, c:['#22d3ee','#3B82F6','#8B5CF6'][Math.floor(Math.random()*3)]});
    }
    setInterval(spawn, 380);
    function tick(){
      ctx.clearRect(0,0,W,H);
      links.forEach(l=>{
        drawLine(pct(l[0],W),pct(l[1],H),pct(l[2],W),pct(l[3],H),'rgba(120,160,255,.18)');
      });
      packets = packets.filter(p=>p.t<1);
      packets.forEach(p=>{
        p.t += p.sp;
        const x1=pct(p.l[0],W),y1=pct(p.l[1],H),x2=pct(p.l[2],W),y2=pct(p.l[3],H);
        const pt=bezPoint(p.t,x1,y1,x2,y2);
        // glow trail
        const grad=ctx.createRadialGradient(pt.x,pt.y,1,pt.x,pt.y,10*dpr);
        grad.addColorStop(0,p.c); grad.addColorStop(1,p.c+'00');
        ctx.fillStyle=grad; ctx.beginPath(); ctx.arc(pt.x,pt.y,10*dpr,0,Math.PI*2); ctx.fill();
        ctx.fillStyle='#fff'; ctx.beginPath(); ctx.arc(pt.x,pt.y,2.2*dpr,0,Math.PI*2); ctx.fill();
      });
      requestAnimationFrame(tick);
    }
    resize(); tick(); addEventListener('resize', resize);
  })();

  /* ============ MINI CALENDAR ============ */
  (function(){
    const $g=$('#calGrid'); if(!$g.length) return;
    const dows=['L','M','M','J','V','S','D'];
    let html = dows.map(d=>`<span class="dow">${d}</span>`).join('');
    // June 2026: starts Monday (1=Mon). June 1, 2026 is Monday.
    const start = 1; // monday=1
    const daysInMonth = 30;
    const today = 29;
    const events = [29,30,2]; // 2 belongs to next month, ignore for inside grid
    for(let i=1;i<start;i++) html += `<span class="d muted">·</span>`;
    for(let d=1; d<=daysInMonth; d++){
      const cls = (d===today?'today ':'') + (events.includes(d)?'has':'');
      html += `<span class="d ${cls}">${d}</span>`;
    }
    // trailing
    const total = (start-1) + daysInMonth;
    const trail = (7 - (total % 7)) % 7;
    for(let i=0;i<trail;i++){
      const d=i+1;
      const cls = (d===2?'has ':'')+'muted';
      html += `<span class="d ${cls}">${d}</span>`;
    }
    $g.html(html);
  })();

  /* ============ Hover micro-interactions ============ */
  if(window.gsap){
    gsap.from('.gw-side-link', {x:-10, opacity:0, stagger:.03, duration:.4, ease:'power2.out'});
    gsap.from('.gw-kpi', {y:20, opacity:0, stagger:.06, duration:.6, ease:'power2.out', delay:.1});
  }
});
