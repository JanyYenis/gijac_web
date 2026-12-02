/* GIJAC ADMIN · Servicios — interactividad */
(function(){
  'use strict';

  // ====== Mock data ======
  const services = [
    {id:1, name:'Automatización con IA', slug:'automatizacion-ia', cat:'IA & Chatbots', state:'pub', seo:92, upd:'hace 2h', author:'Gilbert J.', pub:'2026-06-12', order:1, featured:true, icon:'bi-robot', imgs:14, vids:3, faqs:6, test:4, cases:5},
    {id:2, name:'Chatbots WhatsApp Business', slug:'chatbots-whatsapp', cat:'WhatsApp', state:'pub', seo:88, upd:'hace 5h', author:'María R.', pub:'2026-06-10', order:2, featured:true, icon:'bi-whatsapp', imgs:10, vids:2, faqs:8, test:5, cases:4},
    {id:3, name:'Flujos n8n empresariales', slug:'flujos-n8n', cat:'n8n', state:'pub', seo:75, upd:'ayer', author:'Jorge P.', pub:'2026-06-08', order:3, featured:false, icon:'bi-diagram-3', imgs:8, vids:4, faqs:5, test:3, cases:6},
    {id:4, name:'Sistemas web a medida', slug:'sistemas-web', cat:'Sistemas Web', state:'pub', seo:84, upd:'hace 1d', author:'Lina M.', pub:'2026-05-30', order:4, featured:true, icon:'bi-window-stack', imgs:18, vids:5, faqs:7, test:6, cases:8},
    {id:5, name:'Apps móviles iOS/Android', slug:'apps-moviles', cat:'Apps móviles', state:'pub', seo:81, upd:'hace 2d', author:'Diego C.', pub:'2026-05-20', order:5, featured:false, icon:'bi-phone', imgs:12, vids:3, faqs:4, test:2, cases:5},
    {id:6, name:'OCR & Firma digital', slug:'ocr-firma-digital', cat:'OCR & Firma', state:'draft', seo:48, upd:'hace 3d', author:'Lina M.', pub:'—', order:6, featured:false, icon:'bi-file-earmark-lock2', imgs:5, vids:1, faqs:2, test:0, cases:2},
    {id:7, name:'Agentes IA verticales', slug:'agentes-ia', cat:'IA & Chatbots', state:'scheduled', seo:70, upd:'hace 4d', author:'Gilbert J.', pub:'2026-07-05', order:7, featured:true, icon:'bi-cpu', imgs:7, vids:2, faqs:5, test:1, cases:3},
    {id:8, name:'API de integraciones', slug:'api-integraciones', cat:'Sistemas Web', state:'draft', seo:55, upd:'hace 6d', author:'Jorge P.', pub:'—', order:8, featured:false, icon:'bi-plug', imgs:4, vids:0, faqs:3, test:0, cases:1},
    {id:9, name:'Migración a la nube', slug:'cloud-migracion', cat:'Sistemas Web', state:'hidden', seo:62, upd:'hace 9d', author:'Diego C.', pub:'2026-05-01', order:9, featured:false, icon:'bi-cloud', imgs:6, vids:1, faqs:3, test:1, cases:2},
    {id:10, name:'Dashboards analíticos', slug:'dashboards', cat:'Sistemas Web', state:'pub', seo:90, upd:'hace 12d', author:'María R.', pub:'2026-04-22', order:10, featured:false, icon:'bi-bar-chart', imgs:11, vids:2, faqs:4, test:3, cases:4},
  ];

  // ====== Render table ======
  const tbody = document.getElementById('servicesTbody');
  function stateLabel(s){return {pub:'Publicado',draft:'Borrador',hidden:'Oculto',scheduled:'Programado'}[s]||s}
  function seoClass(n){return n>=80?'':n>=60?'gw-seo--mid':'gw-seo--low'}
  function render(list){
    tbody.innerHTML = list.map(s=>`
      <tr data-id="${s.id}">
        <td class="gw-dt__check"><input type="checkbox" class="gw-row-check"></td>
        <td>
          <div class="gw-cell-service">
            <div class="gw-cell-service__thumb"><i class="bi ${s.icon}"></i></div>
            <div><strong>${s.name}</strong><span>${s.imgs} imgs · ${s.vids} videos · ${s.faqs} FAQs</span></div>
          </div>
        </td>
        <td><span class="gw-slug">/${s.slug}</span></td>
        <td><span class="gw-cat">${s.cat}</span></td>
        <td><span class="gw-state gw-state--${s.state}">${stateLabel(s.state)}</span></td>
        <td>
          <div class="gw-seo ${seoClass(s.seo)}">
            <div class="gw-seo__bar"><i style="width:${s.seo}%"></i></div>
            <strong>${s.seo}</strong>
          </div>
        </td>
        <td>${s.upd}</td>
        <td><div class="gw-mini-author"><div class="gw-avatar"><span>${s.author.split(' ').map(p=>p[0]).join('').slice(0,2)}</span></div>${s.author}</div></td>
        <td>${s.pub}</td>
        <td>
          <span class="gw-feature-star ${s.featured?'on':''}" data-feature="${s.id}"><i class="bi ${s.featured?'bi-star-fill':'bi-star'}"></i></span>
        </td>
        <td class="gw-dt__actions">
          <div class="gw-actions">
            <button class="gw-iconbtn" data-row-menu="${s.id}" title="Acciones"><i class="bi bi-three-dots"></i></button>
          </div>
        </td>
      </tr>`).join('');
  }
  render(services);

  // ====== Counters ======
  document.querySelectorAll('[data-count]').forEach(el=>{
    const target=+el.dataset.count, dur=1200, start=performance.now();
    function tick(t){const p=Math.min((t-start)/dur,1);el.textContent=Math.floor(target*(1-Math.pow(1-p,3))).toLocaleString('es');if(p<1)requestAnimationFrame(tick)}
    requestAnimationFrame(tick);
  });

  // ====== Bulk select ======
  const checkAll=document.getElementById('checkAll'),bulk=document.getElementById('bulkBar'),bcount=document.getElementById('bulkCount');
  function syncBulk(){
    const n=document.querySelectorAll('.gw-row-check:checked').length;
    bcount.textContent=n; bulk.hidden = n===0;
  }
  checkAll.addEventListener('change',e=>{
    document.querySelectorAll('.gw-row-check').forEach(c=>c.checked=e.target.checked);syncBulk();
  });
  tbody.addEventListener('change',e=>{if(e.target.classList.contains('gw-row-check'))syncBulk()});

  // ====== Feature toggle ======
  tbody.addEventListener('click', e=>{
    const star=e.target.closest('[data-feature]');
    if(star){
      star.classList.toggle('on');
      const i=star.querySelector('i');
      i.classList.toggle('bi-star-fill'); i.classList.toggle('bi-star');
      toast('Destacado actualizado');
      e.stopPropagation();
    }
  });

  // ====== Context menu ======
  const ctx=document.getElementById('rowMenu');
  let ctxId=null;
  tbody.addEventListener('click', e=>{
    const btn=e.target.closest('[data-row-menu]');
    if(btn){
      e.stopPropagation();
      ctxId=btn.dataset.rowMenu;
      const r=btn.getBoundingClientRect();
      ctx.style.left=Math.min(r.left-180,window.innerWidth-240)+'px';
      ctx.style.top=(r.bottom+6)+'px';
      ctx.hidden=false;
    }
  });
  document.addEventListener('click',()=>ctx.hidden=true);
  ctx.addEventListener('click',e=>{
    const li=e.target.closest('li[data-act]');if(!li)return;
    const map={edit:'Abriendo editor…',dup:'Servicio duplicado',preview:'Abriendo vista previa',public:'Abriendo página pública',status:'Estado cambiado',feature:'Destacado',copyurl:'URL copiada',copyslug:'Slug copiado',seo:'SEO regenerado',schema:'Schema regenerado',delete:'Servicio eliminado'};
    toast(map[li.dataset.act]||'Listo');
    if(li.dataset.act==='edit') openEditor(ctxId);
    ctx.hidden=true;
  });

  // ====== Side panel ======
  const panel=document.getElementById('detailPanel');
  tbody.addEventListener('click', e=>{
    if(e.target.closest('button,input,a,.gw-feature-star')) return;
    const tr=e.target.closest('tr[data-id]');if(!tr)return;
    const s=services.find(x=>x.id==tr.dataset.id);if(!s)return;
    document.getElementById('dpTitle').textContent=s.name;
    document.getElementById('dpStatus').textContent=stateLabel(s.state);
    document.getElementById('dpCreated').textContent='12 May 2026';
    document.getElementById('dpUpdated').textContent=s.upd;
    document.getElementById('dpAuthor').textContent=s.author;
    document.getElementById('dpImgs').textContent=s.imgs;
    document.getElementById('dpVids').textContent=s.vids;
    document.getElementById('dpFaqs').textContent=s.faqs;
    document.getElementById('dpTest').textContent=s.test;
    document.getElementById('dpCases').textContent=s.cases;
    document.getElementById('dpSeo').textContent=s.seo;
    document.getElementById('dpSeoBar').style.width=s.seo+'%';
    panel.classList.add('open');panel.setAttribute('aria-hidden','false');
  });
  document.querySelectorAll('[data-close-panel]').forEach(b=>b.addEventListener('click',()=>{
    panel.classList.remove('open');panel.setAttribute('aria-hidden','true');
  }));
  document.getElementById('dpEdit').addEventListener('click',()=>{panel.classList.remove('open');openEditor()});

  // ====== Editor drawer ======
  const editor=document.getElementById('editorDrawer');
  function openEditor(id){
    if(id){const s=services.find(x=>x.id==id);if(s)document.getElementById('edTitle').textContent=s.name}
    else document.getElementById('edTitle').textContent='Nuevo servicio';
    editor.classList.add('open');editor.setAttribute('aria-hidden','false');
    document.body.style.overflow='hidden';
  }
  document.getElementById('newServiceBtn').addEventListener('click',()=>openEditor());
  document.querySelectorAll('[data-close-editor]').forEach(b=>b.addEventListener('click',()=>{
    editor.classList.remove('open');editor.setAttribute('aria-hidden','true');document.body.style.overflow='';
  }));

  // Tabs
  const tabs=document.querySelectorAll('#editorTabs button');
  tabs.forEach(t=>t.addEventListener('click',()=>{
    tabs.forEach(b=>b.classList.remove('active'));t.classList.add('active');
    document.querySelectorAll('[data-tab-panel]').forEach(p=>p.classList.remove('active'));
    document.querySelector(`[data-tab-panel="${t.dataset.tab}"]`).classList.add('active');
  }));

  // Visual type / icon / color groups
  document.querySelectorAll('.gw-visual-grid button, .gw-iconpicker button, .gw-color, .gw-pill-btn').forEach(b=>{
    b.addEventListener('click',()=>{
      [...b.parentElement.children].forEach(c=>c.classList.remove('active'));
      b.classList.add('active');
    });
  });

  // Filter chips
  document.querySelectorAll('.gw-chip-group .gw-chip').forEach(c=>{
    c.addEventListener('click',()=>{
      c.parentElement.querySelectorAll('.gw-chip').forEach(x=>x.classList.remove('active'));
      c.classList.add('active');
      const v=c.dataset.value;
      render(v==='all'?services:services.filter(s=>s.state===v));
    });
  });

  // Search
  document.getElementById('globalSearch').addEventListener('input',e=>{
    const q=e.target.value.toLowerCase().trim();
    render(services.filter(s=>!q||s.name.toLowerCase().includes(q)||s.slug.includes(q)||s.cat.toLowerCase().includes(q)));
  });

  // Build gallery placeholders
  const gal=document.getElementById('galleryList');
  if(gal){for(let i=0;i<9;i++){const d=document.createElement('div');d.className='gw-gallery__item'+(i===0?' cover':'');gal.appendChild(d)}}

  // SEO live preview
  const mt=document.getElementById('metaTitle'),md=document.getElementById('metaDesc');
  const mtc=document.getElementById('metaTitleCount'),mdc=document.getElementById('metaDescCount');
  const gpT=document.getElementById('gpTitle'),gpD=document.getElementById('gpDesc'),ogT=document.getElementById('ogTitle'),ogD=document.getElementById('ogDesc');
  function syncSeo(){
    const tv=mt.value||'Automatización con IA | GIJAC WEB';
    const dv=md.value||'Reduce costos operativos y multiplica resultados con flujos inteligentes…';
    gpT.textContent=tv;ogT.textContent=tv.replace(' | GIJAC WEB','');
    gpD.textContent=dv;ogD.textContent=dv;
    mtc.textContent=`${mt.value.length}/60`;
    mdc.textContent=`${md.value.length}/160`;
    mtc.style.color=mt.value.length>60?'#f87171':'var(--muted)';
    mdc.style.color=md.value.length>160?'#f87171':'var(--muted)';
  }
  mt&&mt.addEventListener('input',syncSeo);md&&md.addEventListener('input',syncSeo);

  // Unsaved-changes flag
  const changes=document.getElementById('changesFlag'),saving=document.getElementById('savingFlag');
  document.querySelectorAll('.gw-tab-content input, .gw-tab-content textarea, .gw-tab-content select, .gw-editor-mini__area').forEach(el=>{
    el.addEventListener('input',()=>{
      changes.hidden=false;saving.style.opacity='.5';
      clearTimeout(window.__gwAS);
      window.__gwAS=setTimeout(()=>{changes.hidden=true;saving.style.opacity='1';toast('Cambios guardados')},1200);
    });
  });

  // Toast
  const t=document.getElementById('toast');
  function toast(msg){t.querySelector('span').textContent=msg;t.classList.add('show');clearTimeout(window.__gwT);window.__gwT=setTimeout(()=>t.classList.remove('show'),1800)}

  // Keyboard ⌘K
  document.addEventListener('keydown',e=>{
    if((e.metaKey||e.ctrlKey)&&e.key.toLowerCase()==='k'){e.preventDefault();document.getElementById('globalSearch').focus()}
    if(e.key==='Escape'){
      if(editor.classList.contains('open')){editor.classList.remove('open');document.body.style.overflow=''}
      else if(panel.classList.contains('open'))panel.classList.remove('open');
      ctx.hidden=true;
    }
  });

  // Export/Import demo
  document.getElementById('exportBtn').addEventListener('click',()=>{
    const blob=new Blob([JSON.stringify(services,null,2)],{type:'application/json'});
    const url=URL.createObjectURL(blob);const a=document.createElement('a');a.href=url;a.download='servicios-gijac.json';a.click();
    toast('Exportado a JSON');
  });
  document.getElementById('importBtn').addEventListener('click',()=>toast('Selector de importación abierto'));

  // AOS
  window.AOS && AOS.init({duration:600,once:true,offset:30});
})();
