<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'slug' => 'basic',
                'name' => 'Basic',
                'setup_fee_currency' => 'NGN',
                'setup_fee_amount' => 12000000,
                'delivery_days' => 2,
                'highlights' => [
                    'Fast setup, clean storefront + admin',
                    'Checkout + order tracking',
                    'Manual support + delivery',
                ],
                'features_included' => [
                    'Storefront (home, collections, product pages)',
                    'Admin dashboard (manage products, orders)',
                    'Products + categories',
                    'Cart + checkout flow',
                    'Orders + invoice tracking',
                    'Payments: bank transfer proof upload + Flutterwave support',
                    'Coupons + discount codes',
                    'Reviews (basic product reviews)',
                    'Basic SEO meta tags',
                ],
                'features_not_included' => [
                    'Advanced analytics dashboard',
                    'Custom API integrations',
                    'Complex automation / provisioning',
                    'Priority delivery + dedicated support',
                ],
                'theme_slots' => 1,
                'support_note' => 'Standard support during build + handover notes.',
                'monthly_amount' => 400,
                'monthly_currency' => 'USD',
                'features_json' => ['1 Store Setup', 'Core Integrations', 'Email Support'],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'premium',
                'name' => 'Premium',
                'setup_fee_currency' => 'NGN',
                'setup_fee_amount' => 25000000,
                'delivery_days' => 3,
                'highlights' => [
                    'Everything in Basic',
                    'Analytics + API layer',
                    'More themes + deeper customization',
                ],
                'features_included' => [
                    'Everything in Basic',
                    'Analytics dashboard (store performance overview)',
                    'API layer (integration-ready endpoints)',
                    'More customization (UI polish pass)',
                    'Enhanced checkout UX',
                ],
                'features_not_included' => [
                    'Enterprise integrations',
                    'Dedicated priority delivery lane',
                ],
                'theme_slots' => 2,
                'support_note' => 'Priority support during build + short post-delivery support window.',
                'monthly_amount' => 800,
                'monthly_currency' => 'USD',
                'features_json' => ['Advanced Storefront', 'Priority Support', 'Performance Reporting'],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'enterprise',
                'name' => 'Enterprise',
                'setup_fee_currency' => 'NGN',
                'setup_fee_amount' => 60000000,
                'delivery_days' => 5,
                'highlights' => [
                    'Everything in Premium',
                    'Advanced integrations',
                    'Priority delivery + dedicated support',
                ],
                'features_included' => [
                    'Everything in Premium',
                    'Advanced integrations (payment/provider/API)',
                    'Performance + security hardening pass',
                    'Priority build lane',
                    'Dedicated handover + documentation',
                ],
                'features_not_included' => [],
                'theme_slots' => 3,
                'support_note' => 'Dedicated support + priority delivery lane.',
                'monthly_amount' => 1100,
                'monthly_currency' => 'USD',
                'features_json' => ['Custom Architecture', 'Dedicated Manager', 'SLA Support'],
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::query()->updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
