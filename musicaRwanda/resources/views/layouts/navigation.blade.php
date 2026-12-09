<header class="fixed top-0 left-0 right-0 h-14 z-50 flex items-center justify-between px-4 gap-4" style="background:var(--yt-bg-base);">
    {{-- Left --}}
    <div class="flex items-center gap-2 shrink-0">
        <button class="yt-icon-btn" @click="$dispatch('toggle-sidebar')" aria-label="Menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <a href="{{ route('home') }}" class="flex items-center gap-1.5 pl-1" title="musicaRwanda">
            <span class="inline-flex items-center justify-center w-8 h-[22px] rounded-[6px]" style="background:var(--yt-accent-red);">
                <svg class="w-3.5 h-3.5 text-white ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M6 4l10 6-10 6V4z"/></svg>
            </span>
            <span class="text-[19px] font-bold tracking-[-0.5px] leading-none" style="color:var(--yt-text-primary); font-family: Roboto, Arial, sans-serif;">
                musica<span style="font-weight:500;">Rwanda</span>
            </span>
        </a>
    </div>

    {{-- Center search --}}
    <div class="hidden sm:flex flex-1 max-w-[720px] items-center justify-center">
        <form action="{{ route('home') }}" method="GET" class="flex w-full" x-data="mrSearch()" @click.outside="open=false">
            <div class="flex w-full relative">
                <input type="text" name="q" x-model="q" @focus="onFocus()" @input.debounce.180ms="fetchSuggestions()" @keydown.escape="open=false"
                       value="{{ request('q') }}" placeholder="Search Rwandan songs, artists, genres..." autocomplete="off"
                       class="w-full h-10 px-4 text-base rounded-l-full outline-none"
                       style="background:var(--yt-bg-input); border:1px solid var(--yt-border-subtle); color:var(--yt-text-primary); border-right:0;" />
                <button type="submit" class="h-10 px-5 rounded-r-full border flex items-center justify-center"
                        style="background:#222222;border-color:var(--yt-border-subtle);color:var(--yt-text-primary);" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
                </button>
                <div x-show="open && suggestions.length" x-cloak class="absolute top-11 left-0 right-12 rounded-xl border shadow-2xl overflow-hidden" style="background:#212121;border-color:#303030;z-index:60;">
                    <template x-for="(s,idx) in suggestions" :key="idx">
                        <button type="button" @mousedown.prevent="pick(s)" class="w-full text-left px-4 py-2.5 text-sm flex items-center gap-3 hover:bg-[#3f3f3f]" style="color:#f1f1f1;">
                            <svg class="w-4 h-4 shrink-0" style="color:#aaaaaa;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.8" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
                            <span x-text="s"></span>
                        </button>
                    </template>
                </div>
            </div>
        </form>
    </div>

    {{-- Right --}}
    <div class="flex items-center gap-1 sm:gap-2 shrink-0">
        <button class="yt-icon-btn sm:hidden" @click="mobileSearch = !mobileSearch" aria-label="Search">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
        </button>

        <div x-data="mrNotifications()" x-init="init()" class="relative">
            <button @click="toggle()" class="yt-icon-btn relative" aria-label="Notifications" title="Notifications">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0h6z"/></svg>
                <span x-show="unread>0" x-text="unread>9?'9+':unread" class="absolute top-0.5 right-0.5 min-w-[18px] h-[18px] px-1 rounded-full text-[10px] leading-[18px] text-center text-white" style="background:#ff0000;"></span>
            </button>

            <div x-show="open" x-cloak @click.outside="open=false" class="absolute right-0 mt-2 w-[360px] max-w-[calc(100vw-2rem)] rounded-xl border shadow-2xl overflow-hidden" style="background:#212121;border-color:#303030;z-index:80;">
                <div class="flex items-center justify-between px-4 py-3 border-b" style="border-color:#303030;">
                    <p class="font-medium" style="color:#f1f1f1;">Notifications</p>
                    <button @click="markAllRead()" class="text-xs" style="color:#3ea6ff;">Mark all as read</button>
                </div>
                <div class="px-3 py-2 flex gap-2 overflow-x-auto border-b" style="border-color:#303030;">
                    <template x-for="tab in tabs" :key="tab.key">
                        <button @click="activeTab=tab.key" class="yt-chip" :class="activeTab===tab.key ? 'yt-chip-active' : ''" x-text="tab.label"></button>
                    </template>
                </div>
                <div class="px-4 py-3 border-b space-y-2" style="border-color:#303030;">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-xs" style="color:#aaaaaa;">Push alerts (new releases, top songs, daily digest)</p>
                        <button @click="enablePush()" class="text-xs font-medium" style="color:#3ea6ff;" x-text="pushLabel"></button>
                    </div>
                    <div class="flex flex-wrap gap-x-3 gap-y-1 text-[11px]" style="color:#aaaaaa;">
                        <label class="inline-flex items-center gap-1"><input type="checkbox" x-model="prefs.new_releases" @change="savePrefs()"> New releases</label>
                        <label class="inline-flex items-center gap-1"><input type="checkbox" x-model="prefs.top_playing" @change="savePrefs()"> Top playing</label>
                        <label class="inline-flex items-center gap-1"><input type="checkbox" x-model="prefs.daily_digest" @change="savePrefs()"> Daily digest</label>
                    </div>
                </div>
                <div class="max-h-[420px] overflow-y-auto">
                    <template x-if="filtered().length===0">
                        <p class="px-4 py-8 text-sm text-center" style="color:#aaaaaa;">No notifications yet.</p>
                    </template>
                    <template x-for="item in filtered()" :key="item.id">
                        <a :href="item.url || '/'" @click="markRead(item)" class="flex gap-3 px-4 py-3 hover:bg-[#3f3f3f] border-b" style="border-color:#2a2a2a;">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0" style="background:#272727;color:#f1f1f1;">
                                <span x-text="icon(item.type)"></span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm leading-5" style="color:#f1f1f1;" x-text="item.title"></p>
                                <p class="text-xs mt-1 line-clamp-2" style="color:#aaaaaa;" x-text="item.body"></p>
                                <p class="text-[11px] mt-1" style="color:#717171;" x-text="item.time"></p>
                            </div>
                            <span x-show="!item.read" class="w-2 h-2 rounded-full mt-2 shrink-0" style="background:#3ea6ff;"></span>
                        </a>
                    </template>
                </div>
            </div>
        </div>

        @auth
            <a href="{{ route('studio.index') }}" class="yt-icon-btn hidden sm:inline-flex" title="Create / Studio">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14v-4zM3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/><path stroke-linecap="round" stroke-width="1.8" d="M9 9v4m-2-2h4"/></svg>
            </a>
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="ml-1 flex items-center rounded-full focus:outline-none focus:ring-2 focus:ring-[#3ea6ff]">
                        <img src="{{ Auth::user()->avatar_url }}" class="h-8 w-8 rounded-full object-cover" alt="{{ Auth::user()->display_name }}">
                    </button>
                </x-slot>
                <x-slot name="content">
                    <div class="px-4 py-3 border-b" style="border-color:var(--yt-border-subtle);">
                        <p class="text-sm font-medium" style="color:var(--yt-text-primary);">{{ Auth::user()->display_name }}</p>
                        <p class="text-xs mt-0.5" style="color:var(--yt-text-secondary);">{{ Auth::user()->email }}</p>
                    </div>
                    <x-dropdown-link :href="route('studio.index')">Artist Studio</x-dropdown-link>
                    @if(Auth::user()->is_artist)
                        <x-dropdown-link :href="route('artists.show', Auth::user())">Your channel</x-dropdown-link>
                    @endif
                    <x-dropdown-link :href="route('profile.edit')">Settings</x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Sign out</x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        @else
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 h-9 px-3 rounded-full border text-sm font-medium" style="border-color:var(--yt-border-subtle);color:var(--yt-accent-blue);">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5.121 17.804A9 9 0 1118.88 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="hidden sm:inline">Sign in</span>
            </a>
        @endauth
    </div>
