<?php

return [
    'base_url' => env('AI_BASE_URL', 'http://ai:8000'),
    'admin_email' => env('GLYGOLD_ADMIN_EMAIL', 'admin@glygold.local'),

    // Canonical facts: keep ONLY what is true today.
    'facts' => [
        'name' => 'GlyGold',
                'pricing_note' => 'If asked pricing, direct user to the Pricing page.',
        'details' => [
            'It generates a store codebase fast with a pack-driven architecture (not a locked monolith).',
            'Core areas include storefront, admin, checkout, orders, inventory, coupons, and payments.',
            'It is extensible: features are added via packs/modules.',
            'This assistant is for the GlyGold website only and cannot browse the web or access private data.',
        ],
        'limits' => [
            'Do not claim real customers, partnerships, company history, or certifications.',
            'Do not claim features not explicitly listed above.',
            'If asked pricing: refer user to the Pricing page or ask what budget/currency and suggest checking Pricing.',
        ],
    ],

    // Heuristic keywords for fast out-of-scope refusal
    'out_of_scope_keywords' => [
        'world cup', 'election', 'president', 'war', 'religion', 'doctor', 'medicine', 'diagnosis', 'hack', 'exploit',
        'malware', 'crack', 'bitcoin', 'celebrity', 'movie', 'witcher', 'wild hunt', 'football', 'nba', 'nfl',
    ],

    'packs' => [
        ['key' => 'logo_design', 'name' => 'Logo Design', 'price_note' => 'Ask admin for pricing', 'desc' => 'Professional logo and brand assets.'],
        ['key' => 'product_upload', 'name' => 'Product Upload', 'price_note' => 'Ask admin for pricing', 'desc' => 'We help upload and organize products.'],
        ['key' => 'seo_setup', 'name' => 'SEO Setup', 'price_note' => 'Ask admin for pricing', 'desc' => 'Basic on-page SEO + metadata setup.'],
        ['key' => 'email_setup', 'name' => 'Email Setup', 'price_note' => 'Ask admin for pricing', 'desc' => 'Business email + transactional email setup.'],
    ],

    'themes' => [
        ['key' => 'midnight', 'name' => 'Midnight', 'desc' => 'Dark premium theme (default direction).'],
        ['key' => 'beige', 'name' => 'Beige', 'desc' => 'Warm neutral storefront vibe.'],
        ['key' => 'slate', 'name' => 'Slate', 'desc' => 'Clean modern grey/blue palette.'],
        ['key' => 'obsidian', 'name' => 'Obsidian', 'desc' => 'High-contrast luxury dark theme.'],
    ],

    'faq' => [
        ['q' => 'What is GlyGold?', 'a' => 'GlyGold is a Laravel-first e-commerce scaffolding engine for generating modular stores quickly.'],
        ['q' => 'Do I get the source code?', 'a' => 'Yes-your store is delivered as a full Laravel codebase (pack-driven, extensible).'],
        ['q' => 'How do packs work?', 'a' => 'Packs add features/modules on top of the core store while keeping the codebase maintainable.'],
        ['q' => 'How do I start?', 'a' => 'Check Pricing, create an order, pay, then track progress on your dashboard.'],
        ['q' => 'Can the AI change my order or approve payments?', 'a' => 'No. The AI is read-only and cannot perform admin actions.'],
    ],
];

