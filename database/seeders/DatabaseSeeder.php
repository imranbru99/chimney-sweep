<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(828) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fluetrail.example'],
            [
                'name' => 'Reese Callahan',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tech@fluetrail.example'],
            [
                'name' => 'Sam Delgado',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'FlueTrail Chimney Care',
            'company_phone' => '(828) 555-0192',
            'company_email' => 'hello@fluetrail.example',
            'whatsapp' => '18285550192',
            'service_area' => 'Asheville & Blue Ridge, NC',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => '6" Stainless Flexible Liner', 'sku' => 'LNR-SS-6', 'category' => 'liner', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 180, 'unit' => 'foot'],
            ['name' => '8" Stainless Flexible Liner', 'sku' => 'LNR-SS-8', 'category' => 'liner', 'unit_cost' => 24, 'unit_price' => 56, 'stock_qty' => 120, 'unit' => 'foot'],
            ['name' => 'Insulated Liner Wrap', 'sku' => 'LNR-WRAP', 'category' => 'liner', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 200, 'unit' => 'foot'],
            ['name' => 'Stainless Rain Cap — Multi-Fit', 'sku' => 'CAP-SS-MF', 'category' => 'cap', 'unit_cost' => 55, 'unit_price' => 125, 'stock_qty' => 40, 'unit' => 'each'],
            ['name' => 'Animal Guard Mesh Kit', 'sku' => 'CAP-AG', 'category' => 'cap', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 55, 'unit' => 'each'],
            ['name' => 'Crown Seal Waterproof Mortar', 'sku' => 'MAS-CROWN', 'category' => 'masonry', 'unit_cost' => 28, 'unit_price' => 62, 'stock_qty' => 35, 'unit' => 'pail'],
            ['name' => 'Chimney Sweep Service', 'sku' => 'SVC-SWEEP', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 249, 'stock_qty' => 999, 'unit' => 'visit'],
            ['name' => 'Level 2 Camera Inspection', 'sku' => 'SVC-L2', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 295, 'stock_qty' => 999, 'unit' => 'visit'],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['sku' => $product['sku']],
                $product + ['description' => $product['name'].' for chimney sweep & repair jobs.', 'is_active' => true]
            );
        }

        $customers = collect([
            ['name' => 'Nora Whitfield', 'email' => 'nora@example.com', 'phone' => '(828) 555-2211', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '412 Montford Ave'],
            ['name' => 'Blue Ridge Cabins LLC', 'email' => 'ops@blueridgecabins.example', 'phone' => '(828) 555-7788', 'company' => 'Blue Ridge Cabins', 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '88 Ridgecrest Rd'],
            ['name' => 'Chris & Dana Keller', 'email' => 'keller@example.com', 'phone' => '(828) 555-0199', 'company' => null, 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28739', 'address' => '19 Laurel Park Dr'],
            ['name' => 'Peak View Realty', 'email' => 'inspections@peakview.example', 'phone' => '(828) 555-4410', 'company' => 'Peak View Realty', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28803', 'address' => '1200 Biltmore Ave'],
            ['name' => 'Ava Chen', 'email' => 'ava.chen@example.com', 'phone' => '(828) 555-6622', 'company' => null, 'city' => 'Weaverville', 'state' => 'NC', 'zip' => '28787', 'address' => '77 Maple Grove'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Annual sweep — Montford hearth', 'service_type' => 'sweep', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 249],
            ['customer' => 1, 'title' => 'Cabin cluster Level 2 inspections', 'service_type' => 'inspection', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 1860],
            ['customer' => 2, 'title' => '8" stainless reline — wood stove', 'service_type' => 'reline', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 4120],
            ['customer' => 3, 'title' => 'Pre-sale Level 2 — Biltmore Ave', 'service_type' => 'inspection', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 295, 'final_amount' => 295],
            ['customer' => 4, 'title' => 'Cap + crown rebuild', 'service_type' => 'cap', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 920, 'final_amount' => 920],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'FT-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for FlueTrail Chimney Care ERP.',
                    'created_at' => now()->subMonths(5 - ($i % 6))->addDays($i),
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-FT'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.07, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.07, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.07, 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Sweep — Whitfield Montford'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'sweep',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 30),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Level 2 — Blue Ridge Cabins'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'inspection',
                'starts_at' => now()->addDays(9)->setTime(8, 0),
                'ends_at' => now()->addDays(9)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Creosote stages every Blue Ridge homeowner should know',
                'excerpt' => 'How soft soot becomes glaze — and when a brush alone is not enough.',
                'cover' => 'https://images.unsplash.com/photo-1449844908441-8829872d2607?auto=format&fit=crop&w=1400&q=80',
                'body' => "Stage 1 creosote is soft and brushes away. Stage 2 flakes. Stage 3 glazes hard against the flue and can require chemical treatment or specialized tools.\n\nMountain winters and overnight smoldering burns accelerate buildup. If you smell a sharp tar odor or notice reduced draft, stop burning and schedule a FlueTrail inspection.",
            ],
            [
                'title' => 'Why Level 2 inspections matter before closing',
                'excerpt' => 'Camera scoping catches cracked tiles and blocked caps that a quick look cannot.',
                'cover' => 'https://images.unsplash.com/photo-1582268611958-dbbd5bb55eb9?auto=format&fit=crop&w=1400&q=80',
                'body' => "Real-estate deals across Buncombe County often need a Level 2 inspection with video documentation. We photograph flue joints, check clearances for inserts, and note flashing failures at the roof line.\n\nBuyers get a written report; sellers avoid surprise credits after walkthrough.",
            ],
            [
                'title' => 'Caps, crowns, and the rain that ruins stacks',
                'excerpt' => 'Water is the silent enemy of brick chimneys above the Asheville tree line.',
                'cover' => 'https://images.unsplash.com/photo-1518780664697-55e3abfb3887?auto=format&fit=crop&w=1400&q=80',
                'body' => "A missing rain cap invites nesting animals and freeze-thaw cracks. Crowns that shed water poorly let moisture into the flue tiles.\n\nWe fit stainless caps with animal guards and rebuild crowns with waterproof mortar so your next storm does not become a ceiling stain.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Smoke spilling into the room', 'body' => "1. Confirm the damper is fully open.\n2. Check for nesting or debris at the cap.\n3. Verify CO detectors and stop burning if odor persists.\n4. Schedule a camera inspection for liner damage or blockage."],
            ['category' => 'issues', 'title' => 'Water stains near the chimney chase', 'body' => "Inspect the rain cap, crown mortar, and roof flashing. Temporary tarp is fine for storms, but schedule masonry repair — water destroys clay tiles from the top down."],
            ['category' => 'guides', 'title' => 'How to prepare for a sweep visit', 'body' => "Clear the hearth area, move fragile items, secure pets, and note recent burning habits. If you have an insert, leave the key or door unlocked. We bring drop cloths and HEPA vacuums."],
            ['category' => 'guides', 'title' => 'Choosing a stainless liner size', 'body' => "Liner diameter follows the appliance outlet and manufacturer specs — not the old clay tile size alone. Oversized flues cool smoke too fast and invite creosote. We measure and quote before cutting."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create a Job/Project with flue count and quote.\n3. Schedule appointments for sweep/inspection.\n4. Convert completed jobs to invoices and record payments.\n5. Use AI Studio for blog drafts and troubleshooting.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Job running over liner footage', 'body' => "Confirm measured chase height vs quote. Account for offsets and tee fittings. Log additional feet on job notes, create a change-order invoice line, and update inventory stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
