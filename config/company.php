<?php

return [
    'name' => env('COMPANY_NAME', 'Vnexova Technologies'),
    'short_name' => 'VNEXOVA',
    'tagline' => 'Building modern technology platforms that move ideas forward.',
    'subtagline' => 'Vnexova Technologies is a multi-service technology company creating digital products, scalable platforms, and focused ventures—designed with clarity, reliability, and long-term vision.',
    'domain' => env('COMPANY_DOMAIN', 'vnexovatechnologies.com'),
    'email' => env('COMPANY_EMAIL', 'contact@vnexovatechnologies.com'),
    'phone' => env('COMPANY_PHONE', ''),
    'location' => env('COMPANY_LOCATION', 'United States · Serving Globally'),
    'hours' => 'Mon – Fri, 9:00 AM – 6:00 PM EST',
    'response_window' => 'Within 1 business day',

    'socials' => [
        'linkedin' => env('COMPANY_LINKEDIN', ''),
        'github' => env('COMPANY_GITHUB', ''),
        'x' => env('COMPANY_X', ''),
    ],

    'pillars' => [
        [
            'index' => '01',
            'title' => 'Multi-Service Vision',
            'description' => 'We unite digital product development, platform strategy, and operational systems to support diverse business needs under one roof.',
        ],
        [
            'index' => '02',
            'title' => 'Structured Execution',
            'description' => 'Every initiative starts with clear objectives, thoughtful architecture, and measurable quality—eliminating unnecessary complexity.',
        ],
        [
            'index' => '03',
            'title' => 'Independent Ventures',
            'description' => 'Dedicated projects like Elite and eline.ind operate with focused scope while sharing Vnexova’s core standards of trust and craft.',
        ],
        [
            'index' => '04',
            'title' => 'Long-Term Reliability',
            'description' => 'We build for durability beyond launch day, prioritizing security, usability, and smooth evolution as businesses grow.',
        ],
    ],

    'capabilities' => [
        [
            'index' => '01',
            'slug' => 'digital-products',
            'title' => 'Digital Product Engineering',
            'summary' => 'Custom web platforms, business portals, and scalable digital applications engineered to deliver dependable, seamless experiences.',
            'deliverables' => [
                'Custom web platforms & applications',
                'Corporate & informative websites',
                'Customer & partner portals',
                'Content & workflow management',
            ],
            'ideal_for' => 'Organizations building new digital products or replacing outdated manual workflows.',
            'icon' => 'layers',
        ],
        [
            'index' => '02',
            'slug' => 'platform-systems',
            'title' => 'Platform & Cloud Systems',
            'summary' => 'Connected backend architecture, API integrations, structured data foundations, and automated processes that scale cleanly.',
            'deliverables' => [
                'Backend & API architecture',
                'Third-party service integrations',
                'Database & workflow automation',
                'Cloud readiness & reliability',
            ],
            'ideal_for' => 'Multi-service platforms needing reliable communication across web, mobile, and operations.',
            'icon' => 'grid',
        ],
        [
            'index' => '03',
            'slug' => 'strategy-design',
            'title' => 'Product Strategy & Design',
            'summary' => 'Clear brand positioning, responsive interface systems, and calm editorial experiences that turn complex offerings into effortless journeys.',
            'deliverables' => [
                'Information architecture & UX',
                'Brand-aligned visual systems',
                'Mobile-first responsive design',
                'Accessibility & clarity reviews',
            ],
            'ideal_for' => 'Companies seeking a sharp, credible digital presence across every screen.',
            'icon' => 'compass',
        ],
        [
            'index' => '04',
            'slug' => 'multi-service-solutions',
            'title' => 'Business & Service Solutions',
            'summary' => 'End-to-end digital structures for service catalogs, customer inquiries, operational coordination, and scalable multi-service ventures.',
            'deliverables' => [
                'Multi-service platform foundations',
                'Inquiry & onboarding pipelines',
                'Service catalog & discovery flows',
                'Operational dashboards & reporting',
            ],
            'ideal_for' => 'Growing businesses launching multi-service ecosystems or digital-first offerings.',
            'icon' => 'cube',
        ],
        [
            'index' => '05',
            'slug' => 'security-quality',
            'title' => 'Security, Quality & Performance',
            'summary' => 'Disciplined protection of user trust through thorough testing, speed optimization, data hygiene, and dependable production practices.',
            'deliverables' => [
                'Security & data protection checks',
                'Quality assurance & verification',
                'Speed & reliability optimization',
                'Backup & continuity planning',
            ],
            'ideal_for' => 'Teams where uptime, data integrity, and smooth customer experience matter most.',
            'icon' => 'shield',
        ],
        [
            'index' => '06',
            'slug' => 'venture-advisory',
            'title' => 'Venture Building & Advisory',
            'summary' => 'Guided technical direction from initial concept to launch, helping new initiatives establish clear scope, identity, and room to scale.',
            'deliverables' => [
                'Concept scoping & roadmapping',
                'Technology & architecture guidance',
                'System audits & modernization',
                'Ongoing strategic partnership',
            ],
            'ideal_for' => 'Founders and leaders turning ambitious ideas into focused, sustainable platforms.',
            'icon' => 'terminal',
        ],
    ],

    'elite_project' => [
        'name' => 'Elite',
        'label' => 'FLAGSHIP PROJECT · INFORMATIVE OVERVIEW',
        'status' => 'Flagship Initiative',
        'headline' => 'Elite — our flagship multi-service digital platform initiative.',
        'summary' => 'Elite is a dedicated project under Vnexova Technologies designed to deliver a cohesive, modern multi-service experience. This corporate website serves as an informative window into what Elite stands for, the capabilities behind it, and how it connects to our broader company vision.',
        'details' => 'Rather than merging operational workflows into our main informative website, Project Elite runs on its own focused roadmap and platform—keeping our company presentation clean and effortless to explore while giving Elite room to grow.',
        'url' => env('ELITE_PROJECT_URL', ''),
        'modules' => [
            [
                'index' => '01',
                'title' => 'Unified Service Experience',
                'description' => 'Brings structured digital offerings, clear discovery, and streamlined customer journeys together inside one cohesive experience.',
            ],
            [
                'index' => '02',
                'title' => 'Modular & Scalable Core',
                'description' => 'Designed so new services, integrations, and operational workflows can be introduced cleanly without disrupting existing users.',
            ],
            [
                'index' => '03',
                'title' => 'Reliability & Trust',
                'description' => 'Grounded in disciplined security practices, responsive performance, and transparent communication at every step.',
            ],
            [
                'index' => '04',
                'title' => 'Dedicated Platform Roadmap',
                'description' => 'Evolves independently from the Vnexova informative website so product features and updates stay sharp and purpose-driven.',
            ],
        ],
        'highlights' => [
            'Developed and guided by Vnexova Technologies',
            'Designed as a versatile multi-service digital platform',
            'Operated separately from this informative company website',
        ],
    ],

    'ventures' => [
        [
            'index' => '01',
            'slug' => 'vnexova-corporate',
            'name' => 'Vnexova Corporate Site',
            'label' => 'MAIN COMPANY WEBSITE · ACTIVE',
            'status' => 'Live Hub',
            'summary' => 'The authoritative informative website for Vnexova Technologies—introducing what our company does, showcasing Project Elite, highlighting eline.ind, and offering a direct channel to reach our team.',
            'details' => 'Strictly focused on corporate clarity, standards, and communication.',
            'url' => '',
            'highlights' => [
                'Clear overview of company capabilities and values',
                'Informative showcase for flagship project Elite',
                'Central inquiry channel for clients and partners',
            ],
            'featured' => false,
        ],
        [
            'index' => '02',
            'slug' => 'eline-ind',
            'name' => 'eline.ind',
            'label' => 'COMPANION VENTURE · SECOND PROJECT',
            'status' => 'Separate Project',
            'summary' => 'Our independent second project within the Vnexova Technologies ecosystem. Built with its own dedicated platform, domain identity, and roadmap—kept cleanly separate from this main company website.',
            'details' => 'Dedicated initiative operating alongside Vnexova Technologies and Project Elite.',
            'url' => env('ELINE_PROJECT_URL', ''),
            'highlights' => [
                'Independent product scope and deployment',
                'Dedicated identity within the Vnexova ecosystem',
                'Guided by the same standards of quality and clarity',
            ],
            'featured' => false,
        ],
    ],

    'process' => [
        [
            'step' => '01',
            'title' => 'Discovery & Vision',
            'summary' => 'We align on business goals, audience expectations, service structure, and priorities so every decision has a clear purpose from day one.',
            'outputs' => ['Clear objectives', 'Scope alignment', 'Priority roadmap'],
        ],
        [
            'step' => '02',
            'title' => 'Strategy & Design',
            'summary' => 'Information architecture, visual identity, and user journeys are shaped carefully to balance clarity, authority, and everyday usability.',
            'outputs' => ['Solution blueprint', 'Visual direction', 'Responsive layouts'],
        ],
        [
            'step' => '03',
            'title' => 'Build & Verification',
            'summary' => 'Structured engineering brings the platform to life with thorough quality checks, security safeguards, and smooth performance across devices.',
            'outputs' => ['Production platform', 'Quality checks', 'Security review'],
        ],
        [
            'step' => '04',
            'title' => 'Launch & Stewardship',
            'summary' => 'Thoughtful rollout, clear documentation, and long-term guidance ensure every platform continues delivering value as needs evolve.',
            'outputs' => ['Smooth launch', 'Clear documentation', 'Ongoing support'],
        ],
    ],

    'standards' => [
        [
            'tag' => 'Clarity',
            'title' => 'Clarity by Design',
            'description' => 'Straightforward structure, calm visual hierarchy, and plain-language communication that respects every visitor’s time.',
        ],
        [
            'tag' => 'Protection',
            'title' => 'Security & Trust',
            'description' => 'Strong safeguards, validated interactions, and responsible handling of inquiry data built into the foundation.',
        ],
        [
            'tag' => 'Speed',
            'title' => 'Consistent Performance',
            'description' => 'Fast, responsive experiences engineered to feel effortless across desktop, tablet, and mobile networks.',
        ],
        [
            'tag' => 'Stewardship',
            'title' => 'Accountable Partnership',
            'description' => 'Honest expectations, structured updates, and long-term thinking focused on durable outcomes over quick shortcuts.',
        ],
    ],

    'stack' => [
        ['category' => 'Product & Platforms', 'items' => 'Web Applications · Service Portals · Corporate Hubs · Custom Software'],
        ['category' => 'Systems & Data', 'items' => 'Backend Architecture · API Integrations · Automation · Data Modeling'],
        ['category' => 'Experience & Design', 'items' => 'Brand Direction · UI/UX Systems · Responsive Design · Accessibility'],
        ['category' => 'Operations & Quality', 'items' => 'Security Hygiene · Testing Discipline · Reliability · Long-Term Support'],
    ],

    'faqs' => [
        [
            'question' => 'What does Vnexova Technologies do?',
            'answer' => 'Vnexova Technologies is a multi-service technology company focused on digital product engineering, platform architecture, design, business solutions, and independent technology ventures. This website is our central informative hub explaining what we do and how we work.',
        ],
        [
            'question' => 'What is the Elite project?',
            'answer' => 'Elite is our flagship project initiative—a versatile, multi-service digital platform built to operate independently from this corporate website. Here on Vnexova Technologies, we present an informative overview of Elite’s direction, core capabilities, and role within our company.',
        ],
        [
            'question' => 'How is eline.ind connected to Vnexova Technologies?',
            'answer' => 'eline.ind is our second companion project within the Vnexova ecosystem. It lives on its own separate platform with its own focused scope and roadmap, allowing our main company website to remain clean and informative.',
        ],
        [
            'question' => 'Is this website an informative site or an operational portal?',
            'answer' => 'This website is strictly informative. It introduces Vnexova Technologies, explains our services and standards, presents informative overviews of Project Elite and eline.ind, and provides a direct inquiry form for connecting with our team.',
        ],
        [
            'question' => 'Who can partner or work with Vnexova Technologies?',
            'answer' => 'We welcome inquiries from businesses, founders, organizations, and collaborators looking to discuss new digital platforms, multi-service solutions, partnerships, or our ecosystem initiatives.',
        ],
        [
            'question' => 'How can I ask about Project Elite, eline.ind, or a new collaboration?',
            'answer' => 'Use the inquiry form at the bottom of the homepage or visit our Contact page. Choose the topic closest to your inquiry, share a brief overview, and our team will respond within 1 business day.',
        ],
    ],

    'values' => [
        [
            'index' => '01',
            'title' => 'Clarity Over Complexity',
            'description' => 'Great technology removes friction. We favor clear structure, purposeful design, and direct solutions over unnecessary noise.',
        ],
        [
            'index' => '02',
            'title' => 'Craft in Every Detail',
            'description' => 'Thoughtful typography, responsive precision, reliable systems, and careful verification come together to build lasting trust.',
        ],
        [
            'index' => '03',
            'title' => 'Focused Separation',
            'description' => 'Every venture deserves its own space. Keeping our informative corporate site distinct from Project Elite and eline.ind lets each excel.',
        ],
        [
            'index' => '04',
            'title' => 'Long-Term Partnership',
            'description' => 'We think beyond launch day—building durable foundations that support growth, stability, and evolving business goals.',
        ],
    ],

    'inquiry_topics' => [
        'general' => 'General Company Inquiry',
        'elite' => 'Project Elite Inquiry',
        'eline' => 'eline.ind Venture Inquiry',
        'project' => 'New Project / Multi-Service Solution',
        'partnership' => 'Partnership / Collaboration',
    ],
];
