<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\DepartmentHead;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\FlyerTemplate;
use App\Models\GuidanceLog;
use App\Models\GuidanceLogComment;
use App\Models\GuidanceLogDocumentLink;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudentSupervisor;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\DegreeLevels;
use App\Support\EventModes;
use App\Support\EventRegistrationStatuses;
use App\Support\EventScheduleTypes;
use App\Support\EventStatuses;
use App\Support\EventTypes;
use App\Support\GuidanceDocumentTypes;
use App\Support\GuidanceLogStatuses;
use App\Support\GuidanceMeetingModes;
use App\Support\SupervisorRoles;
use App\Support\UserRoles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $departments = $this->seedDepartments();
        $programs = $this->seedStudyPrograms();

        $superAdmin = $this->seedUser('Super Admin Fakultas Demo', 'super.admin.fakultas@farmasi-unpad.test');
        $adminKimia = $this->seedUser('Admin Departemen Kimia Demo', 'admin.kimia@farmasi-unpad.test');
        $kepalaKimia = $this->seedUser('Kepala Departemen Kimia Demo', 'kepala.kimia@farmasi-unpad.test');
        $pembimbingKimia = $this->seedUser('Pembimbing Kimia Demo', 'pembimbing.kimia@farmasi-unpad.test');
        $koPembimbingBio = $this->seedUser('Ko-Pembimbing Biologi Demo', 'kopembimbing.bio@farmasi-unpad.test');
        $mahasiswa = $this->seedUser('Mahasiswa S1 Demo', 'mahasiswa.s1@farmasi-unpad.test');
        $viewer = $this->seedUser('Sivitas Viewer Demo', 'viewer.civitas@farmasi-unpad.test');
        $demoCivitas = $this->seedUser('Demo Civitas Farmasi', 'demo.civitas@unpad.test');

        $superAdmin->assignRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        $adminKimia->assignRole(UserRoles::ADMIN_DEPARTEMEN);
        $kepalaKimia->assignRole(UserRoles::KEPALA_DEPARTEMEN);
        $kepalaKimia->assignRole(UserRoles::PEMBIMBING);
        $pembimbingKimia->assignRole(UserRoles::PEMBIMBING);
        $koPembimbingBio->assignRole(UserRoles::PEMBIMBING);
        $mahasiswa->assignRole(UserRoles::MAHASISWA);
        $viewer->assignRole(UserRoles::SIVITAS_VIEWER);
        $demoCivitas->assignRole(UserRoles::SIVITAS_VIEWER);

        FlyerTemplate::query()->updateOrCreate(
            ['code' => 'faculty-neutral-seminar'],
            [
                'name' => 'Faculty Neutral Seminar',
                'description' => 'Template dummy bergaya akademik untuk flyer seminar departemen.',
                'layout_config' => [
                    'format' => 'portrait',
                    'accent' => 'emerald',
                    'show_presenters' => true,
                ],
                'is_active' => true,
                'created_by_user_id' => $superAdmin->id,
            ],
        );

        $kimia = $departments['KIMFAR'];
        $biologi = $departments['BIOFAR'];

        $adminLecturer = $this->seedLecturer(
            user: $adminKimia,
            department: $kimia,
            employeeNumber: '1980000000001',
            nidn: '0000000001',
            name: 'Dosen Admin Kimia Demo',
            email: 'admin.kimia@farmasi-unpad.test',
        );

        $headLecturer = $this->seedLecturer(
            user: $kepalaKimia,
            department: $kimia,
            employeeNumber: '1980000000002',
            nidn: '0000000002',
            name: 'Dosen Kepala Kimia Demo',
            email: 'kepala.kimia@farmasi-unpad.test',
        );

        $primarySupervisor = $this->seedLecturer(
            user: $pembimbingKimia,
            department: $kimia,
            employeeNumber: '1980000000003',
            nidn: '0000000003',
            name: 'Dosen Pembimbing Kimia Demo',
            email: 'pembimbing.kimia@farmasi-unpad.test',
        );

        $coSupervisor = $this->seedLecturer(
            user: $koPembimbingBio,
            department: $biologi,
            employeeNumber: '1980000000004',
            nidn: '0000000004',
            name: 'Dosen Ko-Pembimbing Demo',
            email: 'kopembimbing.bio@farmasi-unpad.test',
        );

        DepartmentAdmin::query()->updateOrCreate(
            [
                'department_id' => $kimia->id,
                'user_id' => $adminKimia->id,
            ],
            ['is_active' => true],
        );

        DepartmentHead::query()->updateOrCreate(
            [
                'department_id' => $kimia->id,
                'lecturer_id' => $headLecturer->id,
            ],
            [
                'starts_at' => now()->startOfYear()->toDateString(),
                'ends_at' => null,
                'is_active' => true,
            ],
        );

        $student = Student::query()->updateOrCreate(
            ['student_number' => '250110260001'],
            [
                'user_id' => $mahasiswa->id,
                'study_program_id' => $programs['S1-FARM']->id,
                'department_id' => $kimia->id,
                'name' => 'Mahasiswa S1 Demo',
                'email' => 'mahasiswa.s1@farmasi-unpad.test',
                'degree_level' => DegreeLevels::S1,
                'cohort_year' => 2026,
                'is_active' => true,
            ],
        );

        StudentSupervisor::query()->updateOrCreate(
            [
                'student_id' => $student->id,
                'lecturer_id' => $primarySupervisor->id,
                'supervisor_role' => SupervisorRoles::PRIMARY,
            ],
            [
                'order_number' => 1,
                'is_active' => true,
            ],
        );

        StudentSupervisor::query()->updateOrCreate(
            [
                'student_id' => $student->id,
                'lecturer_id' => $coSupervisor->id,
                'supervisor_role' => SupervisorRoles::CO_SUPERVISOR,
            ],
            [
                'order_number' => 2,
                'is_active' => true,
            ],
        );

        $adminLecturer->update(['is_active' => true]);

        $openEvent = Event::query()->updateOrCreate(
            ['slug' => 'seminar-mingguan-kimia-farmasi-dummy'],
            [
                'department_id' => $kimia->id,
                'created_by_user_id' => $adminKimia->id,
                'title' => 'Seminar Mingguan Kimia Farmasi Dummy',
                'description' => 'Event dummy untuk alur registrasi seminar.',
                'event_type' => EventTypes::WEEKLY_SEMINAR,
                'schedule_type' => EventScheduleTypes::WEEKLY,
                'mode' => EventModes::HYBRID,
                'location' => 'Ruang Seminar Dummy',
                'zoom_link' => 'https://zoom.example.test/seminar-dummy',
                'starts_at' => now()->addWeek(),
                'ends_at' => now()->addWeek()->addHours(2),
                'registration_opens_at' => now()->subDay(),
                'registration_closes_at' => now()->addDays(3),
                'presenter_quota' => 5,
                'participant_quota' => 100,
                'status' => EventStatuses::OPEN,
            ],
        );

        Event::query()->updateOrCreate(
            ['slug' => 'kuliah-tamu-farmasi-dummy'],
            [
                'department_id' => $kimia->id,
                'created_by_user_id' => $adminKimia->id,
                'title' => 'Kuliah Tamu Farmasi Dummy',
                'description' => 'Event published dummy untuk sivitas login.',
                'event_type' => EventTypes::GUEST_LECTURE,
                'schedule_type' => EventScheduleTypes::SCHEDULED,
                'mode' => EventModes::ONLINE,
                'location' => null,
                'zoom_link' => 'https://zoom.example.test/kuliah-tamu-dummy',
                'starts_at' => now()->addDays(10),
                'ends_at' => now()->addDays(10)->addHours(2),
                'registration_opens_at' => null,
                'registration_closes_at' => null,
                'presenter_quota' => null,
                'participant_quota' => 200,
                'status' => EventStatuses::PUBLISHED,
                'published_at' => now(),
            ],
        );

        EventRegistration::query()->updateOrCreate(
            [
                'event_id' => $openEvent->id,
                'student_id' => $student->id,
            ],
            [
                'submitted_by_user_id' => $mahasiswa->id,
                'title' => 'Presentasi Paper Dummy Mahasiswa',
                'presentation_type' => 'paper',
                'journal_title' => 'Jurnal Dummy Farmasi',
                'journal_url' => 'https://drive.example.test/jurnal-dummy',
                'doi' => '10.0000/dummy.seed',
                'abstract' => 'Abstrak dummy untuk registrasi seminar.',
                'document_drive_link' => 'https://drive.google.com/dummy-document',
                'presentation_drive_link' => 'https://drive.google.com/dummy-presentation',
                'notes' => null,
                'primary_supervisor_id' => $primarySupervisor->id,
                'status' => EventRegistrationStatuses::SUBMITTED,
                'submitted_at' => now(),
            ],
        );

        $guidanceLog = GuidanceLog::query()->updateOrCreate(
            [
                'student_id' => $student->id,
                'topic' => 'Bimbingan Proposal Dummy',
            ],
            [
                'created_by_user_id' => $mahasiswa->id,
                'reviewed_by_lecturer_id' => null,
                'reviewed_by_user_id' => null,
                'meeting_date' => now()->subDays(2)->toDateString(),
                'meeting_mode' => GuidanceMeetingModes::HYBRID,
                'summary' => 'Diskusi dummy mengenai penyusunan proposal dan rencana pengambilan data.',
                'supervisor_direction' => 'Perjelas rumusan masalah dan susun jadwal revisi.',
                'action_items' => 'Revisi bab pendahuluan dan siapkan daftar pustaka terbaru.',
                'deadline' => now()->addWeek()->toDateString(),
                'status' => GuidanceLogStatuses::SUBMITTED,
                'submitted_at' => now()->subDay(),
                'reviewed_at' => null,
                'review_notes' => null,
            ],
        );

        GuidanceLogDocumentLink::query()->updateOrCreate(
            [
                'guidance_log_id' => $guidanceLog->id,
                'title' => 'Draft Proposal Dummy',
            ],
            [
                'document_type' => GuidanceDocumentTypes::DRAFT,
                'drive_url' => 'https://drive.google.com/dummy-guidance-proposal',
                'notes' => 'Link dummy untuk verifikasi UI logbook.',
                'version_label' => 'v1',
            ],
        );

        GuidanceLogComment::query()->updateOrCreate(
            [
                'guidance_log_id' => $guidanceLog->id,
                'user_id' => $pembimbingKimia->id,
            ],
            [
                'lecturer_id' => $primarySupervisor->id,
                'comment' => 'Komentar dummy: arah revisi sudah jelas, lanjutkan perbaikan dokumen.',
                'is_internal' => false,
            ],
        );
    }

    /**
     * @return array<string, Department>
     */
    private function seedDepartments(): array
    {
        $rows = [
            'KIMFAR' => ['name' => 'Departemen Kimia Farmasi'],
            'BIOFAR' => ['name' => 'Departemen Biologi Farmasi'],
            'TEKFAR' => ['name' => 'Departemen Teknologi Farmasi'],
        ];

        return collect($rows)
            ->mapWithKeys(fn (array $row, string $code) => [
                $code => Department::query()->updateOrCreate(
                    ['code' => $code],
                    [
                        'name' => $row['name'],
                        'description' => 'Data dummy '.$row['name'].'.',
                        'is_active' => true,
                    ],
                ),
            ])
            ->all();
    }

    /**
     * @return array<string, StudyProgram>
     */
    private function seedStudyPrograms(): array
    {
        $rows = [
            'S1-FARM' => ['name' => 'Sarjana Farmasi', 'degree_level' => DegreeLevels::S1],
            'S2-FARM' => ['name' => 'Magister Farmasi', 'degree_level' => DegreeLevels::S2],
            'S3-FARM' => ['name' => 'Doktor Farmasi', 'degree_level' => DegreeLevels::S3],
        ];

        return collect($rows)
            ->mapWithKeys(fn (array $row, string $code) => [
                $code => StudyProgram::query()->updateOrCreate(
                    ['code' => $code],
                    [
                        'name' => $row['name'],
                        'degree_level' => $row['degree_level'],
                        'is_active' => true,
                    ],
                ),
            ])
            ->all();
    }

    private function seedUser(string $name, string $email): User
    {
        return User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );
    }

    private function seedLecturer(
        ?User $user,
        Department $department,
        string $employeeNumber,
        string $nidn,
        string $name,
        string $email,
    ): Lecturer {
        return Lecturer::query()->updateOrCreate(
            ['employee_number' => $employeeNumber],
            [
                'user_id' => $user?->id,
                'department_id' => $department->id,
                'nidn' => $nidn,
                'name' => $name,
                'email' => $email,
                'is_active' => true,
            ],
        );
    }
}
