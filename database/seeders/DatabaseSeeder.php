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
                'phone' => '(612) 555-0521',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fieldmark.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0521',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@fieldmark.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0521',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldmark Athletics',
            'company_phone' => '(612) 555-0521',
            'company_email' => 'hello@fieldmark.example',
            'whatsapp' => '16125550521',
            'service_area' => 'Minneapolis, St. Paul, Uptown & Twin Cities metro',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Team Jersey Kit', 'sku' => 'FM-JER', 'category' => 'retail', 'unit_cost' => 28, 'unit_price' => 72, 'stock_qty' => 140],
            ['name' => 'Training Cone Pack', 'sku' => 'FM-CONE', 'category' => 'retail', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 90],
            ['name' => 'Court Shoe Fit SKU', 'sku' => 'FM-SHOE', 'category' => 'retail', 'unit_cost' => 55, 'unit_price' => 129, 'stock_qty' => 48],
            ['name' => 'Pickleball Paddle Demo', 'sku' => 'FM-PAD', 'category' => 'retail', 'unit_cost' => 35, 'unit_price' => 89, 'stock_qty' => 36],
            ['name' => 'Special Order Deposit', 'sku' => 'FM-SO', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 50, 'stock_qty' => 999],
            ['name' => 'Club Package Quote Fee', 'sku' => 'FM-PKG', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Grip Tape Retail', 'sku' => 'SUP-GRIP', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 200],
            ['name' => 'Fitting Bench Kit', 'sku' => 'EQ-FIT', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 6],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Olson', 'email' => 'maya@example.com', 'phone' => '(612) 555-3301', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2800 Lyndale Ave S'],
            ['name' => 'Coach Rivera', 'email' => 'coach@uptownfc.example', 'phone' => '(612) 555-3310', 'company' => 'Uptown FC', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55403', 'address' => '1200 Hennepin Ave'],
            ['name' => 'Jordan Park', 'email' => 'ops@stpaulprep.example', 'phone' => '(651) 555-3399', 'company' => 'St. Paul Prep Athletics', 'city' => 'Saint Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '400 W 7th St'],
            ['name' => 'Sam Nguyen', 'email' => 'sam.nguyen@example.com', 'phone' => '(612) 555-3188', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '200 S 2nd St'],
            ['name' => 'Elena Brooks', 'email' => 'elena@lakesideclub.example', 'phone' => '(612) 555-3177', 'company' => 'Lakeside Club', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55405', 'address' => '1900 W Lake St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Jersey kit — Olson family', 'service_type' => 'uniforms', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 864],
            ['customer' => 1, 'title' => 'Season package — Uptown FC', 'service_type' => 'package', 'status' => 'in_progress', 'sq_ft' => 48, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Footwear fittings — St. Paul Prep', 'service_type' => 'footwear', 'status' => 'quoted', 'sq_ft' => 22, 'quoted_amount' => 2840],
            ['customer' => 3, 'title' => 'Pickleball gear — Nguyen', 'service_type' => 'rackets', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 267, 'final_amount' => 250],
            ['customer' => 4, 'title' => 'Special order cleats — Lakeside', 'service_type' => 'special', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 640, 'final_amount' => 640],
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
                    'notes' => 'Seeded demo job for Fieldmark ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Uniform fitting — Olson'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'fitting',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Club package review — Uptown FC'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Roster Notes Beat Guesswork at Reorder Time',
                'excerpt' => 'Last season\'s sizes should not live only in a coach\'s inbox.',
                'cover' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fieldmark stores fit notes on the account so jersey reorders start from what actually worked.",
            ],
            [
                'title' => 'Twin Cities Seasons and Gear Timing',
                'excerpt' => 'Outdoor sports shift fast between thaw and freeze.',
                'cover' => 'https://images.unsplash.com/photo-1517649763962-0c623066027c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We plan special-order windows around when leagues actually need gear on the field.",
            ],
            [
                'title' => 'Why Club Packages Need Clear Line Items',
                'excerpt' => 'Bundles fail when invoices are vague.',
                'cover' => 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our quotes separate uniforms, balls, and training SKUs so boosters can approve without confusion.",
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
            ['category' => 'issues', 'title' => 'Jersey sizes came in wrong last season', 'body' => "Bring last year's notes or a sample. We log roster sizes on the account before reorder."],
            ['category' => 'issues', 'title' => 'Special order arrived after game day', 'body' => "Ask for ETA on the ticket and set a deposit. Prefer earlier cutoffs for custom colors."],
            ['category' => 'guides', 'title' => 'Prep for a team uniform order', 'body' => "1. Confirm league logo rules.
2. Collect roster sizes.
3. Choose numbers.
4. Set pickup window."],
            ['category' => 'guides', 'title' => 'From fitting to checkout', 'body' => "Fit notes.
Quote.
Deposit if needed.
Pull/stock.
Pickup.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers/clubs.
2. Create an order/job.
3. Schedule fittings.
4. Track inventory SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: fitting notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Popular shoe size shows zero mid-week', 'body' => "Reconcile open holds. Reorder high-turn sizes. Adjust stock_qty after count."],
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
