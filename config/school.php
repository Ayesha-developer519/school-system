<?php

return [
    'name' => 'Your School Name',
    'short_name' => 'SMS',
    'tagline' => 'Nurturing minds, building character, shaping tomorrow.',
    'established' => 2005,

    'about' => [
        'We are a co-educational school dedicated to giving every child a strong academic foundation and the confidence to succeed in life. For years, families in our community have trusted us with their children\'s education.',
        'Our caring teachers, structured curriculum and disciplined yet friendly environment help students grow in knowledge, character and leadership, from their very first day in Play Group until Matriculation.',
    ],
    'mission' => 'To provide quality education in a safe and inspiring environment that develops responsible, confident and ethical citizens.',
    'vision' => 'To be a school of choice known for academic excellence, strong values and the all-round growth of every student.',

    'highlights' => [
        ['icon' => 'bi-person-check', 'title' => 'Qualified Faculty', 'text' => 'Experienced and caring teachers who give every student personal attention.'],
        ['icon' => 'bi-journal-bookmark', 'title' => 'Strong Academics', 'text' => 'A structured curriculum with regular tests and clear progress tracking.'],
        ['icon' => 'bi-trophy', 'title' => 'Sports & Activities', 'text' => 'Sports, competitions and events that build teamwork and confidence.'],
        ['icon' => 'bi-shield-check', 'title' => 'Safe Environment', 'text' => 'A secure, disciplined campus where parents can feel at ease.'],
    ],

    // Gallery tiles ke captions (6 tasveerein: gallery-1.jpg se gallery-6.jpg)
    'gallery' => ['Our Campus', 'Classrooms', 'Science Lab', 'Library', 'Sports Ground', 'Annual Function'],

    'admission' => [
        'classes' => 'Play Group to 10th',
        'session' => 'New session starts every April',
        'requirements' => [
            'Child\'s birth certificate (B-Form)',
            'Previous school result card (if applicable)',
            'Four passport size photographs',
            'Parent or guardian CNIC copy',
        ],
        'steps' => [
            ['title' => 'Visit or contact us', 'text' => 'Meet the admission office and pick up the admission form.'],
            ['title' => 'Submit the form', 'text' => 'Fill in the form and submit it with the required documents.'],
            ['title' => 'Assessment', 'text' => 'A short, friendly assessment helps us place your child in the right class.'],
            ['title' => 'Confirm admission', 'text' => 'After confirmation, the school creates your child\'s portal account and gives you an invite code for the Parent portal.'],
        ],
    ],

    'contact' => [
        'address' => 'Main Road, Your City, Punjab, Pakistan',
        'phone' => '+92 300 0000000',
        'email' => 'info@yourschool.edu.pk',
        'timings' => 'Monday to Saturday, 8:00 AM to 2:00 PM',
        // Google Maps > Share > Embed a map > iframe ka src="..." wala link yahan paste karein
        'map_embed' => '',
    ],

    // Jis ka link na ho usay '' rehne dein, wo page pe nahi dikhega
    'social' => [
        'facebook' => '',
        'instagram' => '',
        'whatsapp' => '',
        'attendance_alert' => [
            'threshold' => 75,  // is percentage se kam attendance par alert
            'min_days' => 5,    // kam az kam itne din ka record ho tab hi alert
        ],
        'fee_overdue' => [
            'due_day' => 10,           // har mahine ki is tareekh tak fee deni hai (1 se 28)
            'create_missing' => true,  // jin ka is mahine record hi nahi, unka overdue record khud banao
        ],
    ],
];