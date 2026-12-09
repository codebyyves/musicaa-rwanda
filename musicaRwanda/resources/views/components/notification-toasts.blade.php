<div x-data="mrToasts()" x-init="init()" class="fixed top-16 right-4 z-[80] w-[340px] max-w-[calc(100vw-2rem)] space-y-3 pointer-events-none">
    <template x-for="t in toasts" :key="t.id">
        <div x-show="t.show" x-transition class="pointer-events-auto rounded-xl border shadow-2xl p-3" style="background:#212121;border-color:#303030;color:#f1f1f1;">
            <div class="flex gap-3">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0" style="background:#272727;">
                    <svg class="w-5 h-5" style="color:#ff0000;" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v2.586l-.707.707A1 1 0 004 13h12a1 1 0 00.707-1.707L16 10.586V8a6 6 0 00-6-6zm0 16a3 3 0 01-3-3h6a3 3 0 01-3 3z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium" style="color:#3ea6ff;" x-text="label(t.type)"></p>
                    <p class="text-sm font-medium mt-0.5 line-clamp-2" x-text="t.title"></p>
                    <p class="text-xs mt-1 line-clamp-2" style="color:#aaaaaa;" x-text="t.body"></p>
                    <div class="mt-2 flex gap-2">
                        <a :href="t.url || '/'" class="text-xs font-medium" style="color:#3ea6ff;">Play Now</a>
                        <button @click="dismiss(t.id)" class="text-xs" style="color:#aaaaaa;">Dismiss</button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
<script>
function mrToasts(){
  return {
    toasts:[],
    init(){
      window.addEventListener('mr:notify', (e) => this.push(e.detail || {}));
      // Demo: show one daily digest toast once per day (uses local cache, no spam)
      const key = 'mr_digest_toast_' + new Date().toISOString().slice(0,10);
      if (!localStorage.getItem(key)) {
        setTimeout(() => {
          this.push({ id: key, type:'daily_digest', title:'Daily Rwanda Music Digest', body:'Fresh drops and top chart movers are ready for you today.', url:'/' });
          localStorage.setItem(key,'1');
        }, 3500);
      }
    },
    push(t){
      const id = t.id || ('t'+Date.now()+Math.random());
      const item = { show:true, url:'/', body:'', type:'new_release', ...t, id };
      this.toasts.unshift(item);
      setTimeout(() => this.dismiss(id), 7000);
    },
    dismiss(id){ const t=this.toasts.find(x=>x.id===id); if(t) t.show=false; setTimeout(()=>{ this.toasts=this.toasts.filter(x=>x.id!==id); },250); },
    label(type){ return ({new_release:'New Release', top_playing:'Top Playing', daily_digest:'Daily Digest', system:'Update'})[type] || 'Update'; }
  }
}
</script>
