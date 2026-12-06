<?php

namespace Database\Seeders;

use App\Models\FocusSession;
use App\Models\Proker;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ketua = User::updateOrCreate(
            ['email' => 'ketua@tempoorg.test'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => 'ketua',
                'division' => 'BPH Inti',
                'notify_email' => true,
                'notify_browser' => true,
                'daily_digest_time' => '07:00',
            ]
        );

        $kadiv = User::updateOrCreate(
            ['email' => 'kadiv@tempoorg.test'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make('password'),
                'role' => 'kadiv',
                'division' => 'Acara & Program',
                'notify_email' => true,
                'notify_browser' => true,
                'daily_digest_time' => '07:30',
            ]
        );

        $anggota = User::updateOrCreate(
            ['email' => 'anggota@tempoorg.test'],
            [
                'name' => 'Dimas Wijaya',
                'password' => Hash::make('password'),
                'role' => 'anggota',
                'division' => 'Humas & Media',
                'notify_email' => true,
                'notify_browser' => true,
                'daily_digest_time' => '08:00',
            ]
        );

        $today = Carbon::today();
        $year = $today->year;

        if (Proker::count() === 0) {
            $prokers = [
                [
                    'user_id' => $ketua->id,
                    'title' => 'Rapat Kerja & Pelantikan Pengurus',
                    'division' => 'BPH Inti',
                    'pic_name' => 'Raka Pratama',
                    'period' => "{$year}/" . ($year + 1),
                    'start_date' => "{$year}-01-10",
                    'end_date' => "{$year}-02-20",
                    'status' => 'selesai',
                    'progress' => 100,
                    'color' => '#2563eb',
                    'sync_to_calendar' => true,
                    'description' => 'Penyusunan anggaran dasar, program kerja tahunan, dan serah terima jabatan.',
                ],
                [
                    'user_id' => $ketua->id,
                    'title' => 'Open Recruitment & Upgrading Anggota',
                    'division' => 'PSDM',
                    'pic_name' => 'Salsa Putri',
                    'period' => "{$year}/" . ($year + 1),
                    'start_date' => "{$year}-02-15",
                    'end_date' => "{$year}-04-10",
                    'status' => 'selesai',
                    'progress' => 100,
                    'color' => '#059669',
                    'sync_to_calendar' => true,
                    'description' => 'Seleksi anggota baru serta pelatihan dasar manajemen organisasi.',
                ],
                [
                    'user_id' => $anggota->id,
                    'title' => 'Rebranding Media & Kampanye Publik',
                    'division' => 'Humas & Media',
                    'pic_name' => 'Dimas Wijaya',
                    'period' => "{$year}/" . ($year + 1),
                    'start_date' => "{$year}-03-01",
                    'end_date' => "{$year}-08-30",
                    'status' => 'berjalan',
                    'progress' => 68,
                    'color' => '#0284c7',
                    'sync_to_calendar' => true,
                    'description' => 'Konsistensi konten mingguan, press release, dan kemitraan media partner.',
                ],
                [
                    'user_id' => $kadiv->id,
                    'title' => 'Seminar Nasional & Workshop Karier',
                    'division' => 'Acara & Program',
                    'pic_name' => 'Nadia Kusuma',
                    'period' => "{$year}/" . ($year + 1),
                    'start_date' => $today->copy()->subDays(5)->toDateString(),
                    'end_date' => $today->copy()->addDays(25)->toDateString(),
                    'status' => 'berjalan',
                    'progress' => 55,
                    'color' => '#c2410c',
                    'sync_to_calendar' => true,
                    'description' => 'Acara unggulan semester dengan 3 pembicara industri dan sesi mentoring.',
                ],
                [
                    'user_id' => $ketua->id,
                    'title' => 'Bazar & Merchandise Kepengurusan',
                    'division' => 'Dana & Usaha',
                    'pic_name' => 'Bagas Aditya',
                    'period' => "{$year}/" . ($year + 1),
                    'start_date' => $today->copy()->addDays(15)->toDateString(),
                    'end_date' => $today->copy()->addDays(75)->toDateString(),
                    'status' => 'direncanakan',
                    'progress' => 20,
                    'color' => '#b45309',
                    'sync_to_calendar' => true,
                    'description' => 'Penggalangan dana mandiri melalui pre-order jaket pengurus dan bazar kampus.',
                ],
                [
                    'user_id' => $ketua->id,
                    'title' => 'Laporan Pertanggungjawaban & Mubes',
                    'division' => 'BPH Inti',
                    'pic_name' => 'Raka Pratama',
                    'period' => "{$year}/" . ($year + 1),
                    'start_date' => "{$year}-11-15",
                    'end_date' => "{$year}-12-28",
                    'status' => 'direncanakan',
                    'progress' => 10,
                    'color' => '#dc2626',
                    'sync_to_calendar' => true,
                    'description' => 'Audit akhir periode, penyusunan buku LPJ, dan musyawarah besar.',
                ],
            ];

            foreach ($prokers as $p) {
                Proker::create($p);
            }
        }

        if (Schedule::count() === 0) {
            $items = [
                [
                    'user_id' => $ketua->id,
                    'title' => 'Rapat Koordinasi BPH Mingguan',
                    'date' => $today->toDateString(),
                    'start_time' => '09:00',
                    'end_time' => '10:30',
                    'category' => 'rapat',
                    'reminder_lead' => '1h',
                    'repeat_rule' => 'weekly',
                    'notes' => 'Review progres proker lintas divisi & anggaran.',
                ],
                [
                    'user_id' => $ketua->id,
                    'title' => 'Deep Work: Finalisasi Proposal Sponsorship',
                    'date' => $today->toDateString(),
                    'start_time' => '13:30',
                    'end_time' => '15:30',
                    'category' => 'proker',
                    'reminder_lead' => '15m',
                    'repeat_rule' => 'none',
                    'notes' => 'Target kirim ke 5 perusahaan partner.',
                ],
                [
                    'user_id' => $ketua->id,
                    'title' => 'Briefing Panitia Seminar Nasional',
                    'date' => $today->copy()->addDay()->toDateString(),
                    'start_time' => '10:00',
                    'end_time' => '12:00',
                    'category' => 'rapat',
                    'reminder_lead' => '1d',
                    'repeat_rule' => 'none',
                    'notes' => 'Cek kesiapan rundown, MC, dan teknis ruangan.',
                ],
                [
                    'user_id' => $ketua->id,
                    'title' => 'Deadline Pengumpulan LPJ Triwulan',
                    'date' => $today->copy()->addDays(2)->toDateString(),
                    'start_time' => '17:00',
                    'end_time' => '18:00',
                    'category' => 'deadline',
                    'reminder_lead' => '3d',
                    'repeat_rule' => 'none',
                    'notes' => 'Semua divisi wajib unggah dokumen ke folder bersama.',
                ],
                [
                    'user_id' => $ketua->id,
                    'title' => 'Evaluasi Kinerja & Sesi 1-on-1 Kadiv',
                    'date' => $today->copy()->addDays(4)->toDateString(),
                    'start_time' => '15:00',
                    'end_time' => '16:30',
                    'category' => 'pribadi',
                    'reminder_lead' => '1d',
                    'repeat_rule' => 'monthly',
                    'notes' => 'Diskusi kendala tim dan rencana bulan depan.',
                ],
                [
                    'user_id' => $ketua->id,
                    'title' => 'Rapat Pleno Tengah Periode',
                    'date' => $today->copy()->addDays(9)->toDateString(),
                    'start_time' => '09:00',
                    'end_time' => '12:00',
                    'category' => 'proker',
                    'reminder_lead' => '3d',
                    'repeat_rule' => 'none',
                    'notes' => 'Wajib hadir seluruh pengurus aktif.',
                ],
                [
                    'user_id' => $kadiv->id,
                    'title' => 'Technical Meeting Pembicara Seminar',
                    'date' => $today->toDateString(),
                    'start_time' => '16:00',
                    'end_time' => '17:00',
                    'category' => 'proker',
                    'reminder_lead' => '1h',
                    'repeat_rule' => 'none',
                    'notes' => 'Zoom meeting konfirmasi materi & slide.',
                ],
                [
                    'user_id' => $anggota->id,
                    'title' => 'Produksi Konten Reels & Poster H-7',
                    'date' => $today->copy()->addDay()->toDateString(),
                    'start_time' => '14:00',
                    'end_time' => '16:00',
                    'category' => 'proker',
                    'reminder_lead' => '1h',
                    'repeat_rule' => 'none',
                    'notes' => 'Koordinasi dengan tim desain.',
                ],
            ];

            foreach ($items as $item) {
                Schedule::create($item);
            }
        }

        if (FocusSession::count() === 0) {
            FocusSession::create([
                'user_id' => $ketua->id,
                'label' => 'Review Draft Proposal Sponsorship',
                'duration_minutes' => 25,
                'completed_at' => Carbon::now()->subHours(3),
            ]);
        }
    }
}
