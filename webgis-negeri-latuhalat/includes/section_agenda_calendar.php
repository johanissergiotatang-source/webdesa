<?php /* Section tambahan: Kalender Agenda interaktif (v3) */ ?>
<section class="max-w-6xl mx-auto px-4 py-12">
    <div class="text-center mb-6">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-brand-gold/20 text-brand-dark border border-brand-gold/40">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 mr-1.5"></i> Kalender
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-brand-dark">Kalender Agenda Negeri</h2>
    </div>

    <div class="flex flex-wrap gap-2 justify-center mb-4">
        <button data-view="today" class="js-agenda-tab bg-brand-dark text-white text-xs font-bold px-4 py-2 rounded-full">Hari Ini</button>
        <button data-view="week"  class="js-agenda-tab bg-white text-slate-700 border border-slate-200 text-xs font-bold px-4 py-2 rounded-full">Minggu Ini</button>
        <button data-view="month" class="js-agenda-tab bg-white text-slate-700 border border-slate-200 text-xs font-bold px-4 py-2 rounded-full">Bulan Ini</button>
    </div>

    <div id="agenda-list" class="grid gap-3"></div>

    <div class="mt-8 bg-white rounded-2xl border border-slate-100 shadow p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-bold text-slate-700 text-sm" id="calTitle"></h3>
            <div class="flex gap-2">
                <button id="calPrev" class="text-xs font-bold px-3 py-1 border rounded-lg">‹</button>
                <button id="calNext" class="text-xs font-bold px-3 py-1 border rounded-lg">›</button>
            </div>
        </div>
        <div id="calGrid" class="grid grid-cols-7 gap-1 text-center text-[11px]"></div>
    </div>
</section>
<script>
const AGENDA_DATA = <?php echo json_encode(array_map(function($a){
    return ['tanggal'=>$a['tanggal'] ?? '', 'judul'=>$a['judul'] ?? '', 'lokasi'=>$a['lokasi'] ?? ($a['tempat'] ?? '-')];
}, $agenda_items ?? [])); ?>;

function inRange(d, from, to){ return d>=from && d<=to; }
function fmt(d){ return d.toISOString().slice(0,10); }

function renderList(view){
    const now = new Date(); now.setHours(0,0,0,0);
    let from = new Date(now), to = new Date(now);
    if (view==='week') { const day = now.getDay(); from.setDate(now.getDate()-day); to.setDate(from.getDate()+6); }
    if (view==='month'){ from = new Date(now.getFullYear(), now.getMonth(), 1); to = new Date(now.getFullYear(), now.getMonth()+1, 0); }
    const fromS = fmt(from), toS = fmt(to);
    const list = AGENDA_DATA.filter(a => a.tanggal && inRange(a.tanggal.slice(0,10), fromS, toS));
    const box = document.getElementById('agenda-list');
    box.innerHTML = list.length ? list.map(a => `
      <div class="bg-white border border-slate-100 rounded-xl p-4 shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 bg-brand-gold/20 text-brand-dark rounded-xl flex flex-col items-center justify-center font-extrabold">
          <span class="text-[10px] uppercase">${new Date(a.tanggal).toLocaleString('id-ID',{month:'short'})}</span>
          <span class="text-lg leading-none">${new Date(a.tanggal).getDate()}</span>
        </div>
        <div><p class="font-bold text-slate-800 text-sm">${a.judul}</p>
          <p class="text-[11px] text-slate-500 mt-0.5">📍 ${a.lokasi}</p></div>
      </div>`).join('') : `<div class="text-center text-slate-400 text-sm py-8">Tidak ada agenda pada rentang ini.</div>`;
    document.querySelectorAll('.js-agenda-tab').forEach(b => {
        const active = b.dataset.view===view;
        b.className = 'js-agenda-tab ' + (active?'bg-brand-dark text-white':'bg-white text-slate-700 border border-slate-200') + ' text-xs font-bold px-4 py-2 rounded-full';
    });
}
document.querySelectorAll('.js-agenda-tab').forEach(b => b.addEventListener('click', () => renderList(b.dataset.view)));
renderList('today');

// Mini calendar
let calDate = new Date();
function drawCal(){
    const y = calDate.getFullYear(), m = calDate.getMonth();
    document.getElementById('calTitle').textContent =
        calDate.toLocaleString('id-ID',{month:'long',year:'numeric'});
    const first = new Date(y,m,1).getDay();
    const last  = new Date(y,m+1,0).getDate();
    const eventDays = new Set(AGENDA_DATA.map(a => a.tanggal && a.tanggal.slice(0,10)).filter(d => d && d.startsWith(`${y}-${String(m+1).padStart(2,'0')}`)).map(d => parseInt(d.slice(-2),10)));
    const cells = ['M','S','S','R','K','J','S'].map(d=>`<div class="font-bold text-slate-400 py-1">${d}</div>`);
    for (let i=0;i<first;i++) cells.push('<div></div>');
    for (let d=1;d<=last;d++){
        const has = eventDays.has(d);
        cells.push(`<div class="py-2 rounded-lg ${has?'bg-brand-gold/30 font-extrabold text-brand-dark':'text-slate-600 hover:bg-slate-100'}">${d}</div>`);
    }
    document.getElementById('calGrid').innerHTML = cells.join('');
}
document.getElementById('calPrev').onclick = () => { calDate.setMonth(calDate.getMonth()-1); drawCal(); };
document.getElementById('calNext').onclick = () => { calDate.setMonth(calDate.getMonth()+1); drawCal(); };
drawCal();
</script>
