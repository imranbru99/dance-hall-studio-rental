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
                'phone' => '(615) 555-0265',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@floorrhythm.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0265',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@floorrhythm.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0265',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Floorrhythm Studio Hall',
            'company_phone' => '(615) 555-0265',
            'company_email' => 'hello@floorrhythm.example',
            'whatsapp' => '16155550265',
            'service_area' => 'Nashville, Franklin, Murfreesboro & Middle Tennessee',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Studio Hour (sprung)', 'sku' => 'DH-HOUR', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Full Hall Buyout (4hr)', 'sku' => 'DH-BUY', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Rehearsal Block (3hr)', 'sku' => 'DH-REH', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Workshop Hosting Day', 'sku' => 'DH-WS', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'AV Kit Day', 'sku' => 'EQ-AV', 'category' => 'equipment', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 12],
            ['name' => 'Portable Mirror Set', 'sku' => 'EQ-MIR', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 35, 'stock_qty' => 8],
            ['name' => 'Barre Rental', 'sku' => 'EQ-BAR', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 10],
            ['name' => 'Floor Cleaner Pack', 'sku' => 'SUP-CLN', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 18, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jade Monroe', 'email' => 'jade@example.com', 'phone' => '(615) 555-7501', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37210', 'address' => '1200 4th Ave S'],
            ['name' => 'Cam Torres', 'email' => 'cam@franklindance.example', 'phone' => '(615) 555-7510', 'company' => 'Franklin Dance Co', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '200 Main St'],
            ['name' => 'Riley Quinn', 'email' => 'ops@murfreesboroworkshop.org', 'phone' => '(615) 555-7599', 'company' => 'Murfreesboro Workshop', 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37130', 'address' => '500 Broad St'],
            ['name' => 'Sam Ellis', 'email' => 'sam.ellis@example.com', 'phone' => '(615) 555-7588', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '900 Division St'],
            ['name' => 'Nora Blake', 'email' => 'nora@musiccityarts.example', 'phone' => '(615) 555-7577', 'company' => 'Music City Arts', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37201', 'address' => '100 Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Hourly rental — Monroe rehearsal', 'service_type' => 'hourly', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 165],
            ['customer' => 1, 'title' => 'Rehearsal block — Franklin Dance Co', 'service_type' => 'rehearsal', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 300],
            ['customer' => 2, 'title' => 'Workshop day — Murfreesboro Workshop', 'service_type' => 'workshop', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 380],
            ['customer' => 3, 'title' => 'AV kit add-on — Ellis', 'service_type' => 'av', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 45, 'final_amount' => 45],
            ['customer' => 4, 'title' => 'Hall buyout — Music City Arts', 'service_type' => 'buyout', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 420, 'final_amount' => 420],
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
                    'notes' => 'Seeded demo job for Floorrhythm ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Studio check-in — Jade Monroe'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'session',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Workshop walkthrough — Murfreesboro Workshop'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Floor Type Notes Belong on the Booking',
                'excerpt' => 'Sprung vs hard matters for ankles.',
                'cover' => 'https://images.unsplash.com/photo-1508700929628-666bc0868219?auto=format&fit=crop&w=1200&q=80',
                'body' => "Floorrhythm tags every Nashville rental with floor notes before hold confirmation.",
            ],
            [
                'title' => 'Rehearsal Blocks That Actually Lock',
                'excerpt' => 'No mid-day interruptions.',
                'cover' => 'https://images.unsplash.com/photo-1504609773096-104ff2c73ba4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Calendar locks keep rival companies off your cast hour.",
            ],
            [
                'title' => 'AV Kits From Inventory, Not a Closet Guess',
                'excerpt' => 'Dead batteries kill call time.',
                'cover' => 'https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We pull kits from stock so sound checks succeed.",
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
            ['category' => 'issues', 'title' => 'Studio double-booked at check-in', 'body' => "1. Verify calendar lock.
2. Offer alternate room.
3. Adjust invoice.
4. Note the incident."],
            ['category' => 'issues', 'title' => 'AV kit battery dead', 'body' => "Swap from charged spare, log serial, and recharge the failed unit."],
            ['category' => 'guides', 'title' => 'First rental checklist', 'body' => "1. Confirm floor type.
2. Arrive 10 minutes early.
3. Bring playback device.
4. Leave room broom-ready."],
            ['category' => 'guides', 'title' => 'From inquiry to hall buyout invoice', 'body' => "Tour.
Hold.
AV add-ons.
Deposit.
Final invoice.
Clean window."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create rental holds.
3. Schedule rooms.
4. Track AV kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: check-in notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Booked hours disagree with room calendar', 'body' => "Reconcile holds in Projects, release expired deposits, and recount."],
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
