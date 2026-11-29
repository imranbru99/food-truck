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
                'phone' => '(503) 555-0611',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@torchlane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crew@torchlane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0611',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Torchlane Street Kitchen',
            'company_phone' => '(503) 555-0611',
            'company_email' => 'hello@torchlane.example',
            'whatsapp' => '15035550611',
            'service_area' => 'Portland, Alberta Arts, Pearl District & Multnomah County events',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Street Shift Ticket', 'sku' => 'TL-SHIFT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Private Pop-Up Ticket', 'sku' => 'TL-POP', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Event Catering Deposit', 'sku' => 'TL-CAT', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Taco Tray (20)', 'sku' => 'FOOD-TACO', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 85, 'stock_qty' => 40],
            ['name' => 'Bowl Pan (12)', 'sku' => 'FOOD-BOWL', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 72, 'stock_qty' => 35],
            ['name' => 'Salsa Case', 'sku' => 'SUP-SALSA', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 48],
            ['name' => 'Tortilla Case', 'sku' => 'SUP-TORT', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Propane / Fuel Day Kit', 'sku' => 'EQ-FUEL', 'category' => 'equipment', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 8],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(503) 555-2201', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97211', 'address' => '2100 NE Alberta St'],
            ['name' => 'River District Co-op', 'email' => 'events@riverdistrict.example', 'phone' => '(503) 555-2210', 'company' => 'River District Co-op', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '400 NW 11th Ave'],
            ['name' => 'Pearl Works Offices', 'email' => 'ops@pearlworks.example', 'phone' => '(503) 555-2299', 'company' => 'Pearl Works', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1230 NW Hoyt St'],
            ['name' => 'Jordan Blake', 'email' => 'jordan.blake@example.com', 'phone' => '(503) 555-2188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1500 SE Hawthorne'],
            ['name' => 'Alberta Night Market', 'email' => 'bookings@albertanight.example', 'phone' => '(503) 555-2177', 'company' => 'Alberta Night Market', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97211', 'address' => 'NE 15th & Alberta'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Birthday pop-up — Chen', 'service_type' => 'popup', 'status' => 'scheduled', 'sq_ft' => 45, 'quoted_amount' => 1200],
            ['customer' => 1, 'title' => 'Co-op festival slot — River District', 'service_type' => 'festival', 'status' => 'in_progress', 'sq_ft' => 200, 'quoted_amount' => 1850],
            ['customer' => 2, 'title' => 'Weekly office lunch — Pearl Works', 'service_type' => 'office', 'status' => 'quoted', 'sq_ft' => 60, 'quoted_amount' => 780],
            ['customer' => 3, 'title' => 'Street shift — Hawthorne', 'service_type' => 'street', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 650, 'final_amount' => 650],
            ['customer' => 4, 'title' => 'Night market catering — Alberta', 'service_type' => 'catering', 'status' => 'invoiced', 'sq_ft' => 90, 'quoted_amount' => 2100, 'final_amount' => 2100],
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
                    'notes' => 'Seeded demo job for Torchlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Pop-up — Chen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(1)->setTime(16, 0),
                'ends_at' => now()->addDays(1)->setTime(20, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Festival — River District'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Post Stop Times That Stick',
                'excerpt' => 'Vague \'coming soon\' pins waste your lunch break.',
                'cover' => 'https://images.unsplash.com/photo-1565123409695-7b5ef63a2efb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Torchlane logs arrival windows on every street ticket so Alberta and Pearl guests can plan.",
            ],
            [
                'title' => 'Event Pans Without the Guesswork',
                'excerpt' => 'Headcount math belongs on the ticket, not a napkin.',
                'cover' => 'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We size trays from the catalog so deposits match what the truck can actually cook.",
            ],
            [
                'title' => 'Late-Night Specials Without Ghost SKUs',
                'excerpt' => 'Sold-out boards happen when inventory is theater.',
                'cover' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80',
                'body' => "Filament holds track salsa cases and proteins before we put them on the night board.",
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
            ['category' => 'issues', 'title' => 'Truck arrived later than the post', 'body' => "Check ticket notes for traffic holds. Prefer WhatsApp alerts. Ask for a 30-minute arrival window next booking."],
            ['category' => 'issues', 'title' => 'Event tray count felt short', 'body' => "Confirm covers on the deposit invoice. Add a buffer pan for mixed diets. Review catalog SKUs before the event date."],
            ['category' => 'guides', 'title' => 'Prep for a private truck booking', 'body' => "1. Share headcount and diet notes.
2. Pay the deposit invoice.
3. Confirm lot access and power.
4. Lock arrival window."],
            ['category' => 'guides', 'title' => 'From street shift to closeout', 'body' => "Prep.
Post stop.
Serve.
Reconcile.
Restock.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a service ticket.
3. Schedule truck shifts.
4. Track food and fuel stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: prep notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Salsa case stock shows zero mid-week', 'body' => "Reconcile open tickets holding product. Restock high-use SKUs. Adjust stock_qty after count."],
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
