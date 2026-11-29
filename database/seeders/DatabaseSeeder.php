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
                'phone' => '(414) 555-0133',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@corrugear.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(414) 555-0133',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'plant@corrugear.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(414) 555-0133',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Corrugear Packaging',
            'company_phone' => '(414) 555-0133',
            'company_email' => 'hello@corrugear.example',
            'whatsapp' => '14145550133',
            'service_area' => 'Milwaukee, Waukesha, Racine, Kenosha & Southeast Wisconsin',
            'tax_rate' => '5.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'C-Flute Sheet Stock', 'sku' => 'PKG-CFLUTE', 'category' => 'board', 'unit_cost' => 1.2, 'unit_price' => 0, 'stock_qty' => 5000],
            ['name' => 'B-Flute Sheet Stock', 'sku' => 'PKG-BFLUTE', 'category' => 'board', 'unit_cost' => 1.05, 'unit_price' => 0, 'stock_qty' => 4200],
            ['name' => 'White Kraft Liner Lot', 'sku' => 'PKG-WKL', 'category' => 'board', 'unit_cost' => 0.8, 'unit_price' => 0, 'stock_qty' => 3000],
            ['name' => 'Flexo Ink Kit', 'sku' => 'PKG-INK', 'category' => 'print', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Foam Insert Sheet', 'sku' => 'PKG-FOAM', 'category' => 'insert', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 200],
            ['name' => 'Strapping Roll', 'sku' => 'PKG-STRAP', 'category' => 'ship', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Converting Labor Hour', 'sku' => 'SVC-CONV-HR', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Sample Kit Day', 'sku' => 'SVC-SAMP-DAY', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 320, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Brooks', 'email' => 'nina@lakefrontgoods.example', 'phone' => '(414) 555-3301', 'company' => 'Lakefront Goods Co', 'city' => 'Milwaukee', 'state' => 'WI', 'zip' => '53202', 'address' => '111 E Wisconsin Ave'],
            ['name' => 'Omar Hassan', 'email' => 'omar@waukeshafresh.example', 'phone' => '(262) 555-3310', 'company' => 'Waukesha Fresh Foods', 'city' => 'Waukesha', 'state' => 'WI', 'zip' => '53188', 'address' => '300 W Main St'],
            ['name' => 'Elena Ruiz', 'email' => 'elena@racineparts.example', 'phone' => '(262) 555-3399', 'company' => 'Racine Parts Dist', 'city' => 'Racine', 'state' => 'WI', 'zip' => '53403', 'address' => '600 6th St'],
            ['name' => 'Tyler Quinn', 'email' => 'tyler.quinn@example.com', 'phone' => '(262) 555-3388', 'company' => null, 'city' => 'Kenosha', 'state' => 'WI', 'zip' => '53140', 'address' => '625 52nd St'],
            ['name' => 'Priya Shah', 'email' => 'priya@brewcitybrands.example', 'phone' => '(414) 555-3377', 'company' => 'Brew City Brands', 'city' => 'Milwaukee', 'state' => 'WI', 'zip' => '53212', 'address' => '2200 N Commerce St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'RSC seasonal run — Lakefront', 'service_type' => 'rsc', 'status' => 'scheduled', 'sq_ft' => 12000, 'quoted_amount' => 18400],
            ['customer' => 1, 'title' => 'Mailer die-cut — Fresh Foods', 'service_type' => 'mailer', 'status' => 'in_progress', 'sq_ft' => 8000, 'quoted_amount' => 12600],
            ['customer' => 2, 'title' => 'Insert redesign — Racine', 'service_type' => 'insert', 'status' => 'quoted', 'sq_ft' => 5000, 'quoted_amount' => 6400],
            ['customer' => 3, 'title' => 'Short-run launch cartons', 'service_type' => 'short', 'status' => 'completed', 'sq_ft' => 1500, 'quoted_amount' => 4200, 'final_amount' => 4100],
            ['customer' => 4, 'title' => 'Pallet packs — Brew City', 'service_type' => 'pallet', 'status' => 'invoiced', 'sq_ft' => 20000, 'quoted_amount' => 9800, 'final_amount' => 9800],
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
                    'notes' => 'Seeded demo job for Corrugear ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (5.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2) : 0,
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
            ['title' => 'Sample review — Lakefront'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'sample',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Press start — Fresh Foods'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'production',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Sample Sign-Off Beats Rush Remakes',
                'excerpt' => 'A scored sample is cheaper than a rejected truck.',
                'cover' => 'https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Corrugear holds production until dimensions and print panels are approved.",
            ],
            [
                'title' => 'Flute Choice Is a Logistics Decision',
                'excerpt' => 'B vs C is not just thickness.',
                'cover' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We match board to stacking and ship mode so cartons survive the lane.",
            ],
            [
                'title' => 'Ink Lots Belong With the Job',
                'excerpt' => 'Color drift starts as missing records.',
                'cover' => 'https://images.unsplash.com/photo-1566576721346-d4a3b4eaeb55?auto=format&fit=crop&w=1200&q=80',
                'body' => "Print jobs log ink kits against brand panels.",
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
            ['category' => 'issues', 'title' => 'Cartons crushing in stack', 'body' => "1. Check flute and ECT rating.
2. Review pallet pattern.
3. Adjust board grade.
4. Update the job card."],
            ['category' => 'issues', 'title' => 'Print registration off on mailers', 'body' => "Pause press, check die and plates, recalibrate, document ink lot."],
            ['category' => 'guides', 'title' => 'Buyer prep for packaging quote', 'body' => "1. Share product dims and weight.
2. Note ship mode.
3. Provide brand files.
4. State sample deadline."],
            ['category' => 'guides', 'title' => 'From sample to pallet', 'body' => "Dims.
Sample.
Approve.
Convert.
Print.
Pack.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyers.
2. Create a pack job.
3. Schedule sample or press.
4. Track board and ink.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: production notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Board inventory low but sheets on floor', 'body' => "Receive inbound stock, return unused sheets from completed jobs, recount."],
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
