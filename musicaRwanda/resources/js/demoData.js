/**
 * musicaRwanda demo data (SWAPPABLE).
 * Owner: Yves Niyonshuti, Kigali, Rwanda
 *
 * Single swap point:
 * - Keep USE_DEMO_DATA true to render this local demo feed in JS-driven widgets.
 * - Set USE_DEMO_DATA false and provide window.__MR_CONFIG__.mediaApiBase (Express+Mongoose)
 *   so the adapter can fetch real media/likes/comments/playlists without rewriting UI components.
 * - Laravel remains the source of truth for users/artists (userId/artist profile).
 */
export const USE_DEMO_DATA = (window.__MR_CONFIG__?.demoMode ?? true) === true;

export const demoArtists = [
  { id: 1, slug: '1', name: 'Bruce Itahiwacu', stage_name: 'Bruce Melodie', city: 'Kigali', avatar_url: 'https://ui-avatars.com/api/?name=Bruce+Melodie&background=272727&color=f1f1f1&bold=true' },
  { id: 2, slug: '2', name: 'Bwiza Emerance', stage_name: 'Bwiza', city: 'Kigali', avatar_url: 'https://ui-avatars.com/api/?name=Bwiza&background=272727&color=f1f1f1&bold=true' },
  { id: 3, slug: '3', name: 'Mucyo Yvan', stage_name: 'KinyaTrap Boy', city: 'Kigali', avatar_url: 'https://ui-avatars.com/api/?name=KinyaTrap+Boy&background=272727&color=f1f1f1&bold=true' },
  { id: 4, slug: '4', name: 'Aline Uwera', stage_name: 'Aline Gakondo', city: 'Huye', avatar_url: 'https://ui-avatars.com/api/?name=Aline+Gakondo&background=272727&color=f1f1f1&bold=true' },
];

export const demoTracks = [
  { id: 1, slug: 'kigali-by-night', title: 'Kigali By Night', description: 'A vibrant Afrobeat anthem celebrating the nightlife and energy of Kigali, Rwanda.', genre: 'Afrobeat', media_type: 'video', media_url: 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', thumbnail_url: 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=800&h=450&fit=crop&auto=format&q=70', duration: '3:24', views_count: 12540, likes_count: 830, created_at_human: '2 days ago', artist: demoArtists[0] },
  { id: 2, slug: 'imihigo', title: 'Imihigo', description: 'Raw Kinyatrap bars about hustle and commitment on the streets of Kigali.', genre: 'Kinyatrap', media_type: 'audio', media_url: 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', thumbnail_url: 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=800&h=450&fit=crop&auto=format&q=70', duration: '2:58', views_count: 22100, likes_count: 1800, created_at_human: '5 hours ago', artist: demoArtists[2] },
  { id: 3, slug: 'umurage-wacu', title: 'Umurage Wacu', description: 'A tribute to Rwandan heritage and traditional Gakondo rhythms.', genre: 'Gakondo', media_type: 'video', media_url: 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', thumbnail_url: 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=800&h=450&fit=crop&auto=format&q=70', duration: '4:10', views_count: 15300, likes_count: 1200, created_at_human: '1 week ago', artist: demoArtists[3] },
  { id: 4, slug: 'amahoro', title: 'Amahoro', description: 'A peaceful R&B melody about love and unity in Rwanda.', genre: 'R&B', media_type: 'audio', media_url: 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', thumbnail_url: 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&h=450&fit=crop&auto=format&q=70', duration: '3:05', views_count: 6400, likes_count: 420, created_at_human: '3 days ago', artist: demoArtists[1] },
];

export const demoComments = [
  { id: 1, author: 'Yves Listener', avatar_url: 'https://ui-avatars.com/api/?name=Yves+Listener&background=272727&color=f1f1f1', time: '1 day ago', body: 'This is pure Rwandan talent. Much love from Kigali!' },
  { id: 2, author: 'Aline Gakondo', avatar_url: demoArtists[3].avatar_url, time: '2 days ago', body: 'Beautiful sound. Proud of our artists.' },
];

/**
 * Data adapter (the only place UI should fetch from when going dynamic in JS).
 * Replace internals when Express+Mongoose media API is ready.
 */
export async function getMediaFeed({ q = '', genre = '' } = {}) {
  if (USE_DEMO_DATA) {
    const ql = q.toLowerCase();
    return demoTracks.filter(t => {
      const matchQ = !ql || [t.title, t.genre, t.artist.stage_name, t.description].join(' ').toLowerCase().includes(ql);
      const matchG = !genre || genre === 'All' || t.genre === genre || (genre === 'Audio' && t.media_type === 'audio') || (genre === 'Music Videos' && t.media_type === 'video');
      return matchQ && matchG;
    });
  }
  const base = window.__MR_CONFIG__?.mediaApiBase || 'http://127.0.0.1:5050/api';
  const res = await fetch(`${base}/media?q=${encodeURIComponent(q)}&genre=${encodeURIComponent(genre)}`, { credentials: 'include' });
  if (!res.ok) throw new Error('Failed to load media');
  return res.json();
}
