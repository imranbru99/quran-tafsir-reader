<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\TafsirNote::query()->updateOrCreate(
            ['ayah_ref' => 'Ayah 1'],
            [
                'ayah_ref' => 'Ayah 1',
                'mufassir' => 'Mufassir 1',
                'read_on' => '2026-12-02',
                'teach_point' => 'Point to teach 1',
                'volume' => 'Volume 1',
                'will_teach' => true,
                'excerpt' => 'Notes for excerpt on record 1.'
            ]
        );
        \App\Models\TafsirNote::query()->updateOrCreate(
            ['ayah_ref' => 'Ayah 2'],
            [
                'ayah_ref' => 'Ayah 2',
                'mufassir' => 'Mufassir 2',
                'read_on' => '2026-12-03',
                'teach_point' => 'Point to teach 2',
                'volume' => 'Volume 2',
                'will_teach' => false,
                'excerpt' => 'Notes for excerpt on record 2.'
            ]
        );
        \App\Models\TafsirNote::query()->updateOrCreate(
            ['ayah_ref' => 'Ayah 3'],
            [
                'ayah_ref' => 'Ayah 3',
                'mufassir' => 'Mufassir 3',
                'read_on' => '2026-12-04',
                'teach_point' => 'Point to teach 3',
                'volume' => 'Volume 3',
                'will_teach' => true,
                'excerpt' => 'Notes for excerpt on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Tafsirdesk Masjid',
                'reach' => 'desk1@quran-tafsir-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Tafsirdesk Masjid',
                'reach' => 'desk2@quran-tafsir-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Tafsirdesk Masjid',
                'reach' => 'desk3@quran-tafsir-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
