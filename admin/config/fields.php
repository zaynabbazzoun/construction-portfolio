<?php
return [

    'general' => [
        'title'  => 'Navbar & Footer',
        'intro'  => 'Site name, logo, menu labels and footer text shown on every page.',
        'anchor' => '',
        'fields' => [
            'site_name'            => ['label' => 'Site name',             'type' => 'text'],
            'logo'                 => ['label' => 'Logo',                  'type' => 'image', 'help' => 'JPG, PNG or WebP, up to 5 MB.'],
            'nav_phone'            => ['label' => 'Phone in the navbar',   'type' => 'text'],
            'estimate_button_text' => ['label' => 'Navbar button text',    'type' => 'text'],
            'nav_home'             => ['label' => 'Menu label: Home',      'type' => 'text'],
            'nav_about'            => ['label' => 'Menu label: About',     'type' => 'text'],
            'nav_services'         => ['label' => 'Menu label: Services',  'type' => 'text'],
            'nav_projects'         => ['label' => 'Menu label: Projects',  'type' => 'text'],
            'nav_contact'          => ['label' => 'Menu label: Contact',   'type' => 'text'],
            'footer_text'          => ['label' => 'Footer small text',     'type' => 'text'],
            'meta_description'     => ['label' => 'Search engine description', 'type' => 'textarea', 'help' => 'Shown under the site title in Google results.'],
        ],
        'items' => null,
    ],

    'hero' => [
        'title'  => 'Hero',
        'intro'  => 'The first screen of the website.',
        'anchor' => 'home',
        'fields' => [
            'small_heading'    => ['label' => 'Small heading',               'type' => 'text'],
            'title'            => ['label' => 'Main title',                  'type' => 'text'],
            'title_highlight'  => ['label' => 'Highlighted word (orange)',   'type' => 'text', 'help' => 'Shown after the main title in orange.'],
            'description'      => ['label' => 'Description',                 'type' => 'textarea'],
            'background_image' => ['label' => 'Background image',            'type' => 'image', 'help' => 'JPG, PNG or WebP, up to 5 MB.'],
            'button1_text'     => ['label' => 'First button text',           'type' => 'text'],
            'button2_text'     => ['label' => 'Second button text',          'type' => 'text'],
        ],
        'items' => [
            'singular' => 'Counter',
            'plural'   => 'Counters',
            'columns'  => [
                'title' => ['label' => 'Label',  'type' => 'text', 'required' => true, 'max' => 150],
                'value' => ['label' => 'Number', 'type' => 'text', 'required' => true, 'max' => 100, 'help' => 'Example: 25+'],
            ],
        ],
    ],

    'about' => [
        'title'  => 'About',
        'intro'  => 'Heading, images, badge and the feature cards.',
        'anchor' => 'about',
        'fields' => [
            'heading'             => ['label' => 'Heading',                 'type' => 'text'],
            'subtitle'            => ['label' => 'Subtitle',                'type' => 'textarea'],
            'image_main'          => ['label' => 'Main image',              'type' => 'image', 'help' => 'JPG, PNG or WebP, up to 5 MB.'],
            'image_main_alt'      => ['label' => 'Main image description',  'type' => 'text', 'help' => 'Read aloud by screen readers.'],
            'image_secondary'     => ['label' => 'Second image',            'type' => 'image', 'help' => 'JPG, PNG or WebP, up to 5 MB.'],
            'image_secondary_alt' => ['label' => 'Second image description', 'type' => 'text'],
            'badge_number'        => ['label' => 'Badge number',            'type' => 'text', 'help' => 'Example: 25+'],
            'badge_label'         => ['label' => 'Badge label',             'type' => 'text'],
            'button1_text'        => ['label' => 'First button text',       'type' => 'text'],
            'button2_text'        => ['label' => 'Second button text',      'type' => 'text'],
        ],
        'items' => [
            'singular' => 'Card',
            'plural'   => 'Feature cards',
            'columns'  => [
                'icon'        => ['label' => 'Icon',        'type' => 'icon'],
                'title'       => ['label' => 'Title',       'type' => 'text',     'required' => true, 'max' => 150],
                'description' => ['label' => 'Description', 'type' => 'textarea', 'max' => 500],
            ],
        ],
    ],

    'services' => [
        'title'  => 'Services',
        'intro'  => 'Section heading, the large image and the service cards.',
        'anchor' => 'services',
        'fields' => [
            'heading'       => ['label' => 'Heading',       'type' => 'text'],
            'subtitle'      => ['label' => 'Subtitle',      'type' => 'textarea'],
            'image'         => ['label' => 'Large image',   'type' => 'image', 'help' => 'JPG, PNG or WebP, up to 5 MB.'],
            'image_caption' => ['label' => 'Image caption', 'type' => 'text'],
            'link_text'     => ['label' => 'Link text',     'type' => 'text'],
        ],
        'items' => [
            'singular' => 'Service',
            'plural'   => 'Service cards',
            'columns'  => [
                'icon'        => ['label' => 'Icon',        'type' => 'icon'],
                'title'       => ['label' => 'Title',       'type' => 'text',     'required' => true, 'max' => 150],
                'description' => ['label' => 'Description', 'type' => 'textarea', 'max' => 500],
            ],
        ],
    ],

    'stats' => [
        'title'  => 'Track Record',
        'intro'  => 'The numbers section.',
        'anchor' => 'stats',
        'fields' => [
            'small_label' => ['label' => 'Small label', 'type' => 'text'],
            'heading'     => ['label' => 'Heading',     'type' => 'text'],
            'description' => ['label' => 'Description', 'type' => 'textarea'],
            'link_text'   => ['label' => 'Link text',   'type' => 'text'],
        ],
        'items' => [
            'singular' => 'Stat',
            'plural'   => 'Stat cards',
            'columns'  => [
                'icon'  => ['label' => 'Icon',   'type' => 'icon'],
                'title' => ['label' => 'Label',  'type' => 'text', 'required' => true, 'max' => 150],
                'value' => ['label' => 'Number', 'type' => 'text', 'required' => true, 'max' => 100, 'help' => 'Example: 850+'],
            ],
        ],
    ],

    'projects' => [
        'title'  => 'Projects Section',
        'intro'  => 'Heading and settings of the projects area. Add or edit the projects themselves from the Projects page.',
        'anchor' => 'projects',
        'fields' => [
            'heading'       => ['label' => 'Heading',                  'type' => 'text'],
            'subtitle'      => ['label' => 'Subtitle',                 'type' => 'textarea'],
            'all_tab_label' => ['label' => 'First filter tab label',   'type' => 'text'],
            'per_page'      => ['label' => 'Projects per page',        'type' => 'number', 'min' => 1, 'maxv' => 50],
        ],
        'items' => null,
    ],

    'contact' => [
        'title'  => 'Contact',
        'intro'  => 'Footer contact area.',
        'anchor' => 'contact',
        'fields' => [
            'small_label' => ['label' => 'Small label', 'type' => 'text'],
            'heading'     => ['label' => 'Heading',     'type' => 'text'],
            'description' => ['label' => 'Description', 'type' => 'textarea'],
        ],
        'items' => [
            'singular' => 'Contact detail',
            'plural'   => 'Contact details',
            'columns'  => [
                'icon'  => ['label' => 'Icon',  'type' => 'icon'],
                'title' => ['label' => 'Label', 'type' => 'text', 'required' => true, 'max' => 150, 'help' => 'Example: Phone, Email, Address'],
                'value' => ['label' => 'Value', 'type' => 'text', 'required' => true, 'max' => 100],
            ],
        ],
    ],
];