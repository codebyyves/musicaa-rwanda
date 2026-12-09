<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RwandaMusicSeeder extends Seeder
{
    public function run(): void
    {
        $artists = [
            ['name' => 'Bruce Itahiwacu', 'stage_name' => 'Bruce Melodie', 'email' => 'bruce@musicarwanda.test', 'bio' => 'Rwandan Afrobeat and R&B star from Kigali, blending smooth vocals with East African rhythms.', 'city' => 'Kigali'],
            ['name' => 'Bwiza Emerance', 'stage_name' => 'Bwiza', 'email' => 'bwiza@musicarwanda.test', 'bio' => 'Rising Rwandan singer known for soulful Afrobeat and powerful performances.', 'city' => 'Kigali'],
            ['name' => 'Mucyo Yvan', 'stage_name' => 'KinyaTrap Boy', 'email' => 'kinyatrap@musicarwanda.test', 'bio' => 'Kinyatrap pioneer bringing Kigali street stories to the mic with raw energy.', 'city' => 'Kigali'],
            ['name' => 'Aline Uwera', 'stage_name' => 'Aline Gakondo', 'email' => 'aline@musicarwanda.test', 'bio' => 'Traditional Gakondo artist preserving Rwandan cultural sounds for a new generation.', 'city' => 'Huye'],
            ['name' => 'Ishimwe Patrick', 'stage_name' => 'PatriGospel', 'email' => 'patrick@musicarwanda.test', 'bio' => 'Gospel artist spreading hope through uplifting Rwandan worship music.', 'city' => 'Musanze'],
            ['name' => 'Eric Ndayishimiye', 'stage_name' => 'DrillKGL', 'email' => 'drill@musicarwanda.test', 'bio' => 'Kigali drill scene representative with hard-hitting beats and sharp lyrics.', 'city' => 'Kigali'],
        ];

        $artistUsers = [];
        foreach ($artists as $a) {
            $artistUsers[] = User::create([
                'name' => $a['name'],
                'email' => $a['email'],
                'password' => Hash::make('password'),
                'is_artist' => true,
                'stage_name' => $a['stage_name'],
                'bio' => $a['bio'],
                'city' => $a['city'],
            ]);
        }

        $listener = User::create([
            'name' => 'Yves Listener',
            'email' => 'listener@musicarwanda.test',
            'password' => Hash::make('password'),
            'is_artist' => false,
            'city' => 'Kigali',
        ]);

        $sampleTracks = [
            ['title' => 'Kigali By Night', 'genre' => 'Afrobeat', 'type' => 'video', 'desc' => 'A vibrant Afrobeat anthem celebrating the nightlife and energy of Kigali, Rwanda.', 'views' => 12540, 'likes' => 830, 'thumb' => 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Igikwiye (The Best)', 'genre' => 'R&B', 'type' => 'audio', 'desc' => 'Smooth R&B vibes straight from the heart of Rwanda.', 'views' => 8420, 'likes' => 540, 'thumb' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Umurage Wacu', 'genre' => 'Gakondo', 'type' => 'video', 'desc' => 'A tribute to Rwandan heritage and traditional Gakondo rhythms.', 'views' => 15300, 'likes' => 1200, 'thumb' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Imihigo', 'genre' => 'Kinyatrap', 'type' => 'audio', 'desc' => 'Raw Kinyatrap bars about hustle and commitment on the streets of Kigali.', 'views' => 22100, 'likes' => 1800, 'thumb' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Nshuti Yanjye', 'genre' => 'Gospel', 'type' => 'video', 'desc' => 'An uplifting gospel song of friendship and faith from Rwanda.', 'views' => 9800, 'likes' => 910, 'thumb' => 'https://images.unsplash.com/photo-1507838153414-b4b713384a76?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Hills of a Thousand', 'genre' => 'Afrobeat', 'type' => 'video', 'desc' => 'Afrobeat celebration of the Land of a Thousand Hills.', 'views' => 18750, 'likes' => 1430, 'thumb' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Amahoro', 'genre' => 'R&B', 'type' => 'audio', 'desc' => 'A peaceful R&B melody about love and unity in Rwanda.', 'views' => 6400, 'likes' => 420, 'thumb' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Kigali Drill Anthem', 'genre' => 'Drill', 'type' => 'video', 'desc' => 'Hard-hitting drill from the heart of KGL. The streets are speaking.', 'views' => 31200, 'likes' => 2500, 'thumb' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Ishema Ryacu', 'genre' => 'Gakondo', 'type' => 'audio', 'desc' => 'Traditional rhythms honoring Rwandan pride and culture.', 'views' => 5600, 'likes' => 480, 'thumb' => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Blessings from Above', 'genre' => 'Gospel', 'type' => 'audio', 'desc' => 'A soulful gospel prayer for Rwanda and its people.', 'views' => 7300, 'likes' => 670, 'thumb' => 'https://images.unsplash.com/photo-1477233534935-f5e6fe7c1159?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Saa Moya Vibes', 'genre' => 'Amapiano', 'type' => 'video', 'desc' => 'Amapiano meets Kigali — a late-night groove for the dancefloor.', 'views' => 11400, 'likes' => 990, 'thumb' => 'https://images.unsplash.com/photo-1571266028243-e4733b0f0bb1?w=800&h=450&fit=crop&auto=format&q=70'],
            ['title' => 'Umujyi Wanjye', 'genre' => 'Hip-Hop', 'type' => 'audio', 'desc' => 'A hip-hop love letter to my city, Kigali.', 'views' => 9100, 'likes' => 760, 'thumb' => 'https://images.unsplash.com/photo-1601643157091-ce5c665179ab?w=800&h=450&fit=crop&auto=format&q=70'],
        ];

        $sampleMedia = [
            'audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
            'video' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
        ];

        $createdTracks = [];
        foreach ($sampleTracks as $i => $t) {
            $artist = $artistUsers[$i % count($artistUsers)];
            $createdTracks[] = Track::create([
                'user_id' => $artist->id,
                'title' => $t['title'],
                'slug' => Track::makeUniqueSlug($t['title']),
                'description' => $t['desc'],
                'genre' => $t['genre'],
                'media_type' => $t['type'],
                'media_path' => $sampleMedia[$t['type']],
                'thumbnail_path' => $t['thumb'],
                'views_count' => $t['views'],
                'likes_count' => $t['likes'],
            ]);
        }

        // Comments
        $commentTexts = [
            'This is pure Rwandan talent! 🔥 (Much love from Kigali)',
            'I keep replaying this one. musicaRwanda needed this!',
            'Beautiful sound. Proud of our artists.',
            'The vibe is unmatched. Keep representing Rwanda!',
            'Adding this to my playlist right now.',
        ];
        foreach (array_slice($createdTracks, 0, 6) as $idx => $track) {
            Comment::create([
                'track_id' => $track->id,
                'user_id' => ($idx % 2 === 0) ? $listener->id : $artistUsers[($idx + 1) % count($artistUsers)]->id,
                'body' => $commentTexts[$idx % count($commentTexts)],
            ]);
        }

        // Playlists
        $p1 = Playlist::create([
            'user_id' => $listener->id,
            'name' => 'Top Kigali Vibes',
            'slug' => 'top-kigali-vibes',
            'description' => 'The hottest tracks coming out of Kigali right now.',
            'is_public' => true,
        ]);
        $p1->tracks()->syncWithoutDetaching([$createdTracks[0]->id, $createdTracks[5]->id, $createdTracks[7]->id, $createdTracks[10]->id]);

        $p2 = Playlist::create([
            'user_id' => $artistUsers[0]->id,
            'name' => 'Rwanda Gospel & Soul',
            'slug' => 'rwanda-gospel-soul',
            'description' => 'Uplifting gospel and soulful sounds from Rwanda.',
            'is_public' => true,
        ]);
        $p2->tracks()->syncWithoutDetaching([$createdTracks[4]->id, $createdTracks[9]->id, $createdTracks[6]->id]);

        $p3 = Playlist::create([
            'user_id' => $artistUsers[2]->id,
            'name' => 'Kinyatrap Essentials',
            'slug' => 'kinyatrap-essentials',
            'description' => 'The essential Kinyatrap and drill tracks repping Rwanda.',
            'is_public' => true,
        ]);
        $p3->tracks()->syncWithoutDetaching([$createdTracks[3]->id, $createdTracks[7]->id, $createdTracks[11]->id]);
    }
}