</header>

<script>
function mrNotifications(){
  const demo = () => (window.__MR_DEMO_FEED__ || {newReleases:[], topPlayingSongs:[], dailyDigest:[]});
  return {
    open:false, activeTab:'all', unread:0, pushLabel:'Enable push alerts',
    tabs:[{key:'all',label:'All'},{key:'new_release',label:'New Releases'},{key:'top_playing',label:'Top Playing'},{key:'daily_digest',label:'Daily Digest'}],
    prefs:{new_releases:true, top_playing:true, daily_digest:true, push_enabled:false},
    items:[],
    async init(){
      await this.load();
      setInterval(()=>this.load(true), 90000);
    },
    async load(silent=false){
      try {
        const res = await fetch('/notifications/feed', {headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, credentials:'same-origin'});
        if(!res.ok) throw new Error('feed');
        const data = await res.json();
        this.prefs = data.preferences || this.prefs;
        const merged = [...(data.dailyDigest||[]), ...(data.newReleases||[]), ...(data.topPlayingSongs||[]), ...(data.personal||[])];
        const seen = new Set();
        this.items = merged.filter(i=>{ const k=i.type+':'+i.title; if(seen.has(k)) return false; seen.add(k); return true; });
        this.unread = data.unread || this.items.filter(i=>!i.read).length;
        if(!silent && this.items[0]) window.dispatchEvent(new CustomEvent('mr:notify', {detail:this.items[0]}));
      } catch(e) {
        const d = demo();
        this.items = [...(d.dailyDigest||[]), ...(d.newReleases||[]), ...(d.topPlayingSongs||[])];
        this.unread = this.items.length ? 1 : 0;
      }
      const p = JSON.parse(localStorage.getItem('mr_notif_prefs')||'null'); if(p) this.prefs = {...this.prefs, ...p};
    },
    toggle(){ this.open=!this.open; if(this.open) this.load(); },
    filtered(){
      return this.items.filter(i => {
        if (this.activeTab !== 'all' && i.type !== this.activeTab) return false;
        if (i.type === 'new_release' && !this.prefs.new_releases) return false;
        if (i.type === 'top_playing' && !this.prefs.top_playing) return false;
        if (i.type === 'daily_digest' && !this.prefs.daily_digest) return false;
        return true;
      });
    },
    icon(type){ return ({new_release:'▶', top_playing:'★', daily_digest:'✦', system:'•'})[type] || '•'; },
    async markAllRead(){
      this.items.forEach(i=>i.read=true); this.unread=0;
      try { await fetch('/notifications/read-all',{method:'POST',headers:this.headers(),credentials:'same-origin'}); } catch(e) {}
    },
    async markRead(item){
      item.read=true; this.unread=this.items.filter(i=>!i.read).length;
      if (typeof item.id === 'number') { try { await fetch('/notifications/'+item.id+'/read',{method:'POST',headers:this.headers(),credentials:'same-origin'}); } catch(e) {} }
    },
    async savePrefs(){
      localStorage.setItem('mr_notif_prefs', JSON.stringify(this.prefs));
      try { await fetch('/notifications/preferences',{method:'POST',headers:this.headers(),credentials:'same-origin',body:JSON.stringify(this.prefs)}); } catch(e) {}
    },
    async enablePush(){
      if (!('Notification' in window) || !('serviceWorker' in navigator)) { this.pushLabel='Not supported'; return; }
      const perm = await Notification.requestPermission();
      if (perm !== 'granted') { this.pushLabel='Permission denied'; return; }
      this.pushLabel='Enabled';
      this.prefs.push_enabled = true; this.savePrefs();
      try {
        const reg = await navigator.serviceWorker.ready;
        const sub = await reg.pushManager.getSubscription();
        if (sub) { await fetch('/notifications/push-subscribe',{method:'POST',headers:this.headers(),credentials:'same-origin',body:JSON.stringify(sub)}); }
      } catch(e) {}
    },
    headers(){ const t=document.querySelector('meta[name="csrf-token"]')?.content; return {'Content-Type':'application/json','Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':t||''}; }
  }
}

