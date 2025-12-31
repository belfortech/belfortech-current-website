<?php

$emails = array_values(array_filter(array_map('trim', explode(',', env('CONTACT_EMAILS', 'info@belfortech.dev,support@belfortech.dev')))));
$phones = array_values(array_filter(array_map('trim', explode(',', env('CONTACT_PHONES', '+254768262704')))));
$notify = array_values(array_filter(array_map('trim', explode(',', env('CONTACT_NOTIFY', '')))));

if (empty($notify) && ($defaultFrom = env('MAIL_FROM_ADDRESS'))) {
    $notify[] = $defaultFrom;
}

return [
    'details' => [
        'address' => env('CONTACT_ADDRESS', 'Ngong Road, Kingston Residence, 3rd Floor, Nairobi, Kenya'),
        'emails' => $emails,
        'phones' => $phones,
        'hours' => env('CONTACT_HOURS', 'Mon-Fri 09am-6pm (EAT)'),
        'map_embed_url' => env(
            'CONTACT_MAP_EMBED_URL',
            'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.812187246231!2d36.8219467!3d-1.2920659!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f10d4c42ed99f%3A0xbfa1c1db822a9e49!2sNairobi!5e0!3m2!1sen!2ske!4v1700000000000!5m2!1sen!2ske'
        ),
    ],

    'service_options' => [
        'End-to-end app development services.',
        'Mobile app development.',
        'UI/UX design.',
        'MVP & prototype development.',
    ],

    'notification_recipients' => $notify,
];
