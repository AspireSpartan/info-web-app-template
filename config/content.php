<?php

/*
|--------------------------------------------------------------------------
| Editable page texts and pictures
|--------------------------------------------------------------------------
|
| Each entry is one text or picture that the admin area can edit, under
| Content manager. The value here is shown until somebody saves another one.
|
| type:     text (one line), textarea (several lines) or image
| *words*   between stars are shown in the accent color
| :site     becomes the name in config/site.php, and :place the place
|
| To add one: add it here, then print it in a page with content('its_key').
|
*/

return [

    'home' => [
        'label' => 'Home page',
        'groups' => [
            'Banner' => [
                'home_kicker' => ['label' => 'Line above the title', 'type' => 'text', 'default' => '“DRIVEN BY INNOVATION'],
                'home_title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Local Government Unit'],
                'home_tagline' => ['label' => 'Line below the title', 'type' => 'textarea', 'default' => 'Serving the community with *transparency*, *integrity*, and *commitment*.'],
                'home_motto' => ['label' => 'Motto', 'type' => 'text', 'default' => 'BREAKING BOUNDARIES'],
                'home_background' => ['label' => 'Background picture', 'type' => 'image', 'default' => 'images/hero.svg'],
                'home_intro' => ['label' => 'Text below the numbers', 'type' => 'textarea', 'default' => 'Local Government Units (LGUs) in the Philippines play a vital role in implementing national policies at the grassroots level while addressing the specific needs of their communities. These units, which include provinces, cities, municipalities, and barangays, are granted autonomy under the Local Government Code of 1991. LGUs are responsible for delivering basic services such as health care, education, infrastructure, and disaster response.'],
            ],
            'Numbers' => [
                'home_stat_1_number' => ['label' => 'First number', 'type' => 'text', 'default' => '80'],
                'home_stat_1_label' => ['label' => 'First label', 'type' => 'text', 'default' => 'Barangays'],
                'home_stat_2_number' => ['label' => 'Second number', 'type' => 'text', 'default' => '1500+'],
                'home_stat_2_label' => ['label' => 'Second label', 'type' => 'text', 'default' => 'Residents'],
                'home_stat_3_number' => ['label' => 'Third number', 'type' => 'text', 'default' => '120+'],
                'home_stat_3_label' => ['label' => 'Third label', 'type' => 'text', 'default' => 'Public Projects'],
                'home_stat_4_number' => ['label' => 'Fourth number', 'type' => 'text', 'default' => '75'],
                'home_stat_4_label' => ['label' => 'Fourth label', 'type' => 'text', 'default' => 'Years of Service'],
            ],
            'Announcements' => [
                'announcements_title' => ['label' => 'Title', 'type' => 'text', 'default' => '*Official* Announcements'],
                'announcements_text' => ['label' => 'Text', 'type' => 'textarea', 'default' => 'Advisories and updates from our offices. To check on your own request, use Track a request.'],
            ],
        ],
    ],

    'news' => [
        'label' => 'News, blog and projects',
        'groups' => [
            'Latest news' => [
                'news_title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Latest News'],
                'news_teaser' => ['label' => 'Text on the home page', 'type' => 'textarea', 'default' => 'Events, community stories and government advisories from around :place, gathered in one place.'],
                'news_text' => ['label' => 'Text on the news page', 'type' => 'textarea', 'default' => 'This page shows the latest local news. It provides updates on important events, community stories, government announcements, and other news that matters to our residents.'],
                'news_background' => ['label' => 'Background picture of the news page', 'type' => 'image', 'default' => 'images/hero.svg'],
            ],
            'Blog' => [
                'blog_title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Our Latest Articles'],
                'blog_text' => ['label' => 'Text', 'type' => 'textarea', 'default' => 'Discover the latest articles, insights, and stories from our community.'],
            ],
            'Projects' => [
                'projects_title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Our *Completed Projects*'],
                'projects_text' => ['label' => 'Text', 'type' => 'textarea', 'default' => 'The government proudly presents a collection of completed projects that embody progress, resilience, and service to the Filipino people. Explore how each project contributes to a stronger, more connected, and culturally enriched community.'],
            ],
        ],
    ],

    'officials' => [
        'label' => 'Public officials',
        'groups' => [
            'Heading' => [
                'officials_title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Meet the Faces Behind the Structures'],
                'officials_text' => ['label' => 'Text', 'type' => 'textarea', 'default' => 'Behind every successful project is a team of visionary leaders and committed public servants who turn blueprints into lasting impact. Meet the people who have championed development and guided progress in our community.'],
            ],
        ],
    ],

    'about' => [
        'label' => 'About page',
        'groups' => [
            'Banner' => [
                'about_title' => ['label' => 'Title', 'type' => 'text', 'default' => 'About Us'],
                'about_subtitle' => ['label' => 'Subtitle', 'type' => 'text', 'default' => 'Serving the Community with Efficiency, Transparency, and Care'],
                'about_background' => ['label' => 'Background picture', 'type' => 'image', 'default' => 'images/hero.svg'],
            ],
            'Introduction' => [
                'about_intro_title' => ['label' => 'Title', 'type' => 'text', 'default' => '*Introduction* to Your Trusted LGU Services Hub!'],
                'about_intro_1' => ['label' => 'First paragraph', 'type' => 'textarea', 'default' => 'At :site, we believe in accessible and convenient public service. Our platform bridges the gap between citizens and local government units by offering fast, secure, and transparent digital services.'],
                'about_intro_2' => ['label' => 'Second paragraph', 'type' => 'textarea', 'default' => 'We are committed to simplifying the way you access essential documents and updates, so you can focus on what matters most.'],
                'offers_title' => ['label' => 'Title above the offers', 'type' => 'text', 'default' => 'What We Offer'],
            ],
            'Strategic goals' => [
                'goals_background' => ['label' => 'Background picture', 'type' => 'image', 'default' => 'images/waves.svg'],
                'vision_title' => ['label' => 'First title', 'type' => 'text', 'default' => 'Vision'],
                'vision_text' => ['label' => 'First text', 'type' => 'textarea', 'default' => 'A digitally connected and responsive local government that ensures inclusive participation, promotes transparency, and delivers high-quality public services for a better, sustainable community.'],
                'vision_icon' => ['label' => 'First icon', 'type' => 'image', 'default' => 'images/vision.svg'],
                'mission_title' => ['label' => 'Second title', 'type' => 'text', 'default' => 'Mission'],
                'mission_text' => ['label' => 'Second text', 'type' => 'textarea', 'default' => 'To provide transparent, accessible, and efficient digital services that empower citizens, support local development, and strengthen public trust through innovative governance and community engagement.'],
                'mission_icon' => ['label' => 'Second icon', 'type' => 'image', 'default' => 'images/mission.svg'],
                'goal_title' => ['label' => 'Third title', 'type' => 'text', 'default' => 'Goal'],
                'goal_text' => ['label' => 'Third text', 'type' => 'textarea', 'default' => 'To create a centralized digital platform that enhances public service delivery, promotes transparency, and fosters active citizen participation in local governance.'],
                'goal_icon' => ['label' => 'Third icon', 'type' => 'image', 'default' => 'images/goal.svg'],
            ],
            'Community' => [
                'community_title' => ['label' => 'Title', 'type' => 'text', 'default' => '*Community* at Work'],
                'community_text' => ['label' => 'Text', 'type' => 'textarea', 'default' => 'We work hand-in-hand with barangay officials and municipal departments to ensure streamlined digital services and community development.'],
                'community_footer' => ['label' => 'Text below the pictures', 'type' => 'text', 'default' => 'Building stronger communities through *collaboration* and *innovation*'],
            ],
            'Team' => [
                'team_title' => ['label' => 'Title', 'type' => 'text', 'default' => '*Meet* the Team Behind :site'],
                'team_text' => ['label' => 'Text', 'type' => 'textarea', 'default' => 'Our dedicated team built this platform with care, innovation, and community in mind. Each member brings unique expertise to create an exceptional experience.'],
            ],
        ],
    ],

    'contact' => [
        'label' => 'Contact page',
        'groups' => [
            'Heading' => [
                'contact_title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Connect with our team'],
                'contact_text' => ['label' => 'Text', 'type' => 'textarea', 'default' => 'Have questions or need assistance? Our team is here to help! Fill out the form, and we’ll get back to you as soon as possible.'],
                'contact_details_text' => ['label' => 'Text above the details', 'type' => 'textarea', 'default' => 'Whether you prefer email, phone, or visiting us in person, we’re available to assist you during our working hours.'],
            ],
            'Contact details (also in the footer)' => [
                'contact_phone' => ['label' => 'Phone', 'type' => 'text', 'default' => '(032) 000 0000'],
                'contact_email' => ['label' => 'Email', 'type' => 'text', 'default' => 'hello@example.com'],
                'contact_address' => ['label' => 'Address', 'type' => 'textarea', 'default' => 'City Hall, :place, Philippines'],
                'contact_hours' => ['label' => 'Opening hours', 'type' => 'text', 'default' => 'Mon-Fri 8:00 am - 5:00 pm'],
            ],
        ],
    ],

    'footer' => [
        'label' => 'Footer',
        'groups' => [
            'Logo' => [
                'footer_logo' => ['label' => 'Footer logo', 'type' => 'image', 'default' => 'images/logo-stacked.svg'],
            ],
            'Texts' => [
                'footer_touch_title' => ['label' => 'Title above the social links', 'type' => 'text', 'default' => 'Keep In Touch'],
                'footer_touch_text' => ['label' => 'Text above the social links', 'type' => 'textarea', 'default' => 'Follow us for advisories, events and updates.'],
                'footer_about_title' => ['label' => 'Title of the about column', 'type' => 'text', 'default' => 'About GOVPH'],
                'footer_about_text' => ['label' => 'Text of the about column', 'type' => 'textarea', 'default' => 'GOV.PH serves as the official online gateway to information and services of the Philippine Government. It is a comprehensive platform providing access to various government agencies, programs, and initiatives.'],
                'footer_links_title' => ['label' => 'Title above the government links', 'type' => 'text', 'default' => 'Government Links'],
                'footer_contact_title' => ['label' => 'Title above the contact details', 'type' => 'text', 'default' => 'Contact Us'],
            ],
        ],
    ],
];
