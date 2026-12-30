<?php

return [
    'name' => env('COMPANY_NAME', 'Vnexova Technologies'),
    'short_name' => 'VNEXOVA',
    'tagline' => 'Engineering digital foundations built to endure.',
    'subtagline' => 'An independent technology company focused on dependable web software, scalable system architecture, thoughtful product design, and long-term digital ventures.',
    'domain' => env('COMPANY_DOMAIN', 'vnexovatechnologies.com'),
    'email' => env('COMPANY_EMAIL', 'contact@vnexovatechnologies.com'),
    'phone' => env('COMPANY_PHONE', ''),
    'location' => env('COMPANY_LOCATION', 'India · Serving Globally'),
    'hours' => 'Mon – Sat, 10:00 AM – 6:30 PM IST',
    'response_window' => 'Within 1 business day',

    'socials' => [
        // Add live profile URLs when ready; empty items are hidden automatically in the UI.
        'linkedin' => env('COMPANY_LINKEDIN', ''),
        'github' => env('COMPANY_GITHUB', ''),
        'x' => env('COMPANY_X', ''),
    ],

    'pillars' => [
        [
            'index' => '01',
            'title' => 'Architecture First',
            'description' => 'We design data models, boundaries, and operational flows before writing interface code so systems stay clean as requirements evolve.',
        ],
        [
            'index' => '02',
            'title' => 'Zero-Bloat Delivery',
            'description' => 'Every dependency, view, and endpoint earns its place. Faster loads, simpler hosting, lower maintenance burden.',
        ],
        [
            'index' => '03',
            'title' => 'Direct Ownership',
            'description' => 'Clear accountability from scoping through deployment, backed by structured documentation and readable codebases.',
        ],
        [
            'index' => '04',
            'title' => 'Built for Longevity',
            'description' => 'Security hygiene, automated tests, and maintainable conventions ensure your platform remains dependable long after launch.',
        ],
    ],

    'capabilities' => [
        [
            'index' => '01',
            'slug' => 'web-engineering',
            'title' => 'Web & Platform Engineering',
            'summary' => 'Custom PHP and Laravel web applications, corporate sites, internal portals, and operational dashboards engineered for clarity and speed.',
            'deliverables' => [
                'Custom Laravel applications',
                'Informative corporate websites',
                'Admin panels & internal workflows',
                'Database-driven content systems',
            ],
            'ideal_for' => 'Organizations needing a fast, maintainable web foundation without unnecessary frontend complexity.',
            'icon' => 'layers',
        ],
        [
            'index' => '02',
            'slug' => 'backend-architecture',
            'title' => 'APIs & System Architecture',
            'summary' => 'Structured backend services, RESTful APIs, third-party integrations, and resilient queue/job pipelines designed around clean domain boundaries.',
            'deliverables' => [
                'REST API design & versioning',
                'Schema modeling & query tuning',
                'Payment & notification integrations',
                'Background jobs & scheduling',
            ],
            'ideal_for' => 'Products connecting web clients, mobile apps, partner tools, and external business services.',
            'icon' => 'grid',
        ],
        [
            'index' => '03',
            'slug' => 'product-design',
            'title' => 'Product & Interface Design',
            'summary' => 'Editorial-grade web design, accessible component systems, and responsive layouts that communicate authority and make complex topics effortless to read.',
            'deliverables' => [
                'Visual identity & web direction',
                'Responsive UI architecture',
                'Design tokens & component libraries',
                'Accessibility & readability audits',
            ],
            'ideal_for' => 'Brands that want an unmistakable, calm, modern digital presence across desktop and mobile.',
            'icon' => 'compass',
        ],
        [
            'index' => '04',
            'slug' => 'digital-commerce',
            'title' => 'Commerce & Service Portals',
            'summary' => 'Structured catalog platforms, order pipelines, customer portals, and business-ready operational backends crafted for real-world reliability.',
            'deliverables' => [
                'Product & service catalog systems',
                'Lead & inquiry management flows',
                'Order & fulfillment foundations',
                'Performance-tuned storefront pages',
            ],
            'ideal_for' => 'Growing businesses launching digital offerings or modernizing manual customer operations.',
            'icon' => 'cube',
        ],
        [
            'index' => '05',
            'slug' => 'cloud-reliability',
            'title' => 'Deployment & Reliability',
            'summary' => 'Clean server environments, HTTPS hardening, automated backups, log hygiene, and predictable deployment checklists for production confidence.',
            'deliverables' => [
                'Linux & cloud server provisioning',
                'SSL, security headers & env hygiene',
                'Backup & recovery workflows',
                'Uptime & error monitoring setup',
            ],
            'ideal_for' => 'Teams seeking calm, predictable production operations without fragile manual deployments.',
            'icon' => 'shield',
        ],
        [
            'index' => '06',
            'slug' => 'advisory-stewardship',
            'title' => 'Advisory & Long-Term Support',
            'summary' => 'Thoughtful architecture reviews, codebase audits, version upgrades, and dependable ongoing engineering stewardship after launch.',
            'deliverables' => [
                'Codebase & security reviews',
                'Laravel & PHP version upgrades',
                'Performance diagnostics',
                'Ongoing maintenance partnerships',
            ],
            'ideal_for' => 'Companies looking for a trusted technical partner to keep existing systems healthy and modern.',
            'icon' => 'terminal',
        ],
    ],

    'ventures' => [
        [
            'index' => '01',
            'slug' => 'eline-ind',
            'name' => 'eline.ind',
            'label' => 'COMPANION VENTURE · SEPARATE PROJECT',
            'status' => 'Separate Platform',
            'summary' => 'Our dedicated second project built independently from this corporate website. While Vnexova Technologies serves as the parent informative hub, eline.ind runs on its own dedicated platform, scope, and roadmap.',
            'details' => 'Keeping eline.ind decoupled from the main company website ensures both properties stay sharp, focused, and easy to evolve independently—this site focuses strictly on corporate clarity, standards, and communication.',
            'url' => env('ELINE_PROJECT_URL', ''),
            'highlights' => [
                'Independent architecture & deployment lifecycle',
                'Dedicated product roadmap separate from corporate site',
                'Backed by Vnexova engineering principles',
            ],
            'featured' => true,
        ],
        [
            'index' => '02',
            'slug' => 'vnexova-web',
            'name' => 'Vnexova Corporate Hub',
            'label' => 'MAIN COMPANY SITE · ACTIVE',
            'status' => 'Live Hub',
            'summary' => 'The authoritative informative website for Vnexova Technologies—presenting who we are, how we build, our capabilities, our ecosystem, and direct channels to connect.',
            'details' => 'Crafted intentionally as a pure PHP/Laravel application with zero frontend bundler overhead for fast response times, straightforward maintenance, and crisp editorial presentation.',
            'url' => '',
            'highlights' => [
                'Pure PHP 8.4 & Laravel architecture',
                'Informative, fast, and accessibility-minded',
                'Central directory for company inquiries',
            ],
            'featured' => false,
        ],
        [
            'index' => '03',
            'slug' => 'upcoming-initiatives',
            'name' => 'Upcoming Initiatives',
            'label' => 'R&D & EXPLORATION · FUTURE',
            'status' => 'In Exploration',
            'summary' => 'New internal tools, focused digital products, and engineering initiatives evaluated quietly before earning a dedicated platform and public announcement.',
            'details' => 'We favor fewer, well-executed platforms over rushed launches. Future announcements will appear here once ready for public release.',
            'url' => '',
            'highlights' => [
                'Problem-first validation before build',
                'Modular separation per initiative',
                'Built for real operational longevity',
            ],
            'featured' => false,
        ],
    ],

    'process' => [
        [
            'step' => '01',
            'title' => 'Discovery & Alignment',
            'summary' => 'We clarify goals, audience, technical constraints, and boundaries upfront so everyone shares a crisp picture of what success looks like.',
            'outputs' => ['Objective brief', 'Scope & sitemap', 'Technical constraints'],
        ],
        [
            'step' => '02',
            'title' => 'Architecture & Design',
            'summary' => 'Structure, data modeling, visual hierarchy, and page rhythm are mapped deliberately before production engineering begins.',
            'outputs' => ['System blueprint', 'Visual direction', 'Responsive layouts'],
        ],
        [
            'step' => '03',
            'title' => 'Engineering & Verification',
            'summary' => 'Clean, modular Laravel implementation with validation, security hygiene, accessibility checks, and automated feature testing.',
            'outputs' => ['Clean PHP codebase', 'Automated tests', 'QA walkthrough'],
        ],
        [
            'step' => '04',
            'title' => 'Launch & Stewardship',
            'summary' => 'Measured deployment, clear handoff documentation, and optional long-term maintenance to keep everything dependable over time.',
            'outputs' => ['Deployment checklist', 'Owner documentation', 'Ongoing support path'],
        ],
    ],

    'standards' => [
        [
            'title' => 'Clean, Idiomatic Code',
            'description' => 'Predictable Laravel conventions, typed PHP methods, clear separation of config, logic, and templates.',
        ],
        [
            'title' => 'Security by Default',
            'description' => 'CSRF protection, strict server-side validation, rate limiting, safe output escaping, and minimal attack surface.',
        ],
        [
            'title' => 'Performance Discipline',
            'description' => 'Server-rendered Blade HTML, lightweight assets, zero unnecessary JS frameworks, and crisp first-paint speeds.',
        ],
        [
            'title' => 'Honest Communication',
            'description' => 'Clear scope boundaries, plain-language documentation, and no inflated promises or vague technical jargon.',
        ],
    ],

    'stack' => [
        ['category' => 'Backend', 'items' => 'PHP 8.4 · Laravel · REST APIs · Queues & Jobs'],
        ['category' => 'Data', 'items' => 'MySQL · PostgreSQL · SQLite · Schema Design'],
        ['category' => 'Interface', 'items' => 'Semantic HTML5 · Modern CSS · Blade · Progressive JS'],
        ['category' => 'Operations', 'items' => 'Linux · Nginx · HTTPS/TLS · Git · Automated Tests'],
    ],

    'faqs' => [
        [
            'question' => 'What is Vnexova Technologies?',
            'answer' => 'Vnexova Technologies is an independent technology company focused on dependable web engineering, backend architecture, refined digital design, and long-term software initiatives. This website serves as our main informative corporate home.',
        ],
        [
            'question' => 'How is eline.ind related to this website?',
            'answer' => 'eline.ind is our separate companion project and venture. Rather than combining everything into one crowded site, this repository stays strictly focused as the clean informative company website for Vnexova Technologies, while eline.ind operates on its own dedicated platform and roadmap.',
        ],
        [
            'question' => 'Is this website an operational platform or an informative company hub?',
            'answer' => 'This website is strictly an informative corporate site. It presents our company overview, capabilities, engineering process, ecosystem ventures (including eline.ind), standards, and a direct inquiry form for reaching our team.',
        ],
        [
            'question' => 'How can I get in touch for projects, partnerships, or inquiries?',
            'answer' => 'Use the inquiry form on this page or visit the dedicated Contact page. Select the topic closest to your message—general inquiry, new project, eline.ind venture, or partnership—and share a brief overview.',
        ],
        [
            'question' => 'Why is this corporate site built with pure PHP and Laravel?',
            'answer' => 'Keeping the corporate website pure PHP/Laravel without heavy frontend build pipelines reduces complexity, speeds up page delivery, strengthens reliability, and makes long-term updates straightforward.',
        ],
        [
            'question' => 'Can company details and eline.ind links be updated easily later?',
            'answer' => 'Yes. Core company metadata, contact details, capabilities, ventures (including the live URL for eline.ind once ready), FAQs, and process steps are centralized in a single configuration file (config/company.php).',
        ],
    ],

    'values' => [
        [
            'index' => '01',
            'title' => 'Clarity Over Complexity',
            'description' => 'Good technology removes friction. We favor direct solutions, calm interfaces, and straightforward systems over trend-driven complexity.',
        ],
        [
            'index' => '02',
            'title' => 'Craft in the Details',
            'description' => 'From typographic spacing and semantic markup to database constraints and validation messages, quiet rigor compounds into lasting quality.',
        ],
        [
            'index' => '03',
            'title' => 'Separation of Concerns',
            'description' => 'Distinct initiatives deserve distinct homes. Keeping our corporate site separate from eline.ind lets each evolve with total focus.',
        ],
        [
            'index' => '04',
            'title' => 'Long-Term Stewardship',
            'description' => 'We think past launch day—prioritizing maintainability, readable structure, and reliable operations over short-term shortcuts.',
        ],
    ],

    'inquiry_topics' => [
        'general' => 'General Inquiry',
        'project' => 'New Web / Platform Project',
        'eline' => 'eline.ind Venture Inquiry',
        'partnership' => 'Partnership / Collaboration',
        'support' => 'Technical Advisory / Support',
    ],
];
