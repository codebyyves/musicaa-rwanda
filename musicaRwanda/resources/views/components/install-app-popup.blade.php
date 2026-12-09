<div x-data="installAppPopup()" x-init="init()" x-show="visible" x-cloak
     class="fixed bottom-4 left-4 right-4 md:left-auto md:right-6 md:w-[420px] z-[70] rounded-2xl border shadow-2xl p-4"
     style="background:#212121;border-color:#303030;color:#f1f1f1;">
    <div class="flex gap-3">
        <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0" style="background:#0f0f0f;border:1px solid #303030;">
            <span class="inline-flex items-center justify-center w-8 h-[22px] rounded-[6px]" style="background:#ff0000;">
                <svg class="w-3.5 h-3.5 text-white ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M6 4l10 6-10 6V4z"/></svg>
            </span>
        </div>
        <div class="min-w-0 flex-1">
            <p class="font-semibold text-[15px]">Install musicaRwanda</p>
            <p class="text-sm mt-1" style="color:#aaaaaa;">Get instant playback, offline cache, and daily Rwandan music alerts.</p>
            <p x-show="ios" class="text-xs mt-2" style="color:#aaaaaa;">On iPhone/iPad: tap <span style="color:#f1f1f1;">Share</span> then <span style="color:#f1f1f1;">Add to Home Screen</span>.</p>
            <div class="mt-3 flex items-center gap-2">
                <button x-show="!ios" @click="install()" class="h-9 px-4 rounded-full text-sm font-medium" style="background:#3ea6ff;color:#0f0f0f;">Install app</button>
                <button @click="dismiss()" class="h-9 px-4 rounded-full text-sm font-medium" style="background:#272727;color:#f1f1f1;">Later</button>
            </div>
        </div>
        <button @click="dismiss()" class="yt-icon-btn -mt-1 -mr-1 shrink-0" aria-label="Close">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </div>
</div>
<script>
function installAppPopup(){
  return {
    visible:false, deferred:null, ios:false,
    init(){
      const standalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone;
      if (standalone) return;
      this.ios = /iphone|ipad|ipod/i.test(navigator.userAgent);
      const dismissedAt = Number(localStorage.getItem('mr_install_dismissed_at')||0);
      const cooldown = 7 * 24 * 60 * 60 * 1000;
      const recentlyDismissed = Date.now() - dismissedAt < cooldown;
      window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        this.deferred = e;
        if (!recentlyDismissed) this.visible = true;
      });
      if (this.ios && !recentlyDismissed) {
        setTimeout(() => { this.visible = true; }, 2500);
      }
      window.addEventListener('appinstalled', () => { this.visible = false; this.deferred = null; localStorage.setItem('mr_installed','1'); });
    },
    async install(){
      if (!this.deferred) return;
      this.deferred.prompt();
      try { await this.deferred.userChoice; } catch(e) {}
      this.deferred = null;
      this.visible = false;
    },
    dismiss(){
      localStorage.setItem('mr_install_dismissed_at', String(Date.now()));
      this.visible = false;
    }
  }
}
</script>
