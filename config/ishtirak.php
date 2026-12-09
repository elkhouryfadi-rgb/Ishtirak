<?php

// Business details shown on the subscriber pay page and receipts.
// Change them here, or override any value in .env (e.g. ISHTIRAK_WHISH_NUMBER="70 123 456").

return [
    'operator'   => env('ISHTIRAK_OPERATOR', 'Bou Khalil Generators'),
    'town'       => env('ISHTIRAK_TOWN', 'Baabda'),
    'address'    => env('ISHTIRAK_ADDRESS', 'Main Road, near Bldg 5, Baabda'),
    'hours'      => env('ISHTIRAK_HOURS', 'Mon–Sat, 9:00 – 17:00'),
    'phone'      => env('ISHTIRAK_PHONE', '70 000 111'),       // calls + WhatsApp
    'collector'  => env('ISHTIRAK_COLLECTOR', 'Tony'),

    // Where subscribers send transfers
    'whish_number' => env('ISHTIRAK_WHISH_NUMBER', '70 000 111'),
    'whish_name'   => env('ISHTIRAK_WHISH_NAME', 'Elie Bou Khalil'),
    'omt_name'     => env('ISHTIRAK_OMT_NAME', 'Elie Bou Khalil'),
    'omt_phone'    => env('ISHTIRAK_OMT_PHONE', '70 000 111'),

    'lbp_rate' => (int) env('ISHTIRAK_LBP_RATE', 89500),
];
