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
                'phone' => '(602) 555-0522',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@milemarkmotors.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0522',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'sales@milemarkmotors.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0522',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Milemark Motors',
            'company_phone' => '(602) 555-0522',
            'company_email' => 'hello@milemarkmotors.example',
            'whatsapp' => '16025550522',
            'service_area' => 'Phoenix, Scottsdale, Tempe, Mesa & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Lot Inspection Package', 'sku' => 'AU-INSP', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 199, 'stock_qty' => 999],
            ['name' => 'Recon Labor Day', 'sku' => 'AU-RECON', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Detail Package', 'sku' => 'AU-DETL', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 149, 'stock_qty' => 999],
            ['name' => 'Oil Filter Kit', 'sku' => 'SUP-OIL', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 90],
            ['name' => 'Cabin Filter Pack', 'sku' => 'SUP-CAB', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 70],
            ['name' => 'Floor Mat Set Credit', 'sku' => 'SUP-MAT', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Finance Desk Session', 'sku' => 'AU-FIN', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Delivery Prep Hour', 'sku' => 'AU-DEL', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Hale', 'email' => 'jordan@example.com', 'phone' => '(602) 555-6201', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '2400 E Camelback'],
            ['name' => 'Priya Dent', 'email' => 'priya@sonoranfleet.example', 'phone' => '(602) 555-6210', 'company' => 'Sonoran Fleet Co', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '100 Mill Ave'],
            ['name' => 'Chris Ortega', 'email' => 'ops@eastvalleyrides.org', 'phone' => '(602) 555-6299', 'company' => 'East Valley Rides', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '200 N Centennial'],
            ['name' => 'Avery Knox', 'email' => 'avery.knox@example.com', 'phone' => '(602) 555-6288', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7001 E Main St'],
            ['name' => 'Mina Brooks', 'email' => 'mina@desertloop.example', 'phone' => '(602) 555-6277', 'company' => 'Desert Loop Logistics', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85034', 'address' => '3400 E Sky Harbor'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Sale — 2019 SUV Hale', 'service_type' => 'retail', 'status' => 'scheduled', 'sq_ft' => 42000, 'quoted_amount' => 18900],
            ['customer' => 1, 'title' => 'Trade appraisal — Sonoran Fleet van', 'service_type' => 'trade', 'status' => 'in_progress', 'sq_ft' => 88000, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Recon package — East Valley sedan', 'service_type' => 'recon', 'status' => 'quoted', 'sq_ft' => 61000, 'quoted_amount' => 650],
            ['customer' => 3, 'title' => 'Finance desk — Knox coupe', 'service_type' => 'finance', 'status' => 'completed', 'sq_ft' => 35000, 'quoted_amount' => 0, 'final_amount' => 0],
            ['customer' => 4, 'title' => 'Delivery — Desert Loop truck', 'service_type' => 'delivery', 'status' => 'invoiced', 'sq_ft' => 72000, 'quoted_amount' => 18900, 'final_amount' => 18900],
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
                    'notes' => 'Seeded demo job for Milemark ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Test drive — Jordan Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'testdrive',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Delivery walkaround — Desert Loop'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Our Multipoint Sheet Actually Means',
                'excerpt' => 'Pass, repair, or hold — in plain language.',
                'cover' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Milemark publishes inspection summaries so Phoenix buyers can compare units without decoding shop slang.",
            ],
            [
                'title' => 'Trade-Ins: Photos Beat Handshake Numbers',
                'excerpt' => 'Comps belong on the deal file.',
                'cover' => 'https://images.unsplash.com/photo-1485291571150-772bcfc10da5?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach condition photos and market notes before an offer leaves the desk.",
            ],
            [
                'title' => 'Recon Is Inventory Work, Not Magic',
                'excerpt' => 'Parts and labor stay on the VIN.',
                'cover' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every recon package closes against the same record that becomes the retail listing.",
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
            ['category' => 'issues', 'title' => 'Buyer wants history after deposit', 'body' => "1. Share inspection PDF.
2. Confirm Carfax on file.
3. Note open recon items.
4. Update the deal job."],
            ['category' => 'issues', 'title' => 'Trade value disputed at delivery', 'body' => "Reopen appraisal photos, recheck comps, and document the adjustment on the deal."],
            ['category' => 'guides', 'title' => 'Prep for your test drive visit', 'body' => "1. Bring license and insurance.
2. List must-have features.
3. Ask for the inspection sheet.
4. Book finance desk if needed."],
            ['category' => 'guides', 'title' => 'From hold to delivery', 'body' => "Hold.
Inspect.
Recon.
Finance.
Paperwork.
Delivery appointment."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create VIN deals.
3. Schedule test drives.
4. Track recon parts.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: deals, inventory, invoices, scheduling.
Staff: lot status and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Lot count disagrees with inventory', 'body' => "Reconcile sold vs available units, clear stale holds, and recount recon stalls."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
