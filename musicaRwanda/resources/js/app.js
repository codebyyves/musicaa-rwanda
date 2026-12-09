import './bootstrap';

import Alpine from 'alpinejs';
import { USE_DEMO_DATA, getMediaFeed } from './demoData';

window.__MR_DEMO__ = { USE_DEMO_DATA, getMediaFeed };

if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
  });
}

window.Alpine = Alpine;

Alpine.start();
