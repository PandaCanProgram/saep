<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_organizations', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('type', 50);
            $table->text('preview_description')->nullable();
            $table->text('description');
            $table->string('leadership_label', 150)->nullable();
            $table->string('leadership_name')->nullable();
            $table->string('contact_label', 150)->nullable();
            $table->string('contact_person')->nullable();
            $table->string('email', 254)->nullable();
            $table->string('phone', 60)->nullable();
            $table->string('phone_number', 25)->nullable();
            $table->string('location')->nullable();
            $table->text('address')->nullable();
            $table->text('website')->nullable();
            $table->json('social_links')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        $network = [
            [
                'name' => 'SAEP-EMEA',
                'type' => 'Overseas organization',
                'preview_description' => 'SAEP across Europe, the Middle East, and Africa, with documented activities in the UAE, Qatar, and Saudi Arabia.',
                'description' => 'Europe, Middle East & Africa. The 2025 CENTRO publication documents SAEP-EMEA activities involving its UAE, Qatar, and Saudi Arabia groups.',
                'founding_governor' => 'Engr. Edgar B. Aguilar II',
                'contact_person' => 'Engr. Shyre Mejia',
                'contact_label' => 'Professional contact (2024 brochure)',
                'email' => 'shyredeusebio@gmail.com',
                'phone' => '+974 3341 8442',
                'phone_number' => '+97433418442',
                'website' => null,
                'source_url' => 'https://fliphtml5.com/wnkxw/oatu/CENTRO_Magazine_For_Checking/',
                'source_label' => 'CENTRO 2025, pages 26 and 68',
                'verification_note' => 'Leadership and country-group details are documented in 2025; the contact is from a 2024 PTC event brochure. Current details await SAEP confirmation.',
            ],
            [
                'name' => 'SAEP-SCF - Student Chapters Federation',
                'type' => 'Student federation',
                'preview_description' => 'A student-representative federation focused on the rights and welfare of aviation students.',
                'description' => 'A student-representative federation concerned with the rights and welfare of aviation students. Its public organizational profile lists Pasay City.',
                'location' => 'Pasay City, Philippines',
                'contact_person' => null,
                'email' => null,
                'phone' => null,
                'website' => null,
                'social_links' => [
                    ['label' => 'Instagram', 'url' => 'https://www.instagram.com/thesaepscf/'],
                    ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/company/society-of-aerospace-engineers-of-the-philippines-%E2%80%93-student-chapters-federation/'],
                ],
                'source_url' => 'https://www.linkedin.com/company/society-of-aerospace-engineers-of-the-philippines-%E2%80%93-student-chapters-federation',
                'source_label' => 'SAEP-SCF organizational profile',
                'verification_note' => 'Current secretariat email, official Facebook page, contact number, and federation officers term await confirmation from SAEP-SCF.',
            ],
            [
                'name' => 'School-Based Organizations',
                'type' => 'School organizations',
                'description' => 'Student organizations at Holy Angel University and Mapúa Malayan Colleges Laguna.',
                'chapters' => [
                    [
                        'name' => 'Holy Angel University - SAEP-HAUSC',
                        'preview_description' => 'A Holy Angel University student chapter with recognition and accreditation recorded on June 16, 2018.',
                        'description' => 'The university records chapter recognition and accreditation on June 16, 2018.',
                        'email' => 'saephauscay2627@gmail.com',
                        'phone' => null,
                        'phone_number' => null,
                        'address' => null,
                        'social_links' => [
                            ['label' => 'Facebook', 'url' => 'https://www.facebook.com/SAEPHAUSC/'],
                            ['label' => 'Instagram', 'url' => 'https://www.instagram.com/saep.hausc/'],
                            ['label' => 'X', 'url' => 'https://x.com/saephausc'],
                            ['label' => 'TikTok', 'url' => 'https://www.tiktok.com/@saep.hausc'],
                        ],
                        'source_url' => 'https://www.hau.edu.ph/organizations/1574bddb75c78a6fd2251d61e2993b5146201319',
                        'source_label' => 'HAU recognition record',
                        'verification_note' => 'The accreditation record is historical. Current accreditation status awaits confirmation; contacts use the supplied chapter social-page details.',
                    ],
                    [
                        'name' => 'Mapúa Malayan Colleges Laguna - SAEP-MMCL',
                        'preview_description' => 'An aviation engineering student organization at Mapúa Malayan Colleges Laguna.',
                        'description' => 'An aviation engineering student organization at Mapúa MCL.',
                        'email' => 'saepmmclstudentchapter@gmail.com',
                        'phone' => '0945 778 5796',
                        'phone_number' => '+639457785796',
                        'address' => 'Pulo-Diezmo Road, Barangay Diezmo, Cabuyao, Philippines, 4025',
                        'social_links' => [],
                        'source_url' => 'https://www.glunis.com/PH/Cabuyao/808264725699104/Society-of-Aerospace-Engineers-of-the-Philippines---MMCL-Chapter',
                        'source_label' => 'Public chapter listing',
                        'verification_note' => 'Current chapter accreditation and a direct official Facebook link await confirmation. Email and phone use the supplied chapter social-page details.',
                    ],
                ],
                'verification_note' => 'Other connections to confirm: PATTS Aeronautical Engineering Research Organization (AERO) and WCC Aeronautical Engineering Student’s Society (AeroSoc). These leads do not establish current chapter accreditation.',
            ],
        ];
        $position = 0;
        foreach ($network as $organization) {
            $entries = $organization['chapters'] ?? [$organization];
            foreach ($entries as $entry) {
                $links = [];
                foreach ($entry['social_links'] ?? [] as $link) {
                    $links[$link['label']] = $link['url'];
                }
                $record = array_intersect_key($entry, array_flip(['name', 'preview_description', 'description', 'contact_label', 'contact_person', 'email', 'phone', 'phone_number', 'location', 'address', 'website']));
                $record['type'] = isset($organization['chapters']) ? 'School organization' : $organization['type'];
                $record['leadership_name'] = $entry['founding_governor'] ?? null;
                $record['leadership_label'] = isset($entry['founding_governor']) ? 'Founding Governor (2025 publication)' : null;
                $record['social_links'] = json_encode($links, JSON_THROW_ON_ERROR);
                $record['sort_order'] = $position++;
                $record['is_visible'] = true;
                $record['created_at'] = now();
                $record['updated_at'] = now();
                DB::table('sub_organizations')->insert($record);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_organizations');
    }
};