function mrSearch(){
  return {
    q: @json(request('q','')),
    open:false,
    suggestions:[],
    controller:null,
    recent(){ try { return JSON.parse(localStorage.getItem('mr_recent_searches')||'[]'); } catch(e){ return []; } },
    saveRecent(v){
      v=(v||'').trim(); if(!v) return;
      let items=this.recent().filter(x=>x.toLowerCase()!==v.toLowerCase());
      items.unshift(v); items=items.slice(0,6);
      localStorage.setItem('mr_recent_searches', JSON.stringify(items));
    },
    onFocus(){
      if(!this.q) { this.suggestions = this.recent(); this.open = this.suggestions.length>0; }
      else this.fetchSuggestions();
    },
    async fetchSuggestions(){
      const q=(this.q||'').trim();
      if(!q){ this.suggestions=this.recent(); this.open=this.suggestions.length>0; return; }
      const key='mr_suggest_'+q.toLowerCase();
      try { const cached = JSON.parse(sessionStorage.getItem(key)||'null'); if(cached && (Date.now()-cached.t < 600000)) { this.suggestions=cached.v; this.open=true; return; } } catch(e){}
      if(this.controller) this.controller.abort();
      this.controller = new AbortController();
      try {
        const res = await fetch('/search/suggestions?q='+encodeURIComponent(q), {signal:this.controller.signal, headers:{'Accept':'application/json'}});
        if(!res.ok) return;
        const data = await res.json();
        this.suggestions = data.suggestions || [];
        sessionStorage.setItem(key, JSON.stringify({t:Date.now(), v:this.suggestions}));
        this.open = this.suggestions.length>0;
      } catch(e) { /* aborted */ }
    },
    pick(s){ this.q=s; this.saveRecent(s); this.open=false; this.$el.closest('form').submit(); }
  }
}
</script>

{{-- Mobile search bar --}}
<div x-show="mobileSearch" x-cloak class="fixed top-14 left-0 right-0 z-40 p-2 border-b sm:hidden" style="background:var(--yt-bg-base);border-color:var(--yt-border-subtle);">
    <form action="{{ route('home') }}" method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Rwandan songs, artists..."
               class="flex-1 h-10 px-4 text-sm rounded-full outline-none" style="background:var(--yt-bg-input);border:1px solid var(--yt-border-subtle);color:var(--yt-text-primary);" />
        <button class="yt-pill">Search</button>
    </form>
</div>
