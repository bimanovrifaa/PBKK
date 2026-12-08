<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiketinSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Roles
        $roles = [
            ['id' => 1, 'role_name' => 'super_admin', 'description' => 'Akses penuh terhadap pengguna, acara, transaksi, konfigurasi, dan laporan.'],
            ['id' => 2, 'role_name' => 'organizer',   'description' => 'Mengelola acara, kategori tiket, kuota, peserta, dan laporan acara yang menjadi kewenangannya.'],
            ['id' => 3, 'role_name' => 'officer',     'description' => 'Memindai QR Code, memvalidasi tiket, dan memeriksa status kehadiran.'],
            ['id' => 4, 'role_name' => 'customer',    'description' => 'Mencari acara, memesan tiket, membayar, mengunduh e-ticket, dan melihat riwayat.'],
        ];
        foreach ($roles as $r) {
            if (! $this->db->table('roles')->where('role_name', $r['role_name'])->get()->getRow()) {
                $this->db->table('roles')->insert($r);
            }
        }

        // 2. Demo Users (password: password123)
        $passwordHash = password_hash('password123', PASSWORD_BCRYPT);
        $users = [
            [
                'role_id'    => 1,
                'name'       => 'Super Admin TIKETIN',
                'email'      => 'admin@tiketin.id',
                'password'   => $passwordHash,
                'phone'      => '081100001001',
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'role_id'    => 2,
                'name'       => 'Nadia Putri (Event Organizer)',
                'email'      => 'organizer@tiketin.id',
                'password'   => $passwordHash,
                'phone'      => '081200002002',
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'role_id'    => 3,
                'name'       => 'Raka Pratama (Ticket Officer)',
                'email'      => 'officer@tiketin.id',
                'password'   => $passwordHash,
                'phone'      => '081300003003',
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'role_id'    => 4,
                'name'       => 'Budi Santoso',
                'email'      => 'customer@tiketin.id',
                'password'   => $passwordHash,
                'phone'      => '081234567890',
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
        foreach ($users as $u) {
            if (! $this->db->table('users')->where('email', $u['email'])->get()->getRow()) {
                $this->db->table('users')->insert($u);
            }
        }

        $organizer = $this->db->table('users')->where('email', 'organizer@tiketin.id')->get()->getRow();
        $officer   = $this->db->table('users')->where('email', 'officer@tiketin.id')->get()->getRow();
        $customer  = $this->db->table('users')->where('email', 'customer@tiketin.id')->get()->getRow();

        // 3. Five Initial Event Categories from PRD
        $categories = [
            ['category_name' => 'Seminar & Workshop',    'slug' => 'seminar-workshop',    'description' => 'Tiket seminar, konferensi, pelatihan, dan workshop profesional.', 'icon' => 'bi-easel2',       'created_at' => $now, 'updated_at' => $now],
            ['category_name' => 'Konser & Pertunjukan',  'slug' => 'konser-pertunjukan',  'description' => 'Tiket konser musik, teater, stand-up comedy, dan pertunjukan seni.', 'icon' => 'bi-music-note-beamed', 'created_at' => $now, 'updated_at' => $now],
            ['category_name' => 'Kegiatan Pendidikan',   'slug' => 'kegiatan-pendidikan', 'description' => 'Tiket kuliah tamu, bootcamp, olimpiade, dan kegiatan kampus.', 'icon' => 'bi-mortarboard',  'created_at' => $now, 'updated_at' => $now],
            ['category_name' => 'Festival & Pameran',    'slug' => 'festival-pameran',    'description' => 'Tiket festival kuliner, budaya, expo teknologi, dan pameran kreatif.', 'icon' => 'bi-stars',       'created_at' => $now, 'updated_at' => $now],
            ['category_name' => 'Kegiatan Komunitas',    'slug' => 'kegiatan-komunitas',  'description' => 'Tiket meetup komunitas, fun run, gathering, dan bakti sosial.', 'icon' => 'bi-people',       'created_at' => $now, 'updated_at' => $now],
        ];
        foreach ($categories as $c) {
            if (! $this->db->table('event_categories')->where('slug', $c['slug'])->get()->getRow()) {
                $this->db->table('event_categories')->insert($c);
            }
        }

        $catMap = [];
        foreach ($this->db->table('event_categories')->get()->getResult() as $row) {
            $catMap[$row->slug] = $row->id;
        }

        // 4. Sample Published Events (covering all 5 PRD categories)
        $events = [
            [
                'organizer_id' => $organizer->id,
                'category_id'  => $catMap['konser-pertunjukan'],
                'event_name'   => 'Music Fest 2026',
                'slug'         => 'music-fest-2026',
                'description'  => 'Festival musik terbesar tahun 2026 di Surabaya dengan penampilan artis nasional dan internasional, panggung multimedia spektakuler, serta zona kuliner dan merchandise resmi.',
                'poster'       => null,
                'event_date'   => date('Y-m-d', strtotime('+30 days')),
                'start_time'   => '16:00:00',
                'end_time'     => '23:00:00',
                'venue'        => 'JIEC, Surabaya',
                'address'      => 'Jl. Ahmad Yani No. 88, Surabaya, Jawa Timur',
                'status'       => 'published',
                'is_featured'  => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'organizer_id' => $organizer->id,
                'category_id'  => $catMap['seminar-workshop'],
                'event_name'   => 'Tech Conference 2026',
                'slug'         => 'tech-conference-2026',
                'description'  => 'Konferensi teknologi dan workshop intensif membahas arsitektur web modern, AI Engineering, Cloud Security, dan pengembangan aplikasi berskala produksi dengan CodeIgniter 4.',
                'poster'       => null,
                'event_date'   => date('Y-m-d', strtotime('+42 days')),
                'start_time'   => '08:30:00',
                'end_time'     => '17:00:00',
                'venue'        => 'ITS Convention Hall',
                'address'      => 'Kampus ITS Sukolilo, Surabaya, Jawa Timur',
                'status'       => 'published',
                'is_featured'  => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'organizer_id' => $organizer->id,
                'category_id'  => $catMap['festival-pameran'],
                'event_name'   => 'Food Festival Jatim 2026',
                'slug'         => 'food-festival-jatim-2026',
                'description'  => 'Pameran dan festival kuliner nusantara yang menghadirkan lebih dari 120 tenant UMKM kuliner legendaris Jawa Timur, demo masak chef, dan hiburan akustik malam.',
                'poster'       => null,
                'event_date'   => date('Y-m-d', strtotime('+50 days')),
                'start_time'   => '10:00:00',
                'end_time'     => '22:00:00',
                'venue'        => 'Taman Bungkul, Surabaya',
                'address'      => 'Jl. Raya Darmo, Darmo, Kec. Wonokromo, Surabaya',
                'status'       => 'published',
                'is_featured'  => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'organizer_id' => $organizer->id,
                'category_id'  => $catMap['kegiatan-pendidikan'],
                'event_name'   => 'Bootcamp Fullstack Web & Data Science',
                'slug'         => 'bootcamp-fullstack-web-data-science',
                'description'  => 'Kegiatan pendidikan intensif bagi mahasiswa dan profesional muda: bangun proyek portofolio nyata dengan bimbingan mentor industri dan sertifikat kompetensi resmi.',
                'poster'       => null,
                'event_date'   => date('Y-m-d', strtotime('+60 days')),
                'start_time'   => '09:00:00',
                'end_time'     => '16:30:00',
                'venue'        => 'Auditorium Universitas Airlangga',
                'address'      => 'Kampus C Mulyorejo, Surabaya, Jawa Timur',
                'status'       => 'published',
                'is_featured'  => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'organizer_id' => $organizer->id,
                'category_id'  => $catMap['kegiatan-komunitas'],
                'event_name'   => 'Surabaya Creative & Tech Community Meetup',
                'slug'         => 'surabaya-creative-tech-meetup',
                'description'  => 'Ajang silaturahmi dan kolaborasi komunitas developer, desainer UI/UX, dan kreator digital se-Jawa Timur lengkap dengan sesi lightning talk dan networking.',
                'poster'       => null,
                'event_date'   => date('Y-m-d', strtotime('+20 days')),
                'start_time'   => '13:00:00',
                'end_time'     => '18:00:00',
                'venue'        => 'Koridor Coworking Space, Siola',
                'address'      => 'Jl. Tunjungan No. 1, Genteng, Surabaya',
                'status'       => 'published',
                'is_featured'  => 0,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        $eventIds = [];
        foreach ($events as $e) {
            $existing = $this->db->table('events')->where('slug', $e['slug'])->get()->getRow();
            if (! $existing) {
                $this->db->table('events')->insert($e);
                $eventIds[$e['slug']] = $this->db->insertID();
            } else {
                $eventIds[$e['slug']] = $existing->id;
            }
        }

        // 5. Ticket Categories for each event
        $saleStart = date('Y-m-d H:i:s', strtotime('-5 days'));
        $saleEnd   = date('Y-m-d H:i:s', strtotime('+90 days'));

        $ticketDefs = [
            'music-fest-2026' => [
                ['ticket_name' => 'Early Bird', 'description' => 'Akses festival area reguler dengan harga spesial terbatas.', 'price' => 75000,  'quota' => 100, 'max_per_order' => 4],
                ['ticket_name' => 'Regular',    'description' => 'Akses penuh seluruh panggung festival.',                       'price' => 150000, 'quota' => 300, 'max_per_order' => 5],
                ['ticket_name' => 'VIP',        'description' => 'Akses VIP lounge, jalur fast-track, dan merchandise eksklusif.', 'price' => 250000, 'quota' => 80, 'max_per_order' => 4],
            ],
            'tech-conference-2026' => [
                ['ticket_name' => 'Student Pass',      'description' => 'Khusus pelajar & mahasiswa (termasuk e-certificate).',   'price' => 75000,  'quota' => 150, 'max_per_order' => 3],
                ['ticket_name' => 'Regular Pass',      'description' => 'Akses semua sesi konferensi, makan siang & coffee break.', 'price' => 175000, 'quota' => 200, 'max_per_order' => 5],
                ['ticket_name' => 'VIP + Workshop',    'description' => 'Kursi depan, hands-on workshop lab, dan rekaman materi.', 'price' => 350000, 'quota' => 50,  'max_per_order' => 3],
            ],
            'food-festival-jatim-2026' => [
                ['ticket_name' => 'Tiket Masuk Harian', 'description' => 'Akses masuk 1 hari + kupon minuman gratis.',           'price' => 25000,  'quota' => 500, 'max_per_order' => 10],
                ['ticket_name' => 'Foodie Bundle',      'description' => 'Akses masuk + voucher kuliner senilai Rp75.000.',      'price' => 85000,  'quota' => 200, 'max_per_order' => 5],
            ],
            'bootcamp-fullstack-web-data-science' => [
                ['ticket_name' => 'Early Bird Peserta', 'description' => 'Akses bootcamp 2 hari + modul PDF + sertifikat.',      'price' => 120000, 'quota' => 60,  'max_per_order' => 2],
                ['ticket_name' => 'Regular Peserta',    'description' => 'Akses penuh + sesi review portofolio 1-on-1.',         'price' => 200000, 'quota' => 100, 'max_per_order' => 3],
            ],
            'surabaya-creative-tech-meetup' => [
                ['ticket_name' => 'Community Pass',     'description' => 'Akses meetup + snack & stiker komunitas.',             'price' => 35000,  'quota' => 120, 'max_per_order' => 5],
                ['ticket_name' => 'Supporter Pass',     'description' => 'Akses meetup + kaos edisi komunitas TIKETIN.',         'price' => 110000, 'quota' => 40,  'max_per_order' => 3],
            ],
        ];

        $musicVipId = null;
        foreach ($ticketDefs as $slug => $tickets) {
            $eid = $eventIds[$slug];
            foreach ($tickets as $t) {
                $exists = $this->db->table('ticket_categories')
                    ->where('event_id', $eid)
                    ->where('ticket_name', $t['ticket_name'])
                    ->get()->getRow();
                if (! $exists) {
                    $this->db->table('ticket_categories')->insert([
                        'event_id'      => $eid,
                        'ticket_name'   => $t['ticket_name'],
                        'description'   => $t['description'],
                        'price'         => $t['price'],
                        'quota'         => $t['quota'],
                        'reserved_qty'  => 0,
                        'sold_qty'      => 0,
                        'max_per_order' => $t['max_per_order'],
                        'sale_start'    => $saleStart,
                        'sale_end'      => $saleEnd,
                        'status'        => 'active',
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ]);
                    $tid = $this->db->insertID();
                } else {
                    $tid = $exists->id;
                }
                if ($slug === 'music-fest-2026' && $t['ticket_name'] === 'VIP') {
                    $musicVipId = $tid;
                }
            }

            // Assign demo Ticket Officer to all seeded events
            $assigned = $this->db->table('event_officers')
                ->where('event_id', $eid)
                ->where('officer_id', $officer->id)
                ->get()->getRow();
            if (! $assigned) {
                $this->db->table('event_officers')->insert([
                    'event_id'    => $eid,
                    'officer_id'  => $officer->id,
                    'assigned_at' => $now,
                ]);
            }
        }

        // 6. Seed 1 Sample Paid Booking + Payment + E-Ticket for Budi Santoso (Demo Data)
        $sampleCode = 'TKT-20261208-DEMO01';
        if (! $this->db->table('bookings')->where('booking_code', $sampleCode)->get()->getRow() && $musicVipId) {
            $this->db->table('bookings')->insert([
                'booking_code'   => $sampleCode,
                'user_id'        => $customer->id,
                'event_id'       => $eventIds['music-fest-2026'],
                'booking_date'   => $now,
                'customer_name'  => 'Budi Santoso',
                'customer_email' => 'customer@tiketin.id',
                'customer_phone' => '081234567890',
                'subtotal'       => 250000,
                'admin_fee'      => 5000,
                'discount'       => 0,
                'total_amount'   => 255000,
                'status'         => 'paid',
                'expired_at'     => date('Y-m-d H:i:s', strtotime('+15 minutes')),
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
            $bookingId = $this->db->insertID();

            $this->db->table('booking_items')->insert([
                'booking_id'         => $bookingId,
                'ticket_category_id' => $musicVipId,
                'quantity'           => 1,
                'unit_price'         => 250000,
                'subtotal'           => 250000,
                'created_at'         => $now,
            ]);
            $itemId = $this->db->insertID();

            $this->db->table('ticket_categories')->where('id', $musicVipId)->set('sold_qty', 'sold_qty + 1', false)->update();

            $this->db->table('payments')->insert([
                'booking_id'        => $bookingId,
                'payment_reference' => 'PAY-20261208-DEMO01',
                'payment_method'    => 'qris',
                'amount'            => 255000,
                'payment_status'    => 'paid',
                'payment_account'   => 'QRIS-TIKETIN-8801',
                'paid_at'           => $now,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            $this->db->table('e_tickets')->insert([
                'booking_item_id' => $itemId,
                'ticket_code'     => 'ETK-MF26-0001',
                'attendee_name'   => 'Budi Santoso',
                'attendee_email'  => 'customer@tiketin.id',
                'qr_token'        => hash('sha256', 'TIKETIN-DEMO-TICKET-0001-SECRET'),
                'status'          => 'valid',
                'issued_at'       => $now,
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);

            $this->db->table('activity_logs')->insert([
                'user_id'     => $customer->id,
                'activity'    => 'booking_paid',
                'description' => 'Pembayaran terverifikasi untuk booking ' . $sampleCode . ' (Music Fest 2026 - VIP)',
                'ip_address'  => '127.0.0.1',
                'created_at'  => $now,
            ]);
        }
    }
}
