<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with real classes & students (no dummy points).
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Administrator Izzuddin',
            'username' => 'admin',
            'email' => 'admin@izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // 2. Akun Guru / Asatidz
        User::create([
            'name' => 'Ust. Ahmad Fauzi, S.Pd',
            'username' => 'guru1',
            'email' => 'ahmad.fauzi@izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'nip' => '198501012010011001',
            'phone' => '081234567891',
        ]);

        User::create([
            'name' => 'Usth. Siti Maryam, S.Pd.I',
            'username' => 'guru2',
            'email' => 'siti.maryam@izzudin.sch.id',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'nip' => '199002022015022002',
            'phone' => '081234567892',
        ]);

        // 3. Data Resmi Kelas & Siswa SMA IT Izzuddin Palembang
        $classesData = [
            [
                'name' => 'X Al Farabi',
                'homeroom_teacher' => 'Miranti Dwi Anggraini, S.Pd. - Subur Santoso, S.Sos.I., M.Pd.',
                'students' => [
                    'Abdurrahman Azzaki',
                    'Farhan Ilyas',
                    'Farras Hilmiansyah',
                    'Fatan Al-Hotam',
                    'M. Afarizi',
                    'M. Hanif Solihin',
                    'M. Raihan Azizi',
                    'M. Zaki Abdurrahman',
                    'Maulana Hidaya Tullah',
                    'Mgs Muhammad Abduh Al Afghani',
                    'Muhammad Al-Farel Haryadi',
                    'Muhammad Ariq Rabbani',
                    'Muhammad Fachri Maheza',
                    'Muhammad Hafidz',
                    'Muhammad Haikal Perdana',
                    'Muhammad Rafif Dzikri',
                    'Muhammad Sayid Luthfi',
                    'Muhammad Ubaidillah',
                    'Yafiq Nadim Rafif',
                    'Yazid Mirza Ukail',
                ],
            ],
            [
                'name' => 'X Al Kindi',
                'homeroom_teacher' => 'Rosidah, S.Pd. - Mar\'atun Na\'imah, M.Pd.',
                'students' => [
                    'Adinda Rivanny Putri',
                    'Ajeng Maulida',
                    'Atifah Nur Syifa',
                    'Atiqah Farah Salsabila',
                    'Azkia Assyfatul Wafa\'',
                    'Dhasa Putri Nur Ashar',
                    'Farah Adiba Ahmadi',
                    'Farihah Naila Rahmah',
                    'Maryam Dzakirah Sudiono',
                    'Maudina Tri Wirdani',
                    'Nadira Khairunnisa',
                    'Nailah Afifah Athaya',
                    'Rajni Azalia Azura',
                    'Soraya Almahyra',
                    'Syerly Dwi Putri',
                    'Tasya Khairunissa',
                    'Yasmine Nasywa',
                    'Zharifah Aleya Zarlin',
                    'Zafirah adlina Uzma',
                    'Zahra Azalea',
                ],
            ],
            [
                'name' => 'XI Al Biruni',
                'homeroom_teacher' => 'Sutri Patmawati, S.Pd. - Sri Rezeki',
                'students' => [
                    'Abdullah Fairuz Auliya',
                    'Adli Annaufal Mukhtarullah',
                    'Aminah Safira Daraini',
                    'Ashraf Bhakti Satria',
                    'Aulia Al Bunaya',
                    'Aulia Balqis Mulyadi',
                    'Dayyinah Fathinah Raya',
                    'Fajar Aidil Muhammad',
                    'Fidela Nur Alifah',
                    'Khalifatul Putra Irnaldi',
                    'Khansa Athira Malika Putri',
                    'Khoirul Azzam Rasya',
                    'M. Fajrurrahman Al Aswad',
                    'M. Lutfi Khadafi',
                    'M. Paramika Aulia Supermas',
                    'Mecca Aisyah',
                    'Moira Fairish Ramadhani',
                    'Muhammad Al-Rafie',
                    'Muhammad Ibrahim',
                    'Muhammad Mahran Amnan Rasyid',
                    'Muhammad Oziel Wildaf',
                    'Muhammad Ridho Pratama',
                    'Muhammad Sayyid Alhabiburrahman',
                    'Muhammad Yuza Kastara',
                    'Nisa Aini Sifa',
                    'Qanita Mazaya',
                    'Rafifah Azzahra',
                    'Rafli Rahmatullah',
                    'Rizky Al Fadillah',
                    'Rumi Ayubi Fikry',
                    'Safira Callista Azka Sakhiy',
                ],
            ],
            [
                'name' => 'XI Ibnu Batuta',
                'homeroom_teacher' => 'Citra Oktarissa, S.Pd. - Priansyah',
                'students' => [
                    'Afief Abdul Fattah',
                    'Aniqdi Rahmi Atthahirah',
                    'Ardiansyah',
                    'Athifa Shadrina',
                    'Dzaka Raffasya Alfarizqi',
                    'Fakhry A. Fayyadh',
                    'Filia Salma Aqila',
                    'Hafizah Aslamiyah',
                    'KMS. Muhammad Hafizulkirom',
                    'M. Alvino Putra Wijaya',
                    'M. Dzakwan Rozin',
                    'M. Fadel Nataprawira',
                    'M. Ryza Syafi\'ul Umam',
                    'Mesya Putri Awwalliyah',
                    'Muhammad Dzaki Adli Pratama',
                    'Muhammad Farhan Riki Syawali',
                    'Muhammad Ibni Hafiz',
                    'Muhammad Maftukh Burhanul Karim',
                    'Muhammad Rafiq',
                    'Muhammad Rayhan',
                    'Muhammad Rizqi Fathan',
                    'Muhammad Yusuf Qardhawi Hibatillah',
                    'Muhammad Zahran Tajusa',
                    'Rido Anuggrah',
                    'Payyad Zakwan Syabana',
                    'Widad A\'liyah',
                    'M. Dzaky Rabbani',
                ],
            ],
            [
                'name' => 'XII Ibnu Sina',
                'homeroom_teacher' => 'Visri Anida, S.Pd. - Siti Hajar',
                'students' => [
                    'Aisyah Humaira',
                    'Amelda Febriana',
                    'Amri Alauddin',
                    'Deva Fitra Ramadhan',
                    'Dhea Vanyasari',
                    'Fachri Saputra',
                    'Haffafa Aulia Rosyida',
                    'Hanisah Fauziyyah Ghassani',
                    'Ihsanuddin Ayyub',
                    'Khansa Azuma Husien',
                    'Khoirunnisa Qurrota\'aini',
                    'M. Farid Hibatullah',
                    'Muhammad Akbar Ikhwan',
                    'Muhammad Akbar Suwandi',
                    'Muhammad Basith',
                    'Muhammad Fardhan Amarullah',
                    'Muhammad Zaidan Farras',
                    'Nadifa Mutia Raila',
                    'Namira Kamila',
                    'Nyfira Avelin Aisyah Ramadhani',
                    'Queenneisha Ufairah Fitria Hartono',
                    'Rifdah Tazkiyah',
                    'Safa Dwi Azizah',
                    'Sultan Dzaky Al Yasin',
                    'Syahmina Hakim',
                    'Yati Salsabila',
                ],
            ],
            [
                'name' => 'XII Ibnu Khaldun',
                'homeroom_teacher' => 'Dora Asmaini, S.Pd. - M. Feri Ardiansyah',
                'students' => [
                    'Abdurrahman Syafiq',
                    'Akbar Diotamaco',
                    'Al Qathansyah Putra',
                    'Ana Tri Juliani',
                    'Annisa Nurul Karimah',
                    'Ayska Amadita Khairunnisa Winarko',
                    'Brian Al-Azam',
                    'Dita Naila Rahmadani',
                    'Farhan Padillah',
                    'Faris Fathurrahman',
                    'Imamah Ahayya Maulina Prasetyo',
                    'Khaza Khomairoh',
                    'Lyra Ananda Irna Fadhila',
                    'Muhammad Ghaaziy Azfar',
                    'Nugraha Wisudawan',
                    'Ratna Diana Lita',
                    'Salman Alfarisi',
                    'Sulaiman',
                    'Umar Salahuddin Malik',
                    'Zevia Salsabila',
                    'Zidane Akbar Eka Febriand',
                ],
            ],
        ];

        $defaultPassword = Hash::make('password');

        foreach ($classesData as $classIndex => $classItem) {
            SchoolClass::create([
                'name' => $classItem['name'],
                'homeroom_teacher' => $classItem['homeroom_teacher'],
            ]);

            foreach ($classItem['students'] as $studentIndex => $studentName) {
                $nis = sprintf('2026%02d%02d', $classIndex + 1, $studentIndex + 1);
                $baseUsername = Str::slug($studentName, '.');
                $username = $baseUsername;
                $suffix = 1;

                while (User::where('username', $username)->exists()) {
                    $username = $baseUsername . $suffix;
                    $suffix++;
                }

                User::create([
                    'name' => trim($studentName),
                    'username' => $username,
                    'nis' => $nis,
                    'class_name' => $classItem['name'],
                    'role' => 'siswa',
                    'password' => $defaultPassword,
                ]);
            }
        }
    }
}
