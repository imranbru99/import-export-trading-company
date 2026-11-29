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
                'phone' => '(562) 555-0722',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@crossberth.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(562) 555-0722',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@crossberth.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(562) 555-0722',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crossberth Trading',
            'company_phone' => '(562) 555-0722',
            'company_email' => 'hello@crossberth.example',
            'whatsapp' => '15625550722',
            'service_area' => 'Long Beach, Los Angeles, Inland Empire & US coastal importers',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Landed-Cost Quote Package', 'sku' => 'IE-LCQ', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Customs Doc Pack', 'sku' => 'IE-DOC', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 375, 'stock_qty' => 999],
            ['name' => 'Ocean Booking Support', 'sku' => 'IE-OCN', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Sourcing Intro Block', 'sku' => 'IE-SRC', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Drayage Coordination Fee', 'sku' => 'IE-DRY', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Trade Finance Coord', 'sku' => 'IE-FIN', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 300, 'stock_qty' => 999],
            ['name' => 'Seal / Document Kit', 'sku' => 'SUP-SEAL', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Rush Exam Response', 'sku' => 'IE-RUSH', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 220, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena@example.com', 'phone' => '(562) 555-7301', 'company' => null, 'city' => 'Long Beach', 'state' => 'CA', 'zip' => '90802', 'address' => '300 Ocean Blvd'],
            ['name' => 'Marcus Wei', 'email' => 'marcus@pacificgoods.example', 'phone' => '(213) 555-7310', 'company' => 'Pacific Goods LLC', 'city' => 'Los Angeles', 'state' => 'CA', 'zip' => '90015', 'address' => '1200 S Figueroa'],
            ['name' => 'Aisha Khan', 'email' => 'ops@iebuyers.org', 'phone' => '(909) 555-7399', 'company' => 'IE Buyers Collective', 'city' => 'Ontario', 'state' => 'CA', 'zip' => '91761', 'address' => '4000 E Airport Dr'],
            ['name' => 'Tom Brennan', 'email' => 'tom.brennan@example.com', 'phone' => '(714) 555-7388', 'company' => null, 'city' => 'Irvine', 'state' => 'CA', 'zip' => '92614', 'address' => '200 Spectrum Center'],
            ['name' => 'Sofia Park', 'email' => 'sofia@harborbrands.example', 'phone' => '(562) 555-7377', 'company' => 'Harbor Brands Inc', 'city' => 'Long Beach', 'state' => 'CA', 'zip' => '90813', 'address' => '1500 Pier D'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Landed quote — Ortiz apparel lot', 'service_type' => 'landed', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 450],
            ['customer' => 1, 'title' => 'Ocean booking — Pacific Goods', 'service_type' => 'ocean', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 1040],
            ['customer' => 2, 'title' => 'Customs pack — IE Buyers', 'service_type' => 'customs', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 375],
            ['customer' => 3, 'title' => 'Last-mile handoff — Brennan', 'service_type' => 'handoff', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 125, 'final_amount' => 120],
            ['customer' => 4, 'title' => 'Finance coord — Harbor Brands', 'service_type' => 'finance', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 300, 'final_amount' => 300],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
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
                    'notes' => 'Seeded demo job for Crossberth ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Trade consult — Lena Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Doc review — Pacific Goods'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Landed Cost Before You Love the FOB',
                'excerpt' => 'Duties and drayage rewrite the margin.',
                'cover' => 'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Crossberth models fees on the offer so buyers do not discover surprises at the terminal.",
            ],
            [
                'title' => 'Customs Packets Need Version Control',
                'excerpt' => 'Email attachments are not a filing system.',
                'cover' => 'https://images.unsplash.com/photo-1578574577315-52ac1753fb67?auto=format&fit=crop&w=1200&q=80',
                'body' => "We keep commercial invoices and packing lists on the deal with change notes.",
            ],
            [
                'title' => 'Container Milestones Beat Phone Trees',
                'excerpt' => 'Sail, arrive, exam — one status board.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "Traders and ops see the same ETA instead of chasing different threads.",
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
            ['category' => 'issues', 'title' => 'Vessel delayed after booking', 'body' => "1. Update ETA on the deal.
2. Notify buyer and warehouse.
3. Rebook drayage.
4. Attach carrier notice."],
            ['category' => 'issues', 'title' => 'Customs exam hold', 'body' => "Upload exam notice, pause last-mile, and log exam fees on the invoice plan."],
            ['category' => 'guides', 'title' => 'First import deal checklist', 'body' => "1. HS code review.
2. Landed-cost quote.
3. Supplier MOQ.
4. Booking cutoff.
5. Doc pack."],
            ['category' => 'guides', 'title' => 'From quote to POD', 'body' => "Quote.
Book.
Sail.
Clear.
Dray.
POD.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add trade clients.
2. Create deal jobs.
3. Schedule consults.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: deals, inventory, invoices, scheduling.
Staff: milestone and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Docs missing before cutoff', 'body' => "Check deal attachments, request supplier redraw, and escalate before cutoff."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
