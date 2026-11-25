<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\StudentPoint;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class IzzudinSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_display_page_is_accessible(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('YAYASAN IZZUDIN');
        $response->assertSee('Papan Bintang Prestasi Siswa');
        $response->assertSee('Monitoring Ketertiban Siswa');
    }

    public function test_student_detail_page_is_accessible(): void
    {
        $student = User::where('role', 'siswa')->first();
        $this->assertNotNull($student);

        $response = $this->get(route('display.student', $student->id));
        $response->assertStatus(200);
        $response->assertSee($student->name);
        $response->assertSee((string) $student->nis);
    }

    public function test_login_as_guru(): void
    {
        $response = $this->post('/login', [
            'login_id' => 'guru1',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('guru.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_login_as_admin(): void
    {
        $response = $this->post('/login', [
            'login_id' => 'admin',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_login_as_siswa(): void
    {
        $response = $this->post('/login', [
            'login_id' => '2026001',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('siswa.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_guru_can_create_point_manually(): void
    {
        $guru = User::where('role', 'guru')->first();
        $student = User::where('role', 'siswa')->first();

        $response = $this->actingAs($guru)->post(route('guru.points.store'), [
            'student_id' => $student->id,
            'type' => 'prestasi',
            'title' => 'Juara 1 Lomba Pidato Bahasa Arab',
            'points' => 80,
            'date' => now()->toDateString(),
            'description' => 'Tingkat Provinsi',
        ]);

        $response->assertRedirect(route('guru.points.index', ['type' => 'prestasi']));
        $this->assertDatabaseHas('student_points', [
            'student_id' => $student->id,
            'teacher_id' => $guru->id,
            'title' => 'Juara 1 Lomba Pidato Bahasa Arab',
            'points' => 80,
        ]);
    }

    public function test_guru_can_upload_csv_points(): void
    {
        $guru = User::where('role', 'guru')->first();
        $student = User::where('role', 'siswa')->first();

        $csvContent = "NIS Siswa,Nama Prestasi,Poin,Tanggal,Keterangan\n";
        $csvContent .= "{$student->nis},Juara 1 Robotik Islam,90,2026-11-13,Kompetisi Nasional\n";

        $file = UploadedFile::fake()->createWithContent('prestasi.csv', $csvContent);

        $response = $this->actingAs($guru)->post(route('guru.upload.process'), [
            'excel_file' => $file,
            'type' => 'prestasi',
        ]);

        $response->assertRedirect(route('guru.points.index', ['type' => 'prestasi']));
        $this->assertDatabaseHas('student_points', [
            'student_id' => $student->id,
            'title' => 'Juara 1 Robotik Islam',
            'points' => 90,
        ]);
    }

    public function test_admin_can_manage_students(): void
    {
        $admin = User::where('role', 'admin')->first();

        // 1. Create student
        $response = $this->actingAs($admin)->post(route('admin.students.store'), [
            'name' => 'Siswa Baru Izzudin',
            'nis' => '2026999',
            'class_name' => 'X-B',
            'gender' => 'L',
            'phone' => '08129999999',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.students.index'));
        $this->assertDatabaseHas('users', [
            'nis' => '2026999',
            'name' => 'Siswa Baru Izzudin',
        ]);

        // 2. Update student
        $newStudent = User::where('nis', '2026999')->first();
        $response = $this->actingAs($admin)->put(route('admin.students.update', $newStudent->id), [
            'name' => 'Siswa Baru Izzudin Updated',
            'nis' => '2026999',
            'class_name' => 'X-C',
            'gender' => 'L',
        ]);

        $response->assertRedirect(route('admin.students.index'));
        $this->assertDatabaseHas('users', [
            'id' => $newStudent->id,
            'name' => 'Siswa Baru Izzudin Updated',
            'class_name' => 'X-C',
        ]);

        // 3. Delete student
        $response = $this->actingAs($admin)->delete(route('admin.students.destroy', $newStudent->id));
        $response->assertRedirect(route('admin.students.index'));
        $this->assertDatabaseMissing('users', ['id' => $newStudent->id]);
    }
}
