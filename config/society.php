<?php

return [
    'name' => 'Society of Aerospace Engineers of the Philippines',
    'email' => env('SAEP_CONTACT_EMAIL', 'info@saep.ph'),
    'phones' => [
        ['label' => '(+63) 2 986 5533', 'number' => '+6329865533'],
        ['label' => '(+63) 906 412 7263', 'number' => '+639064127263'],
    ],
    'address' => 'c/o PATTS College of Aeronautics, Lombos Avenue, San Isidro, Parañaque City 1700, Philippines',
    'officer_term' => '2024–2025',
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
