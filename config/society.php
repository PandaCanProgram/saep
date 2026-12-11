<?php

return [
    'name' => 'Society of Aerospace Engineers of the Philippines',
    'email' => env('SAEP_CONTACT_EMAIL', 'info@saep.ph'),
    'social_links' => [
        ['platform' => 'facebook', 'label' => 'SAEP on Facebook', 'tooltip' => 'Facebook', 'url' => 'https://www.facebook.com/theaeroengineer/', 'icon' => 'images/social-facebook.svg'],
        ['platform' => 'instagram', 'label' => 'SAEP LPU-C Student Chapter on Instagram', 'tooltip' => 'Instagram - LPU-C chapter', 'url' => 'https://www.instagram.com/inhinaero/', 'icon' => 'images/social-instagram.svg'],
        ['platform' => 'linkedin', 'label' => 'SAEP on LinkedIn', 'tooltip' => 'LinkedIn', 'url' => 'https://www.linkedin.com/company/society-of-aerospace-engineers-of-the-philippines/', 'icon' => 'images/social-linkedin.svg'],
    ],
    'profile' => [
        'summary' => 'SAEP is the Philippine professional society for aeronautical engineers, supporting the growth of the profession and its recognition in the international aviation community.',
        'introduction' => 'Formed in 1950 by aeronautical engineering graduates led by Dr. Gregorio Y. Zara, SAEP received PRC accreditation as the national professional organization for aeronautical engineers in 1984. It is also a member of the Philippine Technological Council.',
        'mission' => 'The Society of Aerospace Engineers of the Philippines shall develop and advance the Aeronautical Engineering profession towards its recognition in the international aviation industry through:',
        'mission_points' => [
            'Harmonious relationship among its members;',
            'Recognition by relevant government agencies and non-governmental organizations.;',
            'Advocacy of international linkages; and',
            'Enhancement and promotion of the global competitiveness of the Filipino aeronautical engineering professionals.',
        ],
        'vision' => [
            'The Society of Aerospace Engineers of the Philippines shall be geared towards the pursuit of recognition in the international aviation community.',
            'It shall accelerate the development of high-leveled Aeronautical Engineers to make them productive members of the society.',
        ],
        'statements_source' => 'https://www.saep.com.ph/mission-vision/',
        'history_source' => 'https://www.saep.com.ph/history-of-saep-board/',
    ],
    'faq_guide' => [
        'travel_notes' => [
            'WE HAVE PARTNERED WITH A LOCAL TRAVEL AGENCY COMPANY TO ASSIST WITH THE LOGISTICS AND IMMIGRATION. IF THE ASPIRANT IS OUTSIDE UAE, HE/SHE IS REQUIRED TO APPLY FOR A VISA AND MUST BE APPLIED AT LEAST 30 DAYS BEFORE THE TARGET TRAVEL.',
            'SHOULD THERE BE A LOT OF ASPIRANTS OUTSIDE THE UAE, SAEP-EMEA WILL ARRANGE FOR A SUITABLE ACCOMMODATION AND TRANSFERS TO ENSURE SECURITY OF ALL ASPIRANTS.',
            'IT IS ADVISABLE TO GATHER AT LEAST 10 ASPIRANTS TO AVAIL GROUP BOOKING FARES.',
            'A FORMAL BRIEFING SHALL BE CONDUCTED PRIOR TO DEPARTURE FROM THE PHILIPPINES.',
        ],
        'documents' => ['PASSPORT COPY (MUST BE MORE THAN 6 MONTHS VALID)', '2X2 PICTURE WHITE BACKGROUND', 'HOTEL BOOKING', 'ROUNDTRIP TICKET'],
    ],
    'faqs' => [
        ['question' => 'I JUST TOOK THE RECENT AERO BOARD EXAMINATION LAST 2024, CAN I APPLY FOR THE JUNE 2025 BOARD EXAM IN ABU DHABI, UAE?', 'answer' => 'YES'],
        ['question' => 'I LIVE/WORK IN ANOTHER COUNTRY/ IN THE PHILIPPINES, CAN I FLY TO THE UAE AND TAKE THE AERO BOARD EXAMINATION?', 'answer' => 'YES IT IS POSSIBLE. AS LONG AS YOU WILL BE IN THE COUNTRY DURING THE FACE TO FACE INTERVIEW WITH PRC AND BOARD EXAMINATION.'],
        ['question' => 'IDEALLY, WHEN DO I HAVE TO BE IN UAE?', 'answer' => 'PRC INTERVIEW IS NORMALLY AROUND 7 DAYS BEFORE THE EXAMINATION DATE. IT WOULD BE ADVISABLE TO BE IN THE COUNTRY 2-3 DAYS PRIOR TO THIS TO ADJUST IN THE TIME ZONE AND WEATHER.'],
        ['question' => 'APART FROM THE PRC REGISTRATION, IS THERE ANY OTHER EXPENSES THAT I HAVE TO ANTICIPATE?', 'answer' => '100 AED FOR PPO-UAE MEMBERSHIP. TAKE ACCOUNT ALSO THE EXPENSES LIKE FLIGHT TICKETS, VISA FEE, HOTEL AND/OR TRANSFERS AS REQUIRED.'],
        ['question' => 'I LIVE IN DUBAI, CAN I SELECT DUBAI EXAMINATION CENTER INSTEAD OF ABU DHABI?', 'answer' => 'YES. HOWEVER, DUE TO OUR LIMITED NUMBER, IT WOULD BE DIFFICULT TO ASSIST BOTH IN ABU DHABI AND IN DUBAI. WE SUGGEST TO TAKE THE MAIN TESTING CENTER THAT IS ABU DHABI SO WE CAN PROVIDE MAXIMUM SUPPORT.'],
        ['question' => 'IS THE EXAM FORMAT THE SAME IN THE PHILIPPINES?', 'answer' => 'YES. ALL SUBJECTS AND DIFFICULTY WILL BE THE SAME.'],
        ['question' => 'IF I PASSED THE SPLE EXAM IN THE UAE, WILL I BE ABLE TO APPLY FOR MY PRC LICENSE?', 'answer' => 'YES. IT WOULD BE THE SAME LICENSE REGISTERED UNDER THE PHILIPPINES NOT UNDER UAE.'],
        ['question' => 'IT’S MY FIRST TIME IN THE UAE, CAN SAEP-EMEA PROVIDE ASSISTANCE?', 'answer' => 'YES, WE CAN ASSIST ON THE FLIGHT TICKETS, ACCOMMODATION, VISA, TRANSFERS ETC. WE WILL CONDUCT AN ONLINE BRIEFING AS WELL PRIOR TO FLYING TO THE UAE ESPECIALLY FOR FIRST TIMERS.'],
        ['question' => 'CAN I STAY LONGER TO STAY WITH MY FAMILY / FRIENDS / LOOK FOR JOB OPPORTUNITIES?', 'answer' => 'YES, AS LONG AS YOU WILL EXIT THE COUNTRY OR CHANGE VISA STATUS BEFORE THE VISA EXPIRATION.'],
        ['question' => 'I AM WORRIED ABOUT PHILIPPINE IMMIGRATION DUE TO OFFLOADING.', 'answer' => 'WE WILL ENSURE ALL DOCUMENTS ARE COMPLETE FROM BOTH SIDES INCLUDING OFFICIAL ENDORSEMENTS TO ENSURE SMOOTH EXIT OF THE COUNTRY.'],
    ],
    'phones' => [
        ['label' => '(+63) 2 986 5533', 'number' => '+6329865533'],
        ['label' => '(+63) 906 412 7263', 'number' => '+639064127263'],
    ],
    'address' => 'c/o PATTS College of Aeronautics, Lombos Avenue, San Isidro, Parañaque City 1700, Philippines',
    'officer_term' => '2024–2027',
    'assets' => [
        'logo' => 'images/saep-logo.jpg',
        'board' => 'images/saep-board-2024-2025.png',
        'qr' => 'images/saep-membership-qr.svg',
    ],
    'membership_url' => env('SAEP_MEMBERSHIP_URL', 'https://forms.gle/moLSYG87quh3Gbfo8'),
    'officers' => [
        ['name' => 'Dr. Jay Jack R. Manzano', 'role' => 'President', 'initials' => 'JM', 'portrait_left' => '-87.5%', 'portrait_top' => '-122.5%'],
        ['name' => 'Engr. Jabel Jay N. Abella', 'role' => 'Vice-President', 'initials' => 'JA', 'portrait_left' => '-218.75%', 'portrait_top' => '-122.5%'],
        ['name' => 'Engr. Jay Cosme G. Amores, Jr.', 'role' => 'Secretary', 'initials' => 'JA', 'portrait_left' => '-347.5%', 'portrait_top' => '-122.5%'],
        ['name' => 'Capt. Fernando C. Fajardo, Jr.', 'role' => 'Treasurer', 'initials' => 'FF', 'portrait_left' => '-478.75%', 'portrait_top' => '-122.5%'],
        ['name' => 'Engr. Arvin N. Gastardo', 'role' => 'Auditor / PRO', 'initials' => 'AG', 'portrait_left' => '-87.5%', 'portrait_top' => '-258.75%'],
        ['name' => 'Dr. Reynaldo P. Roca', 'role' => 'Director for Academe', 'initials' => 'RR', 'portrait_left' => '-216.25%', 'portrait_top' => '-258.75%'],
        ['name' => 'Engr. Billy Joel J. Liquido', 'role' => 'Director for General Aviation', 'initials' => 'BL', 'portrait_left' => '-343.75%', 'portrait_top' => '-258.75%'],
        ['name' => 'Engr. Gilbert B. De Guzman', 'role' => 'Director for Government', 'initials' => 'GD', 'portrait_left' => '-475%', 'portrait_top' => '-258.75%'],
    ],
];
