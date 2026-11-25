<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\StudentPoint;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin
        $admin = User::create([
            'name' => 'Administrator Izzudin',
            'username' => 'admin',
            'email' => 'admin@izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // 2. Guru
        $guru1 = User::create([
            'name' => 'Ust. Ahmad Fauzi, S.Pd',
            'username' => 'guru1',
            'email' => 'ahmad.fauzi@izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'nip' => '198501012010011001',
            'phone' => '081234567891',
        ]);

        $guru2 = User::create([
            'name' => 'Usth. Siti Maryam, S.Pd.I',
            'username' => 'guru2',
            'email' => 'siti.maryam@izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'nip' => '199002022015022002',
            'phone' => '081234567892',
        ]);

        // 3. Siswa
        $siswa1 = User::create([
            'name' => 'Muhammad Rayhan Al-Fatih',
            'username' => '2026001',
            'nis' => '2026001',
            'email' => 'rayhan@siswa.izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'class_name' => 'X-A',
            'gender' => 'L',
            'phone' => '082100000001',
        ]);

        $siswa2 = User::create([
            'name' => 'Aisyah Nur Fadhilah',
            'username' => '2026002',
            'nis' => '2026002',
            'email' => 'aisyah@siswa.izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'class_name' => 'X-A',
            'gender' => 'P',
            'phone' => '082100000002',
        ]);

        $siswa3 = User::create([
            'name' => 'Fajar Ramadhan',
            'username' => '2026003',
            'nis' => '2026003',
            'email' => 'fajar@siswa.izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'class_name' => 'XI-IPA',
            'gender' => 'L',
            'phone' => '082100000003',
        ]);

        $siswa4 = User::create([
            'name' => 'Nabila Putri Humaira',
            'username' => '2026004',
            'nis' => '2026004',
            'email' => 'nabila@siswa.izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'class_name' => 'XI-IPA',
            'gender' => 'P',
            'phone' => '082100000004',
        ]);

        $siswa5 = User::create([
            'name' => 'Dimas Arya Pratama',
            'username' => '2026005',
            'nis' => '2026005',
            'email' => 'dimas@siswa.izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'class_name' => 'XII-IPS',
            'gender' => 'L',
            'phone' => '082100000005',
        ]);

        // 4. Kategori Prestasi & Pelanggaran
        $catP1 = Category::create([
            'name' => 'Juara 1 Lomba Tingkat Nasional',
            'type' => 'prestasi',
            'default_points' => 100,
            'description' => 'Meraih juara 1 kompetisi resmi tingkat nasional',
        ]);

        $catP2 = Category::create([
            'name' => 'Hafalan Al-Qur\'an 1 Juz',
            'type' => 'prestasi',
            'default_points' => 50,
            'description' => 'Menyelesaikan setoran tahfidz 1 juz mutqin',
        ]);

        $catP3 = Category::create([
            'name' => 'Juara Lomba Tingkat Kota/Provinsi',
            'type' => 'prestasi',
            'default_points' => 50,
            'description' => 'Meraih juara di ajang lomba daerah/kota',
        ]);

        $catP4 = Category::create([
            'name' => 'Teladan Shalat & Karakter Islami',
            'type' => 'prestasi',
            'default_points' => 25,
            'description' => 'Kedisiplinan ibadah dan adab terbaik per bulan',
        ]);

        $catL1 = Category::create([
            'name' => 'Terlambat Masuk Sekolah',
            'type' => 'pelanggaran',
            'default_points' => 10,
            'description' => 'Hadir setelah bel masuk berbunyi',
        ]);

        $catL2 = Category::create([
            'name' => 'Seragam Tidak Sesuai Ketentuan',
            'type' => 'pelanggaran',
            'default_points' => 10,
            'description' => 'Atribut seragam tidak lengkap atau tidak rapi',
        ]);

        $catL3 = Category::create([
            'name' => 'Tidak Mengikuti Shalat Berjamaah',
            'type' => 'pelanggaran',
            'default_points' => 15,
            'description' => 'Tanpa udzur syar\'i meninggalkan shalat berjamaah/dhuha',
        ]);

        $catL4 = Category::create([
            'name' => 'Penggunaan HP Tanpa Izin Guru',
            'type' => 'pelanggaran',
            'default_points' => 20,
            'description' => 'Memainkan smartphone di saat KBM tanpa instruksi guru',
        ]);

        // 5. Sample Points
        StudentPoint::create([
            'student_id' => $siswa1->id,
            'teacher_id' => $guru1->id,
            'category_id' => $catP1->id,
            'type' => 'prestasi',
            'title' => 'Juara 1 Olimpiade Matematika Sains Nasional',
            'points' => 100,
            'description' => 'Mewakili Yayasan Izzudin di ajang OSN',
            'date' => now()->subDays(5)->format('Y-m-d'),
        ]);

        StudentPoint::create([
            'student_id' => $siswa1->id,
            'teacher_id' => $guru2->id,
            'category_id' => $catP2->id,
            'type' => 'prestasi',
            'title' => 'Lulus Ujian Tahfidz Juz 30',
            'points' => 50,
            'description' => 'Tasmi\' sekali duduk predikat Mumtaz',
            'date' => now()->subDays(12)->format('Y-m-d'),
        ]);

        StudentPoint::create([
            'student_id' => $siswa2->id,
            'teacher_id' => $guru2->id,
            'category_id' => $catP3->id,
            'type' => 'prestasi',
            'title' => 'Juara 2 Kaligrafi Islami Kota',
            'points' => 50,
            'description' => 'Lomba seni kaligrafi se-kota Palembang',
            'date' => now()->subDays(8)->format('Y-m-d'),
        ]);

        StudentPoint::create([
            'student_id' => $siswa2->id,
            'teacher_id' => $guru1->id,
            'category_id' => $catP4->id,
            'type' => 'prestasi',
            'title' => 'Siswa Berakhlak Mulia & Disiplin Bulan Ini',
            'points' => 25,
            'description' => 'Teladan akhlak dan keaktifan di kelas X-A',
            'date' => now()->subDays(2)->format('Y-m-d'),
        ]);

        StudentPoint::create([
            'student_id' => $siswa3->id,
            'teacher_id' => $guru1->id,
            'category_id' => $catP2->id,
            'type' => 'prestasi',
            'title' => 'Hafal Juz 29 dan 30',
            'points' => 75,
            'description' => 'Setoran hafalan lancar tanpa pengulangan',
            'date' => now()->subDays(15)->format('Y-m-d'),
        ]);

        StudentPoint::create([
            'student_id' => $siswa4->id,
            'teacher_id' => $guru2->id,
            'category_id' => $catP4->id,
            'type' => 'prestasi',
            'title' => 'Duta Perpustakaan & Literasi',
            'points' => 30,
            'description' => 'Membaca dan meresensi lebih dari 10 buku islami',
            'date' => now()->subDays(4)->format('Y-m-d'),
        ]);

        // Pelanggaran samples
        StudentPoint::create([
            'student_id' => $siswa5->id,
            'teacher_id' => $guru1->id,
            'category_id' => $catL1->id,
            'type' => 'pelanggaran',
            'title' => 'Terlambat Masuk Jam Pertama',
            'points' => 10,
            'description' => 'Terlambat 20 menit saat jam pelajaran pertama',
            'date' => now()->subDays(1)->format('Y-m-d'),
        ]);

        StudentPoint::create([
            'student_id' => $siswa5->id,
            'teacher_id' => $guru1->id,
            'category_id' => $catL2->id,
            'type' => 'pelanggaran',
            'title' => 'Kaos Kaki Tidak Sesuai Aturan',
            'points' => 10,
            'description' => 'Memakai kaos kaki warna-warni saat upacara',
            'date' => now()->subDays(3)->format('Y-m-d'),
        ]);

        StudentPoint::create([
            'student_id' => $siswa3->id,
            'teacher_id' => $guru2->id,
            'category_id' => $catL1->id,
            'type' => 'pelanggaran',
            'title' => 'Terlambat Masuk Kelas',
            'points' => 10,
            'description' => 'Terlambat tiba di sekolah',
            'date' => now()->subDays(7)->format('Y-m-d'),
        ]);
    }
}
