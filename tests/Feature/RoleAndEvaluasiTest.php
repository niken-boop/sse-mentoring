<?php

namespace Tests\Feature;

use App\Models\F002Evaluation;
use App\Models\SseProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAndEvaluasiTest extends TestCase
{
    use RefreshDatabase;

    private function createUsersAndProfiles(): array
    {
        $admin = User::factory()->create([
            'role' => 'admin_hse',
            'jabatan' => 'HSE Coordinator',
        ]);

        $mentorA = User::factory()->create([
            'role' => 'mentor',
            'jabatan' => 'Rig Supt',
        ]);

        $mentorB = User::factory()->create([
            'role' => 'mentor',
            'jabatan' => 'Tool Pusher',
        ]);

        $menteeA = User::factory()->create([
            'role' => 'mentee',
            'jabatan' => 'Rigger',
        ]);

        $menteeB = User::factory()->create([
            'role' => 'mentee',
            'jabatan' => 'Floorman',
        ]);

        $profileA = SseProfile::create([
            'mentee_id' => $menteeA->id,
            'mentor_id' => $mentorA->id,
            'jabatan_sse' => 'Rigger',
            'kontraktor' => 'PT. Patra Drilling Contractor',
            'no_kru' => 'KRU-A',
            'start_sse' => '2026-07-01',
            'status_sse' => 'aktif',
        ]);

        $profileB = SseProfile::create([
            'mentee_id' => $menteeB->id,
            'mentor_id' => $mentorB->id,
            'jabatan_sse' => 'Floorman',
            'kontraktor' => 'PT. Patra Drilling Contractor',
            'no_kru' => 'KRU-B',
            'start_sse' => '2026-07-01',
            'status_sse' => 'aktif',
        ]);

        return compact('admin', 'mentorA', 'mentorB', 'menteeA', 'menteeB', 'profileA', 'profileB');
    }

    public function test_role_based_login_redirect_and_mentee_blocked(): void
    {
        $data = $this->createUsersAndProfiles();

        $this->post('/login', [
            'email' => $data['admin']->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->post('/logout');

        $this->post('/login', [
            'email' => $data['mentorA']->email,
            'password' => 'password',
        ])->assertRedirect(route('mentor.dashboard'));

        $this->post('/logout');

        $this->post('/login', [
            'email' => $data['menteeA']->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_role_middleware_blocks_unauthorized_routes(): void
    {
        $data = $this->createUsersAndProfiles();

        $this->actingAs($data['mentorA'])
            ->get(route('dashboard'))
            ->assertForbidden();

        $this->actingAs($data['mentorA'])
            ->get(route('mentees.index'))
            ->assertForbidden();

        $this->actingAs($data['mentorA'])
            ->get(route('mentors.index'))
            ->assertForbidden();

        $this->actingAs($data['mentorA'])
            ->get(route('mentor.dashboard'))
            ->assertOk()
            ->assertSee('Konfirmasi Logout');

        $this->actingAs($data['admin'])
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Konfirmasi Logout');

        $this->actingAs($data['admin'])
            ->get(route('mentor.dashboard'))
            ->assertForbidden();
    }

    public function test_mentor_cannot_access_or_submit_other_mentors_mentee(): void
    {
        $data = $this->createUsersAndProfiles();

        $this->actingAs($data['mentorA'])
            ->get(route('evaluasi.sse', $data['profileB']->id))
            ->assertForbidden();

        $this->actingAs($data['mentorA'])
            ->post(route('evaluasi.sse.store', $data['profileB']->id), [
                'rekomendasi_status' => 'aktif',
            ])
            ->assertForbidden();

        $this->actingAs($data['mentorA'])
            ->get(route('evaluasi.sse', $data['profileA']->id))
            ->assertOk();
    }

    private array $allPelatihan = [
        'Induksi HES / Safety Orientation',
        'Basic First Aid & CPR',
        'Basic Fire Fighting',
        'Working at Height (WAH)',
        'Confined Space Entry',
        'LOTO (Lock Out Tag Out)',
        'Stop Work Authority (SWA)',
    ];

    public function test_mentor_draft_and_submit_workflow(): void
    {
        $data = $this->createUsersAndProfiles();

        // 1. Mentor saves partial draft (2/7 trainings, 2/4 scores)
        $this->actingAs($data['mentorA'])
            ->post(route('evaluasi.sse.store', $data['profileA']->id), [
                'action' => 'draft',
                'tanggal_evaluasi' => '2026-12-23',
                'pelatihan_mandatory' => ['Induksi HES / Safety Orientation', 'Basic First Aid & CPR'],
                'skor_komunikasi' => 80,
                'skor_k3' => 90,
                'rekomendasi_status' => 'aktif',
                'approval_rig_supt' => 'Injected',
            ])
            ->assertRedirect(route('evaluasi.sse', $data['profileA']->id));

        $draft = F002Evaluation::where('sse_profile_id', $data['profileA']->id)->firstOrFail();

        $this->assertSame($data['mentorA']->id, $draft->evaluator_id);
        $this->assertCount(2, $draft->pelatihan_mandatory);
        $this->assertSame(85, $draft->skor_total);
        $this->assertNull($draft->submitted_at);
        $this->assertNull($draft->approval_rig_supt);
        $this->assertNull($draft->verified_by);
        $this->assertSame('aktif', $data['profileA']->fresh()->status_sse);

        // 2. Mentor cannot submit final without all 7 trainings
        $this->actingAs($data['mentorA'])
            ->post(route('evaluasi.sse.store', $data['profileA']->id), [
                'action' => 'submit',
                'pelatihan_mandatory' => ['Induksi HES / Safety Orientation'],
                'skor_komunikasi' => 80,
                'skor_k3' => 90,
                'skor_teknis' => 85,
                'skor_disiplin' => 85,
                'rekomendasi_status' => 'release',
            ])
            ->assertSessionHasErrors('pelatihan_mandatory');

        // 3. Mentor cannot submit final without all 4 scores
        $this->actingAs($data['mentorA'])
            ->post(route('evaluasi.sse.store', $data['profileA']->id), [
                'action' => 'submit',
                'pelatihan_mandatory' => $this->allPelatihan,
                'skor_komunikasi' => 80,
                'rekomendasi_status' => 'release',
            ])
            ->assertSessionHasErrors('skor_komunikasi');

        // 4. Mentor submits complete evaluation
        $this->actingAs($data['mentorA'])
            ->post(route('evaluasi.sse.store', $data['profileA']->id), [
                'action' => 'submit',
                'tanggal_evaluasi' => '2026-12-23',
                'pelatihan_mandatory' => $this->allPelatihan,
                'skor_komunikasi' => 80,
                'skor_k3' => 90,
                'skor_teknis' => 85,
                'skor_disiplin' => 85,
                'rekomendasi_status' => 'release',
            ])
            ->assertRedirect(route('evaluasi.sse', $data['profileA']->id));

        $submitted = $draft->fresh();
        $this->assertNotNull($submitted->submitted_at);
        $this->assertSame('aktif', $data['profileA']->fresh()->status_sse);

        // 5. Once submitted, Mentor cannot edit again (403)
        $this->actingAs($data['mentorA'])
            ->post(route('evaluasi.sse.store', $data['profileA']->id), [
                'action' => 'draft',
                'rekomendasi_status' => 'aktif',
            ])
            ->assertForbidden();
    }

    public function test_admin_cannot_verify_before_submit_and_verified_evaluation_is_locked(): void
    {
        $data = $this->createUsersAndProfiles();

        $originalCreatedAt = now()->subDays(5)->startOfSecond();

        $evaluation = F002Evaluation::create([
            'sse_profile_id' => $data['profileA']->id,
            'evaluator_id' => $data['mentorA']->id,
            'tanggal_evaluasi' => '2026-12-18',
            'pelatihan_mandatory' => ['Induksi HES / Safety Orientation'],
            'skor_komunikasi' => 80,
            'skor_k3' => 90,
            'rekomendasi_status' => 'aktif',
            'submitted_at' => null,
        ]);
        $evaluation->created_at = $originalCreatedAt;
        $evaluation->save();

        // Admin sees read-only notice before Mentor submits
        $this->actingAs($data['admin'])
            ->get(route('evaluasi.sse', $data['profileA']->id))
            ->assertOk()
            ->assertSee('Menunggu Mentor menyelesaikan dan mengirim evaluasi terlebih dahulu.');

        // Admin rejected if Mentor has not submitted yet
        $this->actingAs($data['admin'])
            ->post(route('evaluasi.sse.store', $data['profileA']->id), [
                'rekomendasi_status' => 'release',
                'approval_rig_supt' => 'Budi Rig Supt',
            ])
            ->assertSessionHasErrors('submitted_at');

        $this->assertNull($evaluation->fresh()->verified_at);

        // Simulate Mentor final submit
        $evaluation->update([
            'pelatihan_mandatory' => $this->allPelatihan,
            'skor_teknis' => 85,
            'skor_disiplin' => 85,
            'skor_total' => 85,
            'rekomendasi_status' => 'release',
            'submitted_at' => now(),
        ]);

        // Admin verifies
        $this->actingAs($data['admin'])
            ->followingRedirects()
            ->post(route('evaluasi.sse.store', $data['profileA']->id), [
                'tanggal_evaluasi' => '2026-12-23',
                'pelatihan_mandatory' => $this->allPelatihan,
                'skor_komunikasi' => 80,
                'skor_k3' => 90,
                'skor_teknis' => 85,
                'skor_disiplin' => 85,
                'rekomendasi_status' => 'release',
                'approval_rig_supt' => 'Budi Rig Supt',
                'approval_wsr' => 'Andi WSR',
                'approval_phr' => 'Siti PHR',
            ])
            ->assertOk()
            ->assertSee('Verifikasi Mentee Berhasil!')
            ->assertSee('Acknowledge')
            ->assertSee('Budi Rig Supt')
            ->assertSee('Andi WSR')
            ->assertSee('Siti PHR');

        $updated = $evaluation->fresh();

        $this->assertSame($data['mentorA']->id, $updated->evaluator_id);
        $this->assertTrue($originalCreatedAt->equalTo($updated->created_at));
        $this->assertSame($data['admin']->id, $updated->verified_by);
        $this->assertNotNull($updated->verified_at);
        $this->assertSame('Budi Rig Supt', $updated->approval_rig_supt);
        $this->assertSame('release', $data['profileA']->fresh()->status_sse);

        // Once verified, BOTH Mentor and Admin are rejected (403) on re-submit
        $this->actingAs($data['mentorA'])
            ->post(route('evaluasi.sse.store', $data['profileA']->id), [
                'action' => 'draft',
                'rekomendasi_status' => 'aktif',
            ])
            ->assertForbidden();

        $this->actingAs($data['admin'])
            ->post(route('evaluasi.sse.store', $data['profileA']->id), [
                'rekomendasi_status' => 'perpanjang',
            ])
            ->assertForbidden();
    }

    public function test_mentee_controller_validates_mentor_role_and_syncs_status(): void
    {
        $data = $this->createUsersAndProfiles();

        // Rejects assigning a mentee user as mentor_id
        $this->actingAs($data['admin'])
            ->post(route('mentees.store'), [
                'name' => 'Mentee Baru',
                'email' => 'baru@sse.test',
                'jabatan_sse' => 'Rigger',
                'kontraktor' => 'PT. Patra Drilling Contractor',
                'mentor_id' => $data['menteeA']->id,
                'start_sse' => '2026-07-01',
            ])
            ->assertSessionHasErrors('mentor_id');

        F002Evaluation::create([
            'sse_profile_id' => $data['profileA']->id,
            'evaluator_id' => $data['mentorA']->id,
            'rekomendasi_status' => 'aktif',
        ]);

        // Updating status_sse on mentee profile syncs f002_evaluations.rekomendasi_status
        $this->actingAs($data['admin'])
            ->put(route('mentees.update', $data['profileA']->id), [
                'name' => $data['menteeA']->name,
                'email' => $data['menteeA']->email,
                'jabatan_sse' => 'Rigger',
                'kontraktor' => 'PT. Patra Drilling Contractor',
                'no_kru' => 'KRU-A',
                'mentor_id' => $data['mentorA']->id,
                'start_sse' => '2026-07-01',
                'status_sse' => 'perpanjang',
            ])
            ->assertRedirect(route('mentees.index'));

        $this->assertSame(
            'perpanjang',
            F002Evaluation::where('sse_profile_id', $data['profileA']->id)->value('rekomendasi_status')
        );
    }

    public function test_admin_and_mentor_dashboards_show_four_stage_progress_and_badges(): void
    {
        $data = $this->createUsersAndProfiles();

        $menteeC = User::factory()->create([
            'role' => 'mentee',
            'jabatan' => 'Derrickman',
        ]);

        $profileC = SseProfile::create([
            'mentee_id' => $menteeC->id,
            'mentor_id' => $data['mentorA']->id,
            'jabatan_sse' => 'Derrickman',
            'kontraktor' => 'PT. Patra Drilling Contractor',
            'no_kru' => 'KRU-C',
            'start_sse' => '2026-07-01',
            'status_sse' => 'aktif',
        ]);

        $menteeD = User::factory()->create([
            'role' => 'mentee',
            'jabatan' => 'Roustabout',
        ]);

        $profileD = SseProfile::create([
            'mentee_id' => $menteeD->id,
            'mentor_id' => $data['mentorA']->id,
            'jabatan_sse' => 'Roustabout',
            'kontraktor' => 'PT. Patra Drilling Contractor',
            'no_kru' => 'KRU-D',
            'start_sse' => '2026-07-01',
            'status_sse' => 'aktif',
        ]);

        // profileA: Menunggu Verifikasi (submitted_at set, verified_at null)
        F002Evaluation::create([
            'sse_profile_id' => $data['profileA']->id,
            'evaluator_id' => $data['mentorA']->id,
            'pelatihan_mandatory' => $this->allPelatihan,
            'skor_total' => 88,
            'rekomendasi_status' => 'release',
            'submitted_at' => now(),
        ]);

        // profileB: Terverifikasi (submitted_at & verified_at set)
        F002Evaluation::create([
            'sse_profile_id' => $data['profileB']->id,
            'evaluator_id' => $data['mentorB']->id,
            'pelatihan_mandatory' => $this->allPelatihan,
            'skor_total' => 92,
            'rekomendasi_status' => 'release',
            'submitted_at' => now()->subHour(),
            'verified_by' => $data['admin']->id,
            'verified_at' => now(),
        ]);

        // profileC: Progres (Draft) (evaluator_id set, submitted_at null)
        F002Evaluation::create([
            'sse_profile_id' => $profileC->id,
            'evaluator_id' => $data['mentorA']->id,
            'pelatihan_mandatory' => ['Induksi HES / Safety Orientation', 'Basic First Aid & CPR', 'Basic Fire Fighting'],
            'skor_total' => 78,
            'rekomendasi_status' => 'aktif',
            'submitted_at' => null,
        ]);

        // profileD: Belum Dimulai (no evaluation record)

        $adminResponse = $this->actingAs($data['admin'])
            ->get(route('dashboard'))
            ->assertOk();

        // Only profileA is submitted & unverified (draft profileC is NOT counted)
        $adminResponse->assertViewHas('menungguVerifikasi', 1);
        $adminResponse->assertSee('Menunggu Verifikasi');
        $adminResponse->assertSee('Terverifikasi');
        $adminResponse->assertSee('Progres (Draft)');
        $adminResponse->assertSee('Belum Dimulai');
        $adminResponse->assertSee('3/7 Pelatihan');
        $adminResponse->assertSee('7/7 Pelatihan');
        $adminResponse->assertSee('78');
        $adminResponse->assertSee('88');
        $adminResponse->assertSee('92');

        $mentorResponse = $this->actingAs($data['mentorA'])
            ->get(route('mentor.dashboard'))
            ->assertOk();

        $mentorResponse->assertSee('3/7 Pelatihan');
        $mentorResponse->assertSee('Draft');
        $mentorResponse->assertSee('Menunggu Admin');
        $mentorResponse->assertSee('Belum Dimulai');
    }

    public function test_security_hardening_duplicate_trainings_rate_limit_and_safe_json_views(): void
    {
        $data = $this->createUsersAndProfiles();

        // 1. Duplicate pelatihan_mandatory cannot bypass 7-item requirement
        $this->actingAs($data['mentorA'])
            ->post(route('evaluasi.sse.store', $data['profileA']->id), [
                'action' => 'submit',
                'pelatihan_mandatory' => array_fill(0, 7, 'Induksi HES / Safety Orientation'),
                'skor_komunikasi' => 80,
                'skor_k3' => 90,
                'skor_teknis' => 85,
                'skor_disiplin' => 85,
                'rekomendasi_status' => 'release',
            ])
            ->assertSessionHasErrors('pelatihan_mandatory');

        // 2. Views render safely when mentee/mentor name contains apostrophe
        $data['menteeA']->update(['name' => "Ma'ruf Santoso"]);
        $this->actingAs($data['admin'])
            ->get(route('mentees.index'))
            ->assertOk()
            ->assertSee("Ma\\u0027ruf Santoso", false);

        $this->actingAs($data['admin'])
            ->get(route('mentors.index'))
            ->assertOk()
            ->assertSee('glass-canvas');

        // 3. Login rate limiter triggers after 5 failed attempts
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $data['admin']->email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => $data['admin']->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
    }
}
