/* GIJAC WEB — Servicio Detalle: animaciones dinámicas */
$(function(){
  if(window.AOS) AOS.init({duration:800, once:true, offset:60});
  $('#year').text(new Date().getFullYear());

  /* ============ HERO 3D dinámico por tipo de servicio ============ */
  (function(){
    const canvas = document.getElementById('sdHeroCanvas');
    if(!canvas || typeof THREE === 'undefined') return;
    const type = (document.body.dataset.serviceType||'ia').toLowerCase();

    const scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x050816, 0.03);
    const camera = new THREE.PerspectiveCamera(60, canvas.clientWidth/canvas.clientHeight, 0.1, 200);
    camera.position.set(0,0,28);
    const renderer = new THREE.WebGLRenderer({canvas, antialias:true, alpha:true});
    renderer.setPixelRatio(Math.min(devicePixelRatio,2));
    renderer.setClearColor(0x000000,0);

    const group = new THREE.Group(); scene.add(group);
    const palette = [0x3B82F6,0x8B5CF6,0x06B6D4,0x67e8f9];

    // shape per service type
    const NODES=[]; let N=160;
    const geo = new THREE.SphereGeometry(.14,10,10);
    function pos(i){
      if(type.includes('n8n')||type.includes('flow')){
        // grid-like nodes
        const col=Math.floor(i/12)-6, row=(i%12)-6;
        return new THREE.Vector3(col*2.4 + (row%2?1:0), row*1.8, (Math.random()-.5)*2);
      }
      if(type.includes('whats')||type.includes('chat')){
        // double helix
        const a = i*0.4, r=4 + (i%2?2:0);
        return new THREE.Vector3(Math.cos(a)*r, i*0.18 - 14, Math.sin(a)*r);
      }
      // default: brain spheroid (IA)
      const u=Math.random(), v=Math.random();
      const theta=2*Math.PI*u, phi=Math.acos(2*v-1);
      const r=9+Math.random()*1.5;
      return new THREE.Vector3(r*Math.sin(phi)*Math.cos(theta)*1.3, r*Math.sin(phi)*Math.sin(theta)*0.95, r*Math.cos(phi));
    }
    for(let i=0;i<N;i++){
      const m=new THREE.MeshBasicMaterial({color:palette[i%palette.length], transparent:true, opacity:.85});
      const s=new THREE.Mesh(geo,m); s.position.copy(pos(i));
      s.userData={p:Math.random()*Math.PI*2, sp:.3+Math.random()*.7, base:s.position.clone()};
      group.add(s); NODES.push(s);
    }
    // lines
    const linePos=[]; const pairs=[];
    for(let i=0;i<NODES.length;i++) for(let j=i+1;j<NODES.length;j++){
      if(NODES[i].position.distanceTo(NODES[j].position)<3.0){
        linePos.push(NODES[i].position.x,NODES[i].position.y,NODES[i].position.z,NODES[j].position.x,NODES[j].position.y,NODES[j].position.z);
        pairs.push([i,j]);
      }
    }
    const lg=new THREE.BufferGeometry();
    lg.setAttribute('position', new THREE.Float32BufferAttribute(linePos,3));
    const lines=new THREE.LineSegments(lg, new THREE.LineBasicMaterial({color:0x8B5CF6, transparent:true, opacity:.22}));
    group.add(lines);

    // particles
    const pc=400, pp=new Float32Array(pc*3);
    for(let i=0;i<pc;i++){pp[i*3]=(Math.random()-.5)*60;pp[i*3+1]=(Math.random()-.5)*40;pp[i*3+2]=(Math.random()-.5)*40-10;}
    const pg=new THREE.BufferGeometry(); pg.setAttribute('position', new THREE.Float32BufferAttribute(pp,3));
    scene.add(new THREE.Points(pg, new THREE.PointsMaterial({color:0x06B6D4, size:.06, transparent:true, opacity:.55})));

    const mouse={x:0,y:0,tx:0,ty:0};
    window.addEventListener('mousemove',e=>{mouse.tx=(e.clientX/innerWidth-.5)*2; mouse.ty=(e.clientY/innerHeight-.5)*2;});
    function resize(){renderer.setSize(canvas.clientWidth, canvas.clientHeight, false); camera.aspect=canvas.clientWidth/canvas.clientHeight; camera.updateProjectionMatrix();}
    window.addEventListener('resize',resize); resize();
    const clock=new THREE.Clock();
    (function loop(){
      const t=clock.getElapsedTime();
      mouse.x+=(mouse.tx-mouse.x)*.04; mouse.y+=(mouse.ty-mouse.y)*.04;
      group.rotation.y = t*0.08 + mouse.x*0.4;
      group.rotation.x = mouse.y*0.2;
      NODES.forEach(n=>{
        n.userData.p += .04*n.userData.sp;
        const s=1+Math.sin(n.userData.p)*.3; n.scale.setScalar(s);
        n.position.y = n.userData.base.y + Math.sin(t*n.userData.sp+n.userData.p)*.25;
        n.material.opacity=.5+Math.sin(n.userData.p)*.35;
      });
      const arr=lines.geometry.attributes.position.array;
      for(let k=0;k<pairs.length;k++){
        const [a,b]=pairs[k];
        arr[k*6]=NODES[a].position.x;arr[k*6+1]=NODES[a].position.y;arr[k*6+2]=NODES[a].position.z;
        arr[k*6+3]=NODES[b].position.x;arr[k*6+4]=NODES[b].position.y;arr[k*6+5]=NODES[b].position.z;
      }
      lines.geometry.attributes.position.needsUpdate=true;
      renderer.render(scene,camera);
      requestAnimationFrame(loop);
    })();
  })();

  /* ============ Benefit hover spotlight ============ */
  $('.sd-benefit').on('mousemove',function(e){
    const r=this.getBoundingClientRect();
    this.style.setProperty('--mx', ((e.clientX-r.left)/r.width*100)+'%');
    this.style.setProperty('--my', ((e.clientY-r.top)/r.height*100)+'%');
  });

  /* ============ Counters ============ */
  (function(){
    const els = document.querySelectorAll('.sd-benefit-num[data-count]');
    const io = new IntersectionObserver(es=>es.forEach(e=>{
      if(!e.isIntersecting) return;
      const el=e.target; const target=parseFloat(el.dataset.count)||0;
      const dur=1400, start=performance.now();
      function tick(now){
        const p=Math.min(1,(now-start)/dur);
        const v=Math.floor(target*(0.2+0.8*p)*p);
        el.textContent = v.toLocaleString();
        if(p<1) requestAnimationFrame(tick); else el.textContent = target.toLocaleString();
      }
      requestAnimationFrame(tick); io.unobserve(el);
    }),{threshold:.4});
    els.forEach(el=>io.observe(el));
  })();

  /* ============ Swipers ============ */
  if(window.Swiper){
    new Swiper('.sd-swiper',{
      slidesPerView:1.1, spaceBetween:18, loop:true,
      pagination:{el:'.sd-swiper .swiper-pagination', clickable:true},
      navigation:{nextEl:'.sd-swiper .swiper-button-next', prevEl:'.sd-swiper .swiper-button-prev'},
      breakpoints:{640:{slidesPerView:2.2},992:{slidesPerView:3.2},1200:{slidesPerView:3.6}}
    });
    new Swiper('.sd-testi-swiper',{
      slidesPerView:1, spaceBetween:20, loop:true, autoplay:{delay:5000},
      pagination:{el:'.sd-testi-swiper .swiper-pagination', clickable:true},
      breakpoints:{768:{slidesPerView:2},1200:{slidesPerView:3}}
    });
  }

  /* ============ Lightbox ============ */
  if(window.GLightbox) GLightbox({selector:'.glightbox'});

  /* ============ Tech float (anime.js) ============ */
  if(window.anime){
    anime({targets:'.sd-tech', translateY:[{value:-6,duration:1800},{value:6,duration:1800}], delay:anime.stagger(120), easing:'easeInOutSine', loop:true, direction:'alternate'});
  }

  /* ============ Tech background canvas (light particles) ============ */
  (function(){
    const cv=document.getElementById('sdTechCanvas'); if(!cv) return;
    const ctx=cv.getContext('2d'); let W,H,dpr=devicePixelRatio||1, pts=[];
    function init(){
      W=cv.width=cv.offsetWidth*dpr; H=cv.height=cv.offsetHeight*dpr;
      pts=Array.from({length:80},()=>({x:Math.random()*W,y:Math.random()*H,vx:(Math.random()-.5)*.4,vy:(Math.random()-.5)*.4}));
    }
    function draw(){
      ctx.clearRect(0,0,W,H);
      pts.forEach(p=>{p.x+=p.vx;p.y+=p.vy; if(p.x<0||p.x>W)p.vx*=-1; if(p.y<0||p.y>H)p.vy*=-1;});
      for(let i=0;i<pts.length;i++) for(let j=i+1;j<pts.length;j++){
        const dx=pts[i].x-pts[j].x, dy=pts[i].y-pts[j].y, d=Math.hypot(dx,dy);
        if(d<120*dpr){ctx.strokeStyle='rgba(139,92,246,'+(1-d/(120*dpr))*.3+')'; ctx.lineWidth=1; ctx.beginPath(); ctx.moveTo(pts[i].x,pts[i].y); ctx.lineTo(pts[j].x,pts[j].y); ctx.stroke();}
      }
      pts.forEach(p=>{ctx.fillStyle='#67e8f9'; ctx.beginPath(); ctx.arc(p.x,p.y,1.6*dpr,0,Math.PI*2); ctx.fill();});
      requestAnimationFrame(draw);
    }
    init(); draw(); window.addEventListener('resize',init);
  })();

  /* ============ City CTA canvas ============ */
  (function(){
    const cv=document.getElementById('sdCityCanvas'); if(!cv) return;
    const ctx=cv.getContext('2d'); let W,H,dpr=devicePixelRatio||1, buildings=[], parts=[];
    function init(){
      W=cv.width=cv.offsetWidth*dpr; H=cv.height=cv.offsetHeight*dpr;
      buildings=[]; let x=0;
      while(x<W){const w=(20+Math.random()*50)*dpr, h=(80+Math.random()*240)*dpr; buildings.push({x,w,h,c:Math.random()<.5?'#3B82F6':'#8B5CF6'}); x+=w+2*dpr;}
      parts=Array.from({length:120},()=>({x:Math.random()*W,y:Math.random()*H*.7,vy:-.2-Math.random()*.6,r:Math.random()*1.6+.3,c:['#67e8f9','#8B5CF6','#3B82F6'][Math.floor(Math.random()*3)]}));
    }
    function draw(t){
      ctx.clearRect(0,0,W,H);
      parts.forEach(p=>{p.y+=p.vy; if(p.y<0){p.y=H*.7;p.x=Math.random()*W;} ctx.globalAlpha=.7; ctx.fillStyle=p.c; ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2); ctx.fill();}); ctx.globalAlpha=1;
      buildings.forEach(b=>{
        const y=H-b.h; const g=ctx.createLinearGradient(0,y,0,H); g.addColorStop(0,b.c); g.addColorStop(1,'#050816');
        ctx.fillStyle=g; ctx.fillRect(b.x,y,b.w,b.h);
        ctx.fillStyle='#67e8f9';
        for(let wy=y+8*dpr; wy<H-6*dpr; wy+=10*dpr){
          for(let wx=b.x+4*dpr; wx<b.x+b.w-4*dpr; wx+=8*dpr){
            ctx.globalAlpha=(Math.sin(t*0.002+wx*0.1+wy*0.07)>0.5)?.8:.15;
            ctx.fillRect(wx,wy,3*dpr,3*dpr);
          }
        } ctx.globalAlpha=1;
      });
      const cx=W/2, cy=H*.25;
      ctx.strokeStyle='rgba(103,232,249,.25)'; ctx.lineWidth=1*dpr;
      for(let i=0;i<24;i++){const bx=(i/24)*W; const by=H*.7+Math.sin(t*0.001+i)*20; ctx.beginPath(); ctx.moveTo(bx,by); ctx.lineTo(cx,cy); ctx.stroke();}
      const g=ctx.createRadialGradient(cx,cy,2,cx,cy,90*dpr); g.addColorStop(0,'rgba(139,92,246,.85)'); g.addColorStop(1,'rgba(139,92,246,0)');
      ctx.fillStyle=g; ctx.beginPath(); ctx.arc(cx,cy,90*dpr,0,Math.PI*2); ctx.fill();
      requestAnimationFrame(draw);
    }
    init(); requestAnimationFrame(draw); window.addEventListener('resize',init);
  })();

  /* ============ GSAP scroll reveals para hero media ============ */
  if(window.gsap && window.ScrollTrigger){
    gsap.registerPlugin(ScrollTrigger);
    gsap.to('.sd-hero-media', {y:-40, scrollTrigger:{trigger:'.sd-hero', start:'top top', end:'bottom top', scrub:true}});
  }
});
