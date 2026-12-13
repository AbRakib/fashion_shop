<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Terms of service',
                'slug' => 'terms-of-service',
                'description' => 'Thank you for visiting Code Orbit International. If you have questions about placing an order, payment, or using this website, please get in touch with our team.',
            ],
            [
                'title' => 'Privacy policy',
                'slug' => 'privacy-policy',
                'description' => 'We collect information you provide when you create an account, make a purchase, subscribe to our newsletter, contact us, or participate in surveys and promotions. This may include your name, email, shipping address, payment information, and purchase history.',
            ],
            [
                'title' => 'Returns',
                'slug' => 'returns',
                'description' => 'Need help with a return? Please contact our team with your order details for information about the options available to you.',
            ],
            [
                'title' => 'Shipping',
                'slug' => 'shipping',
                'description' => 'Delivery options and charges are shown during checkout. For questions about an order or delivery, please contact our team.',
            ],
            [
                'title' => 'Cookies',
                'slug' => 'cookies',
                'description' => 'For questions about cookies and how this website handles your information, please contact us.',
            ],
            [
                'title' => 'Intellectual property',
                'slug' => 'intellectual-property',
                'description' => 'For questions about using content from this website, please contact our team.',
            ],
        ];

        foreach ($pages as $page) {
            DB::table('pages')->insertOrIgnore(array_merge($page, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
