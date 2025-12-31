<?php

return [
    'branding' => [
        'home_url' => '/',
        'logo_primary' => 'assets/images/logos/logo-color.png',
        'logo_primary_alt' => 'Belfor Tech Consultants primary logo',
        'logo_mark' => 'assets/images/logos/logo-color.png',
        'logo_mark_alt' => 'Belfor Tech Consultants mark',
    ],

    'contact' => [
        'phone' => '+254768262704',
        'email' => 'info@belfortech.dev',
        'address' => 'Ngong Road, Kingston Residence, 3rd Floor, Nairobi, Kenya',
        'hours' => 'Mon-Fri 09am-6pm',
    ],

    'social_links' => [
        ['icon' => 'fa-brands fa-facebook-f', 'url' => 'https://www.facebook.com/belfortechconsultants'],
        ['icon' => 'fa-brands fa-instagram', 'url' => 'https://www.instagram.com/belfortech_consultants/'],
        ['icon' => 'fa-brands fa-x-twitter', 'url' => 'https://x.com/belfor_tech'],
        ['icon' => 'fa-brands fa-linkedin-in', 'url' => 'https://www.linkedin.com/company/belfor-tech-consultant/'],
    ],

    'home_demos' => [
        [
            'title' => 'Homepage',
            'url' => '/',
            'image' => 'assets/images/header/demo/home-1.webp',
            'image_alt' => 'Belfor home layout preview',
        ],
    ],

    'page_categories' => [
        [
            'title' => 'Why Belfor Tech?',
            'description' => 'What sets our team, culture, and track record apart.',
            'items' => [
                ['label' => 'About us', 'route' => 'about'],
                ['label' => 'Our history', 'route' => 'history'],
                ['label' => 'Portfolio Projects', 'route' => 'portfolio'],
                ['label' => 'Pricing', 'route' => 'pricing'],
                ['label' => 'Contact', 'route' => 'contact.show'],
            ],
        ],
        [
            'title' => 'Publications',
            'description' => 'Fresh press, profile decks, and open roles you can explore.',
            'items' => [
                ['label' => 'Press & Media', 'route' => 'blog.index'],
                [
                    'label' => 'Company Profile',
                    'url' => 'assets/images/document/Belfor-Tech-Consultants_Profile.pdf',
                    'target' => '_blank',
                    'rel' => 'noopener',
                    'download' => 'Belfor-Tech-Consultants_Profile.pdf',
                ],
                ['label' => 'Careers', 'route' => 'careers.index'],
            ],
        ],
        [
            'title' => 'Compliance',
            'description' => 'Policies and FAQs that keep our engagements transparent.',
            'items' => [
                ['label' => 'Privacy Policy', 'route' => 'privacy'],
                ['label' => 'Terms & Conditions', 'route' => 'terms'],
                ['label' => 'Cookies Policy', 'route' => 'cookies'],
                ['label' => 'FAQs', 'route' => 'faq'],
            ],
        ],
    ],

    'page_feature' => [
        'title' => 'Modern',
        'cta_label' => 'Learn More',
        'cta_route' => 'about',
        'image' => 'assets/images/service/lifecycle-acceler.avif',
        'image_alt' => 'Team collaborating on digital strategy',
    ],

    'primary_nav' => [
        [
            'label' => 'Home',
            'route' => 'home',
            'active_when' => '/',
        ],
        [
            'label' => 'Why Belfor Tech?',
            'route' => 'about',
            'type' => 'mega-pages',
            'class' => 'has-dropdown',
        ],
        [
            'label' => 'Services',
            'type' => 'mega-services',
            'class' => 'has-dropdown',
        ],
        [
            'label' => 'Platform',
            'type' => 'dropdown',
            'class' => 'has-dropdown',
            'badge' => [
                'text' => 'New',
                'class' => 'mega-menu-badge-hot',
            ],
            'items' => [
                [
                    'icon' => 'tji-service-1',
                    'label' => 'Ontap Global Workspace',
                    'url' => 'https://ontapke.com/',
                    'target' => '_blank',
                    'rel' => 'noopener',
                ],
            ],
        ],
        [
            'label' => 'AI Web Builder',
            'url' => 'https://aiwebbuilder.belfortech.dev',
            'target' => '_blank',
            'rel' => 'noopener',
        ],
        [
            'label' => 'Blogs',
            'route' => 'blog.index',
        ],
        [
            'label' => 'Contact',
            'route' => 'contact.show',
        ],
    ],

    'header_cta' => [
        'label' => "Let's Talk",
        'route' => 'contact.show',
    ],

    'footer' => [
        'cta' => [
            'title' => 'Building better business together',
            'email' => 'info@belfortech.dev',
            'email_url' => 'mailto:info@belfortech.dev',
        ],
        'service_links' => [
            ['label' => 'End-to-end app development services', 'service_slug' => 'end-to-end-app-development'],
            ['label' => 'Mobile app development', 'service_slug' => 'mobile-app-development'],
            ['label' => 'UI/UX research & design systems', 'service_slug' => 'ui-ux-design'],
            ['label' => 'MVP & prototype development', 'service_slug' => 'mvp-prototype-development'],
        ],
        'resource_links' => [
            ['label' => 'About us', 'url' => '/about'],
            ['label' => 'Portfolio', 'url' => '/portfolio'],
            ['label' => 'Careers', 'url' => '/careers', 'badge' => 'New'],
            ['label' => 'Blog', 'url' => '/blogs'],
            ['label' => 'Contact', 'url' => '/contact'],
        ],
        'office' => [
            'address' => 'Ngong Road, Kingston Residence, 3rd Floor, Nairobi, Kenya',
            'phone' => '+254 768 262704',
            'email' => 'info@belfortech.dev',
            'hours' => 'Mon-Fri 9am-6pm',
        ],
        'awards' => [
            ['image' => 'assets/images/logos/blue-company.png', 'alt' => 'Global innovation award badge'],
            ['image' => 'assets/images/logos/compliance.png', 'alt' => 'Customer success excellence badge'],
        ],
        'social_links' => [
            ['icon' => 'fa-brands fa-facebook-f', 'url' => 'https://www.facebook.com/belfortechconsultants'],
            ['icon' => 'fa-brands fa-instagram', 'url' => 'https://www.instagram.com/belfortech_consultants/'],
            ['icon' => 'fa-brands fa-x-twitter', 'url' => 'https://x.com/belfor_tech'],
            ['icon' => 'fa-brands fa-linkedin-in', 'url' => 'https://www.linkedin.com/company/belfor-tech-consultant/'],
        ],
        'legal_links' => [
            ['label' => 'Privacy Policy', 'route' => 'privacy'],
            ['label' => 'Terms & Conditions', 'route' => 'terms'],
            ['label' => 'Cookies Policy', 'route' => 'cookies'],
        ],
        'newsletter' => [
            'action' => '#',
            'method' => 'post',
            'placeholder' => 'Enter email',
            'submit_label' => 'Subscribe',
            'agreement' => [
                'checkbox_id' => 'agree',
                'label' => 'Agree to our',
                'link_label' => 'Terms & Condition?',
                'link_url' => '/terms',
            ],
        ],
        'copyright' => [
            'text' => '&copy; 2025',
            'url' => 'https://belfortech.dev',
            'brand' => 'Belfor Tech Consultants',
            'suffix' => 'All right reserved',
        ],
    ],
];
