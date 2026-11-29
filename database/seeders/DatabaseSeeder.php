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
                'phone' => '(512) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@Keelstoneadvisors.com'],
            [
                'name' => 'Maya Ortega',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'consultant@Keelstoneadvisors.com'],
            [
                'name' => 'Chris Delaney',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keelstone Project Controls',
            'company_phone' => '(512) 555-0144',
            'company_email' => 'hello@Keelstoneadvisors.com',
            'whatsapp' => '15125550144',
            'service_area' => 'Austin, Round Rock, San Antonio & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'PMO Playbook Pack', 'sku' => 'PMO-PLAY-01', 'category' => 'deliverable', 'unit_cost' => 120, 'unit_price' => 480, 'stock_qty' => 40, 'unit' => 'pack'],
            ['name' => 'Risk Workshop Kit', 'sku' => 'RSK-KIT-01', 'category' => 'workshop', 'unit_cost' => 45, 'unit_price' => 150, 'stock_qty' => 55, 'unit' => 'kit'],
            ['name' => 'Schedule Recovery Template', 'sku' => 'SCH-TMP-01', 'category' => 'deliverable', 'unit_cost' => 80, 'unit_price' => 320, 'stock_qty' => 60, 'unit' => 'each'],
            ['name' => 'Portfolio Dashboard License (mo)', 'sku' => 'DSH-LIC-MO', 'category' => 'software', 'unit_cost' => 25, 'unit_price' => 99, 'stock_qty' => 999, 'unit' => 'month'],
            ['name' => 'Facilitation Flipchart Pack', 'sku' => 'FAC-FLP-10', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 30, 'unit' => 'pack'],
            ['name' => 'CapEx Controls Checklist', 'sku' => 'CAP-CHK-01', 'category' => 'deliverable', 'unit_cost' => 35, 'unit_price' => 140, 'stock_qty' => 80, 'unit' => 'each'],
            ['name' => 'Agile Coaching Cards', 'sku' => 'AGL-CRD-01', 'category' => 'workshop', 'unit_cost' => 12, 'unit_price' => 36, 'stock_qty' => 100, 'unit' => 'deck'],
            ['name' => 'Executive Status Pack', 'sku' => 'EXE-STT-01', 'category' => 'deliverable', 'unit_cost' => 50, 'unit_price' => 220, 'stock_qty' => 70, 'unit' => 'each'],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Brooks', 'email' => 'lena@hillcountrycapex.com', 'phone' => '(512) 555-2201', 'company' => 'Hill Country CapEx Partners', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '301 Congress Ave'],
            ['name' => 'Omar Hassan', 'email' => 'omar@roundrockmuni.gov', 'phone' => '(512) 555-2210', 'company' => 'City of Round Rock PMO', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '221 E Main St'],
            ['name' => 'Priya Shah', 'email' => 'priya@lonestarhealth.org', 'phone' => '(512) 555-2299', 'company' => 'Lone Star Health Systems', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78731', 'address' => '7800 N MoPac Expy'],
            ['name' => 'Derek Cole', 'email' => 'derek@alamoindustrial.com', 'phone' => '(210) 555-2188', 'company' => 'Alamo Industrial Builders', 'city' => 'San Antonio', 'state' => 'TX', 'zip' => '78205', 'address' => '100 W Houston St'],
            ['name' => 'Sofia Nguyen', 'email' => 'sofia@riverbendsoft.com', 'phone' => '(512) 555-2177', 'company' => 'Riverbend Software', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78759', 'address' => '11501 Domain Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Campus expansion PMO standup', 'service_type' => 'pmo', 'status' => 'scheduled', 'sq_ft' => 0, 'quoted_amount' => 28500],
            ['customer' => 1, 'title' => 'Public works schedule recovery', 'service_type' => 'schedule', 'status' => 'in_progress', 'sq_ft' => 0, 'quoted_amount' => 19200],
            ['customer' => 2, 'title' => 'Hospital portfolio dashboard', 'service_type' => 'dashboard', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 14800],
            ['customer' => 3, 'title' => 'Plant CapEx controls framework', 'service_type' => 'capital', 'status' => 'completed', 'sq_ft' => 0, 'quoted_amount' => 22100, 'final_amount' => 21850],
            ['customer' => 4, 'title' => 'Product org Agile coaching', 'service_type' => 'agile', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 9600, 'final_amount' => 9800],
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
                    'notes' => 'Seeded demo consulting engagement for Keelstone ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.0825, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.0825, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.0825, 2) : 0,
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
                        'method' => 'ach',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'PMO kickoff — Hill Country CapEx'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'workshop',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Schedule recovery clinic — Round Rock'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'workshop',
                'starts_at' => now()->addDays(5)->setTime(13, 0),
                'ends_at' => now()->addDays(5)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Austin Capital Programs Recover a Slipping Critical Path',
                'excerpt' => 'When float is gone, status greens are theater — here is how Keelstone rebuilds a schedule sponsors can fund.',
                'cover' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1400&q=80',
                'body' => "Schedule recovery starts with network logic, not motivational posters. Keelstone audits float burn, resource contention, and change control, then facilitates a re-baseline with clear trades.\n\nOn Central Texas capital programs, that honesty keeps boards from funding fiction.",
            ],
            [
                'title' => 'Standing Up a Lean PMO Without Shelfware',
                'excerpt' => 'Governance only works if cadence, RACI, and status packs match how teams already deliver.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1400&q=80',
                'body' => "A PMO that exists for auditors will be ignored by delivery. We design stage gates and reporting that survive real pressure — then wire them into the tools your portfolio already uses.",
            ],
            [
                'title' => 'Risk Workshops That Produce Decisions',
                'excerpt' => 'Risk registers are useless without owners, criteria, and executive trade-offs.',
                'cover' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1400&q=80',
                'body' => "Keelstone workshops rank risks, assign owners, and force decision criteria into the open. Outputs land in the engagement record so follow-through is measurable.",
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
            ['category' => 'issues', 'title' => 'Sponsor rejects recovery plan as too pessimistic', 'body' => "1. Separate facts (float burned, resource conflicts) from opinions.\n2. Offer two recovery options with cost/time trade-offs.\n3. Document the decision in the engagement log.\n4. Re-baseline only after written sponsor acceptance."],
            ['category' => 'issues', 'title' => 'Status pack still shows green while milestones slip', 'body' => "Stop rainbow reporting. Redefine KPI definitions with the PMO. Require critical-path commentary on every late item. Update the dashboard template before the next ops review."],
            ['category' => 'guides', 'title' => 'How to prepare for a Keelstone PMO kickoff', 'body' => "Provide current org chart, sample status packs, tool list, and top 5 pain projects. Invite sponsors and delivery leads. Share any existing RACI drafts before day one."],
            ['category' => 'guides', 'title' => 'Engagement timeline from proposal to closeout', 'body' => "Week 0: Proposal.\nWeeks 1–2: Discovery and baseline.\nWeeks 3–6: Playbooks, workshops, dashboards.\nCloseout: Handoff pack, invoice, and optional retainer."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create a Job/Project with service type and quote.\n3. Schedule workshops and recovery clinics.\n4. Convert completed engagements to invoices and record payments.\n5. Use AI Studio for blog drafts and troubleshooting.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: engagements, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Workshop room AV failed mid-session', 'body' => "Switch to printed agendas and sticky-note risk capture. Photograph boards for the digital record. Log the failure on the appointment notes. Confirm backup AV before the next facilitation."],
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
