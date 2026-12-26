<?php

/*
|--------------------------------------------------------------------------
| Site settings
|--------------------------------------------------------------------------
|
| Everything you are likely to change to make this site your own is in this
| file. Passwords and database details are in .env instead.
|
| The words on the pages are edited in the admin area. Their starting
| values are in config/content.php.
|
*/

return [

    // The name in the browser tab, the emails and the PDF receipts.
    'name' => 'LGU Connect',

    // The place that this site serves. It is printed on the receipts.
    'place' => 'Cebu City',

    // Files in public/, or full https:// addresses.
    'logo' => 'images/logo.svg',
    'favicon' => 'images/favicon.svg',

    // Any CSS colors. They replace the colors used on every page.
    'colors' => [
        'accent' => '#fbbf24',        // main buttons, highlighted words
        'accent-dark' => '#f59e0b',   // the same buttons under the pointer
        'highlight' => '#f97316',     // orange headings and icons
        'heading' => '#312e81',       // dark headings on light sections
        'panel' => '#374151',         // admin menu and dark sections
        'panel-dark' => '#1f2937',
    ],

    // Messages from the contact page are saved in the admin area. They are
    // also emailed here when an address is set and email works (see .env).
    'notify_email' => env('SITE_NOTIFY_EMAIL'),

    // How many items a list shows before it starts a new page.
    'per_page' => [
        'site' => 12,
        'admin' => 15,
    ],

    // PHP also has its own limit, often 2 MB. The README says how to raise it.
    'uploads' => [
        'max_kilobytes' => 5 * 1024,
        'types' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
    ],

    // Set one to false to take that online service off the site.
    'services' => [
        'cedula' => true,
        'business-permit' => true,
        'report-concern' => true,
    ],

    // Community tax for individuals, Local Government Code, Section 157.
    'community_tax' => [
        'basic' => 5,
        'per' => 1000,        // one unit of tax for each 1,000 pesos earned
        'rate' => 1,
        'maximum_additional' => 5000,
    ],

    'business_types' => [
        'sole_proprietorship' => 'Sole Proprietorship',
        'partnership' => 'Partnership',
        'corporation' => 'Corporation',
        'llc' => 'Limited Liability Company (LLC)',
        'others' => 'Others',
    ],

    'civil_statuses' => [
        'single' => 'Single',
        'married' => 'Married',
        'widowed' => 'Widowed',
        'separated' => 'Separated',
    ],

    'announcement_categories' => [
        'Cedula Request',
        'Business Permit Request',
        'Report Concern',
        'Website Update',
        'Public Advisory',
    ],

    // Positions suggested when you add an official. You can type others.
    'official_positions' => [
        'Governor', 'Vice Governor', 'Congressman', 'Board Member',
        'Mayor', 'Vice Mayor', 'Councilor', 'Barangay Captain',
    ],

    'barangays' => [
        'Adlaon', 'Agsungot', 'Apas', 'Babag', 'Bacayan', 'Banilad', 'Basak Pardo', 'Basak San Nicolas',
        'Binaliw', 'Bonbon', 'Budlaan', 'Buhisan', 'Bulacao', 'Buot', 'Busay', 'Calamba', 'Cambinocot',
        'Capitol Site', 'Carreta', 'Cogon Pardo', 'Cogon Ramos', 'Day-as', 'Duljo Fatima', 'Ermita',
        'Guadalupe', 'Guba', 'Hipodromo', 'Inayawan', 'Kalubihan', 'Kalunasan', 'Kamagayan', 'Kamputhaw',
        'Kasambagan', 'Kinasang-an Pardo', 'Labangon', 'Lahug', 'Lorega San Miguel', 'Lusaran', 'Luz',
        'Mabini', 'Mabolo', 'Malubog', 'Mambaling', 'Pahina Central', 'Pahina San Nicolas', 'Pamutan',
        'Parian', 'Paril', 'Pasil', 'Pit-os', 'Poblacion Pardo', 'Pulangbato', 'Pung-ol Sibugay',
        'Punta Princesa', 'Quiot', 'Sambag I', 'Sambag II', 'San Antonio', 'San Jose', 'San Nicolas Proper',
        'San Roque', 'Santa Cruz', 'Santo Niño', 'Sapangdaku', 'Sawang Calero', 'Sinsin', 'Sirao', 'Suba',
        'Sudlon I', 'Sudlon II', 'T. Padilla', 'Tabunan', 'Tagba-o', 'Talamban', 'Taptap', 'Tejero',
        'Tinago', 'Tisa', 'Toong', 'Zapatera',
    ],
];
