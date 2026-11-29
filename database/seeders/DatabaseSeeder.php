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
                'phone' => '(303) 555-0163',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearflowhydro.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0163',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@clearflowhydro.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0163',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearflow Hydro',
            'company_phone' => '(303) 555-0163',
            'company_email' => 'hello@clearflowhydro.example',
            'whatsapp' => '13035550163',
            'service_area' => 'Denver, Aurora, Boulder, Lakewood & Front Range kitchens',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Butter Lettuce Case', 'sku' => 'HY-BUTTER', 'category' => 'produce', 'unit_cost' => 14, 'unit_price' => 36, 'stock_qty' => 50],
            ['name' => 'Romaine Case', 'sku' => 'HY-ROM', 'category' => 'produce', 'unit_cost' => 12, 'unit_price' => 32, 'stock_qty' => 55],
            ['name' => 'Basil Raft Pack', 'sku' => 'HY-BASIL', 'category' => 'produce', 'unit_cost' => 10, 'unit_price' => 28, 'stock_qty' => 40],
            ['name' => 'School Leaf Bundle', 'sku' => 'HY-SCH', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Nutrient Kit (week)', 'sku' => 'SUP-NUT', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 70],
            ['name' => 'EC Meter Loaner', 'sku' => 'EQ-EC', 'category' => 'equipment', 'unit_cost' => 5, 'unit_price' => 15, 'stock_qty' => 12],
            ['name' => 'Harvest Tote', 'sku' => 'EQ-TOTE', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 35],
            ['name' => 'System Consult Hour', 'sku' => 'SVC-CONS', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 160, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '3000 Larimer St'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@milehighkitchen.com', 'phone' => '(303) 555-3310', 'company' => 'Mile High Kitchen', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Wewatta St'],
            ['name' => 'Priya Singh', 'email' => 'ops@boulderleaf.org', 'phone' => '(303) 555-3399', 'company' => 'Boulder Leaf Co-op', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Pearl St'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '14000 E Alameda Ave'],
            ['name' => 'Grace Kim', 'email' => 'grace@lakwoodschools.org', 'phone' => '(303) 555-3177', 'company' => 'Lakewood Schools', 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '809 Quail St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'NFT lettuce — Mile High weekly', 'service_type' => 'nft_lettuce', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 3200],
            ['customer' => 1, 'title' => 'DWC basil — garnish program', 'service_type' => 'dwc_herbs', 'status' => 'in_progress', 'sq_ft' => 60, 'quoted_amount' => 1680],
            ['customer' => 2, 'title' => 'Grocery cases — Boulder Leaf', 'service_type' => 'grocery', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 1440],
            ['customer' => 3, 'title' => 'School contract — Lakewood', 'service_type' => 'school', 'status' => 'completed', 'sq_ft' => 0, 'quoted_amount' => 5400, 'final_amount' => 5320],
            ['customer' => 4, 'title' => 'Nutrient service — partner room', 'service_type' => 'nutrient', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 420, 'final_amount' => 410],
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
                    'notes' => 'Seeded demo job for Clearflow ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Harvest window — Mile High lettuce'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'harvest',
                'starts_at' => now()->addDays(1)->setTime(5, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'EC calibration — partner room'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'nutrient',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'EC Drift Is a Menu Problem',
                'excerpt' => 'Texture fails before leaves look yellow.',
                'cover' => 'https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearflow logs EC by channel so butter lettuce does not turn watery mid-week.",
            ],
            [
                'title' => 'Seeding Density Against Standing Orders',
                'excerpt' => 'Empty channels waste electricity; overfilled ones waste labor.',
                'cover' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We seed from the ERP demand calendar, not from guesswork.",
            ],
            [
                'title' => 'School Contracts Need Honest Windows',
                'excerpt' => 'Cafeteria prep cannot wait on a surprise harvest.',
                'cover' => 'https://images.unsplash.com/photo-1466692476866-aef1dfb1e735?auto=format&fit=crop&w=1200&q=80',
                'body' => "School jobs lock delivery days and case counts before the week starts.",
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
            ['category' => 'issues', 'title' => 'EC spike on NFT line', 'body' => "1. Check reservoir mix.
2. Recalibrate meter.
3. Flush if needed.
4. Log values on the job record."],
            ['category' => 'issues', 'title' => 'Case short for grocery partner', 'body' => "Review school and restaurant holds, offer alternate SKU if approved, and adjust inventory."],
            ['category' => 'guides', 'title' => 'Buyer onboarding checklist', 'body' => "1. Confirm preferred SKUs.
2. Set harvest day.
3. Approve sample case.
4. Lock weekly volume."],
            ['category' => 'guides', 'title' => 'From seed to tote', 'body' => "Seed.
Transplant.
EC/pH checks.
Harvest.
Pack.
Deliver."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyers.
2. Create a grow-cycle job.
3. Schedule harvests and service days.
4. Track nutrients and totes.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cycles, inventory, invoices, scheduling.
Staff: harvest and packing records."],
            ['category' => 'troubleshoot', 'title' => 'Channel feet show zero but lines are planted', 'body' => "Return open-job holds. Recount physical plantings. Sync grocery case reservations."],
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
