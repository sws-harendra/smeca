<?php

namespace Database\Seeders;

use App\Models\Director;
use App\Models\Faq;
use App\Models\Milestone;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $directors = [
            [
                'name' => 'Sanjit Kumar',
                'title' => 'Director',
                'role' => 'Director & Strategic Operations',
                'focus' => 'Corporate Strategy, Market Expansion & Enterprise Leadership',
                'bio' => 'With visionary leadership, Sanjit Kumar directs SMECA’s overarching commercial trajectory, forging strategic alliances with retail chains, institutional buyers, and distributor networks across Bihar and beyond.',
                'initials' => 'SK',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Sonu Kumar',
                'title' => 'Director',
                'role' => 'Director & Supply Chain / OEM',
                'focus' => 'OEM Operations, Supply Chain & Logistics Management',
                'bio' => 'Sonu Kumar drives manufacturing excellence and modern supply chain infrastructure in Aurangabad and Gaya, ensuring streamlined third-party contract packaging and prompt fulfillment.',
                'initials' => 'SK',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Sarina Kumari',
                'title' => 'Director',
                'role' => 'Director & Product R&D',
                'focus' => 'Ayurvedic Formulations, Product Quality & Botanical Research',
                'bio' => 'Sarina Kumari spearheads SMECA’s herbal R&D wing, marrying centuries-old Indian Ayurvedic texts with certified dermatological laboratory protocols to guarantee safety and efficacy.',
                'initials' => 'SK',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Yogendra Das',
                'title' => 'Director',
                'role' => 'Director & Regulatory Governance',
                'focus' => 'Corporate Governance, Compliance & Stakeholder Relations',
                'bio' => 'Yogendra Das ensures meticulous statutory adherence, Ayush regulatory compliance, ethical corporate standards, and sustainable community empowerment in local Bihar districts.',
                'initials' => 'YD',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($directors as $director) {
            Director::firstOrCreate(
                ['name' => $director['name']],
                $director
            );
        }

        $testimonials = [
            [
                'name' => 'Dr. Ananya Sen',
                'designation' => 'Founder, Vedic Botanica D2C (Delhi)',
                'badge' => 'OEM Brand',
                'quote' => 'SMECA compounded and packaged our flagship Kumkumadi facial serum under private label. Their batch reproducibility, sterile cGMP filling, and active herbal stability exceeded our dermatological benchmarks. Exceptional turnkey partner.',
                'rating' => 5,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Rajesh Kumar Verma',
                'designation' => 'MD, Magadh Distribution (Bihar)',
                'badge' => 'Super Stockist',
                'quote' => 'Distributing SMECA\'s herbal haircare and Ayurvedic pain balms across Gaya, Aurangabad, and Patna has yielded phenomenal retail repeat demand. Prompt freight dispatch and clear wholesale trade margins make them a joy to work with.',
                'rating' => 5,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Pooja Mishra',
                'designation' => 'Skincare Enthusiast, Patna',
                'badge' => 'Verified Buyer',
                'quote' => 'The SMECA Skincare Box with the Kumkumadi Face Cream and Hydra Cleanser completely balanced my skin. Zero synthetic burning, pure botanical nourishment, and my skin feels deeply supple and glowing every morning.',
                'rating' => 5,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $item) {
            Testimonial::firstOrCreate(
                ['name' => $item['name']],
                $item
            );
        }

        $faqs = [
            [
                'question' => 'What product categories does SMECA Industry Private Limited formulate and manufacture?',
                'answer' => 'SMECA specializes in ethical personal care across six core verticals: Ayurvedic classical medicines (Kshirpak Tailams, herbal lepams), Advanced Skincare (Vitamin C serums, hydragels, moisturisers), Haircare (Bhringraj & Red Onion oils, sulfate-free cleansers), Natural Perfumes & Attars, and Wellness Balms. Custom compounds can also be formulated upon request.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'How does the dynamic Product Enquiry system work?',
                'answer' => 'Every product card on the website features an Enquire Now button. Clicking this automatically carries the product name and code into the inquiry modal, so you never need to re-type details. Once submitted, your inquiry is securely recorded in our Query Collection System, and our sales desk responds within 24 business hours.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Does SMECA offer Third-Party Manufacturing (OEM) and Private Labeling?',
                'answer' => 'Yes. We provide complete turnkey OEM solutions for beauty startups, established direct-to-consumer (D2C) brands, and institutional stockists. This covers raw herb sourcing, custom lab formulation compounding, cGMP sterile filling, stability testing, primary packaging, label compliance, and statutory AYUSH documentation, with flexible low minimum order quantities (MOQs).',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'Where are your manufacturing and operating hubs located in Bihar?',
                'answer' => 'Our registered corporate operations and primary formulation laboratories are centered in the Aurangabad and Gaya districts of Bihar, India. This strategic hub enables direct partnerships with regional herb farmers and solar drying yards while connecting directly to national rail and road freight corridors.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'How can retail pharmacies, beauty stores, or distributors partner with SMECA?',
                'answer' => 'We welcome regional stockists and distributor partners across Bihar and Northern India. We support our channel partners with competitive wholesale dealer margins, fast dispatch schedules, point-of-sale marketing collateral, and structured staff product training via our Contact Page.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'Are all SMECA formulations 100% safe, toxin-free, and cruelty-free?',
                'answer' => 'Absolutely. Every product batch is formulated without harmful parabens, phthalates, synthetic mineral oils, or prohibited harsh sulfates. We perform rigorous analytical tests for heavy metals, microbial safety, and pH compatibility, and never test on animals.',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::firstOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }

        $milestones = [
            [
                'year' => 'Founding Vision',
                'title' => 'Incorporation of SMECA Industry Private Limited',
                'description' => 'Established with a passionate pledge to manufacture pure, authentic herbal and wellness products in Bihar.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'year' => 'District Hubs',
                'title' => 'Aurangabad & Gaya Operational Footprint',
                'description' => 'Established direct distribution nodes and ethical sourcing agreements with local herbal growers in South Bihar.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'year' => 'B2B & OEM Launch',
                'title' => 'Contract Manufacturing & Private Labeling',
                'description' => 'Expanded capabilities to provide turnkey formulation and packaging services for emerging Indian beauty labels.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'year' => 'November 2026',
                'title' => 'Modern Dynamic Digital Ecosystem',
                'description' => 'Unveiling a unified digital gateway connecting consumers, retailers, and OEM partners nationwide.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($milestones as $milestone) {
            Milestone::firstOrCreate(
                ['title' => $milestone['title']],
                $milestone
            );
        }

        $settings = [
            'hero_title' => "SMECA Box for\nBeautiful Skin",
            'hero_subtitle' => 'A set of organic cosmetics and Ayurvedic formulations for everyday skin treatment.',
            'hero_price_label' => 'Buy a perfect skincare box for only',
            'hero_price_value' => '₹1,499.00',
            'hero_price_note' => '(Wholesale & OEM Available)',
            'hero_cta_text' => 'Order SMECA Box Now',
            'hero_location_badge' => 'Bihar Manufacturing • Aurangabad & Gaya',
            'company_description' => 'SMECA Industry Private Limited manufactures premium organic cosmetics, skincare treatments, and authentic Ayurvedic wellness formulations in Bihar (Aurangabad & Gaya).',
            'operating_region' => 'Bihar, India – Aurangabad & Gaya Districts',
            'contact_phone' => '+91 94700 00000 / +91 98765 43210',
            'contact_email' => 'contact@smecaindustry.com / oem@smecaindustry.com',
            'contact_hours' => 'Monday – Saturday: 9:30 AM to 6:30 PM IST',
            'aurangabad_address' => 'SMECA Industry Complex, GT Road Corridor, Aurangabad District, Bihar – 824101, India',
            'gaya_address' => 'Station Road Commercial Zone / Bodhgaya Link, Gaya District, Bihar – 823001, India',
            'footer_copyright' => '© 2026 SMECA Industry Private Limited. All Rights Reserved.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
