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
                'phone' => '(713) 555-0711',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@bondhavenbail.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-0711',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'intake@bondhavenbail.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-0711',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Bondhaven Bail Bonds',
            'company_phone' => '(713) 555-0711',
            'company_email' => 'hello@bondhavenbail.example',
            'whatsapp' => '17135550711',
            'service_area' => 'Houston, Pasadena, Sugar Land, The Woodlands & Harris County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Felony Bond Premium Assist', 'sku' => 'BB-FEL', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Misdemeanor Bond Intake', 'sku' => 'BB-MIS', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Collateral Processing Fee', 'sku' => 'BB-COL', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Court Reminder Package', 'sku' => 'BB-CRT', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 49, 'stock_qty' => 999],
            ['name' => 'Payment Plan Setup', 'sku' => 'BB-PAY', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 60, 'stock_qty' => 999],
            ['name' => 'Evidence Bag Kit', 'sku' => 'SUP-BAG', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Notary Session Credit', 'sku' => 'SUP-NOT', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 25, 'stock_qty' => 80],
            ['name' => 'Immigration Docs Assist', 'sku' => 'BB-IMM', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 180, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vasquez', 'email' => 'elena.v@example.com', 'phone' => '(713) 555-8101', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77002', 'address' => '900 Texas Ave'],
            ['name' => 'Marcus Trent', 'email' => 'marcus@trentsafety.example', 'phone' => '(713) 555-8110', 'company' => 'Trent Safety LLC', 'city' => 'Pasadena', 'state' => 'TX', 'zip' => '77506', 'address' => '400 Richey St'],
            ['name' => 'Sofia Kim', 'email' => 'sofia.kim@example.com', 'phone' => '(713) 555-8199', 'company' => null, 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77478', 'address' => '2200 Town Center Blvd'],
            ['name' => 'Jonah Reyes', 'email' => 'jonah@woodlandsops.example', 'phone' => '(713) 555-8188', 'company' => 'Woodlands Ops', 'city' => 'The Woodlands', 'state' => 'TX', 'zip' => '77380', 'address' => '1001 Lake Robbins Dr'],
            ['name' => 'Ava Brooks', 'email' => 'ava.brooks@example.com', 'phone' => '(713) 555-8177', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77007', 'address' => '1800 Shepherd Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Misdemeanor bond — Vasquez', 'service_type' => 'misdemeanor', 'status' => 'scheduled', 'sq_ft' => 5000, 'quoted_amount' => 500],
            ['customer' => 1, 'title' => 'Felony bond — Trent Safety employee', 'service_type' => 'felony', 'status' => 'in_progress', 'sq_ft' => 25000, 'quoted_amount' => 2500],
            ['customer' => 2, 'title' => 'Collateral intake — Kim vehicle title', 'service_type' => 'collateral', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 75],
            ['customer' => 3, 'title' => 'Court check-in — Reyes', 'service_type' => 'court', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 49, 'final_amount' => 49],
            ['customer' => 4, 'title' => 'Payment plan bond — Brooks', 'service_type' => 'payment', 'status' => 'invoiced', 'sq_ft' => 10000, 'quoted_amount' => 1000, 'final_amount' => 1000],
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
                    'notes' => 'Seeded demo job for Bondhaven ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Jail intake — Elena Vasquez'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Collateral photo — Sofia Kim'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'collateral',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a Bail Premium Actually Covers',
                'excerpt' => 'Premiums are fees, not deposits you get back.',
                'cover' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bondhaven explains non-refundable premiums vs. collateral that returns when the case closes cleanly.",
            ],
            [
                'title' => 'Collateral Checklists That Survive Midnight Intake',
                'excerpt' => 'Photos and titles before signatures.',
                'cover' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1200&q=80',
                'body' => "We photograph property, log storage, and write return conditions on the case file.",
            ],
            [
                'title' => 'Court Dates Belong on the Bond Record',
                'excerpt' => 'Reminders prevent forfeitures.',
                'cover' => 'https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=1200&q=80',
                'body' => "Check-in calls and appearance notes live beside premium invoices so nothing is tribal knowledge.",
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
            ['category' => 'issues', 'title' => 'Cannot reach family for co-signer', 'body' => "1. Verify alternate contacts.
2. Offer video co-sign if allowed.
3. Document attempts.
4. Pause posting until requirements met."],
            ['category' => 'issues', 'title' => 'Collateral value disputed at intake', 'body' => "Photograph items under office lights, note serials, and escalate to manager before accepting."],
            ['category' => 'guides', 'title' => 'Documents to bring for a Houston bond', 'body' => "1. Photo ID.
2. Case / booking number.
3. Co-signer ID.
4. Collateral titles if used."],
            ['category' => 'guides', 'title' => 'From jail call to release window', 'body' => "Intake.
Premium quote.
Collateral if needed.
Post bond.
Release ETA.
Court reminder.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create bond cases.
3. Schedule intakes.
4. Track collateral inventory.
5. Invoice premiums.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: intake updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Court reminder shows wrong date', 'body' => "Open the bond case, correct appearance fields, resave appointment, and re-send reminder."],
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
