<?php

namespace Tests\Feature;

use App\Models\Bpjs;
use App\Models\Divisi;
use App\Models\Keluarga;
use App\Models\RiwayatKeluarga;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SisforBpjsWorkflowTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_unauthenticated_dashboard_request_redirects_to_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_create_division_and_persist_it(): void
    {
        $this->seed();
        $admin = User::query()->where('username', 'admin.sdm')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('resources.store', 'divisi'), ['nama_divisi' => 'Riset Produk']);

        $response->assertRedirect(route('resources.index', 'divisi'));
        $this->assertDatabaseHas('divisi', ['nama_divisi' => 'Riset Produk']);
    }

    public function test_admin_can_update_and_delete_a_division(): void
    {
        $this->seed();
        $admin = User::query()->where('username', 'admin.sdm')->firstOrFail();
        $division = Divisi::query()->create(['nama_divisi' => 'Unit Sementara']);

        $this->actingAs($admin)->put(route('resources.update', ['resource' => 'divisi', 'id' => $division->id_divisi]), [
            'nama_divisi' => 'Unit Layanan',
        ])->assertRedirect(route('resources.index', 'divisi'));
        $this->assertDatabaseHas('divisi', ['id_divisi' => $division->id_divisi, 'nama_divisi' => 'Unit Layanan']);

        $this->from(route('resources.index', 'divisi'))
            ->delete(route('resources.destroy', ['resource' => 'divisi', 'id' => $division->id_divisi]))
            ->assertRedirect(route('resources.index', 'divisi'));
        $this->assertDatabaseMissing('divisi', ['id_divisi' => $division->id_divisi]);
    }

    public function test_family_list_status_filter_returns_matching_records(): void
    {
        $this->seed();
        $admin = User::query()->where('username', 'admin.sdm')->firstOrFail();
        Keluarga::query()->create([
            'nip' => 'PG001',
            'nama' => 'Nadia Pratama',
            'hubungan' => 'Anak',
            'status_aktif' => false,
            'tanggal_mulai_aktif' => '2025-01-01',
            'tanggal_akhir_aktif' => '2025-12-31',
        ]);

        $response = $this->actingAs($admin)->get(route('resources.index', ['resource' => 'keluarga', 'status' => 0]));

        $response->assertOk()->assertSee('Nadia Pratama')->assertDontSee('Dina Pratama');
    }

    public function test_leadership_cannot_open_admin_data_management(): void
    {
        $this->seed();
        $leadership = User::query()->where('username', 'pimpinan')->firstOrFail();

        $response = $this->actingAs($leadership)->get(route('resources.index', 'pegawai'));

        $response->assertForbidden();
    }

    public function test_admin_can_calculate_and_save_monthly_premium_as_draft(): void
    {
        $this->seed();
        $admin = User::query()->where('username', 'admin.sdm')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('premi.store'), [
            'nip' => 'PG001',
            'periode' => '2026-12',
            'biaya_tambahan' => 0,
        ]);

        $response->assertRedirect(route('premi.index', ['periode' => '2026-12']));
        $this->assertDatabaseHas('bpjs', [
            'nip' => 'PG001',
            'periode' => '2026-12',
            'jumlah_tanggungan' => 3,
            'total_premi' => 300000,
            'subsidi_perusahaan' => 180000,
            'potongan_pegawai' => 120000,
            'status_proses' => 'draft',
        ]);
    }

    public function test_leadership_can_read_reports_but_cannot_change_profile_password_without_current_password(): void
    {
        $this->seed();
        $leadership = User::query()->where('username', 'pimpinan')->firstOrFail();

        $this->actingAs($leadership)->get(route('reports.show', ['code' => 'O-09', 'periode' => '2026-11']))->assertOk();
        $this->put(route('profile.update'), [
            'current_password' => 'incorrect',
            'password' => 'long-password-123',
            'password_confirmation' => 'long-password-123',
        ])->assertSessionHasErrors('current_password');
    }

    public function test_final_premium_cannot_be_recalculated(): void
    {
        $this->seed();
        $admin = User::query()->where('username', 'admin.sdm')->firstOrFail();
        $finalPremium = Bpjs::query()->where('periode', '2026-11')->where('nip', 'PG001')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('premi.store'), [
            'nip' => $finalPremium->nip,
            'periode' => $finalPremium->periode,
        ]);

        $response->assertConflict();
        $this->assertSame('final', $finalPremium->fresh()->status_proses);
    }

    public function test_admin_can_record_a_birth_and_create_the_active_family_member(): void
    {
        $this->seed();
        $admin = User::query()->where('username', 'admin.sdm')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('resources.store', 'perubahan-keluarga'), [
            'nip' => 'PG001',
            'jenis_perubahan' => 'Kelahiran',
            'nama' => 'Nara Pratama',
            'hubungan' => 'Anak',
            'tanggal_perubahan' => '2026-11-27',
            'keterangan' => 'Pencatatan kelahiran.',
        ]);

        $response->assertRedirect(route('resources.index', 'perubahan-keluarga'));
        $this->assertDatabaseHas('keluarga', [
            'nip' => 'PG001',
            'nama' => 'Nara Pratama',
            'status_aktif' => true,
        ]);
        $familyMember = Keluarga::query()->where('nip', 'PG001')->where('nama', 'Nara Pratama')->firstOrFail();
        $this->assertSame('2026-11-27', $familyMember->tanggal_mulai_aktif->toDateString());
        $history = RiwayatKeluarga::query()->where('id_keluarga', $familyMember->id_keluarga)->firstOrFail();
        $this->assertSame('Kelahiran', $history->jenis_perubahan);
        $this->assertSame('2026-11-27', $history->tanggal_perubahan->toDateString());
    }

    public function test_backdated_family_termination_keeps_earlier_period_premium_eligible(): void
    {
        $this->seed();
        $admin = User::query()->where('username', 'admin.sdm')->firstOrFail();
        $partnerId = Keluarga::query()->where('nip', 'PG001')->where('nama', 'Dina Pratama')->value('id_keluarga');

        $this->actingAs($admin)->post(route('resources.store', 'perubahan-keluarga'), [
            'nip' => 'PG001',
            'id_keluarga' => $partnerId,
            'jenis_perubahan' => 'Perceraian',
            'tanggal_perubahan' => '2026-11-20',
        ])->assertRedirect(route('resources.index', 'perubahan-keluarga'));

        $this->post(route('premi.store'), [
            'nip' => 'PG001',
            'periode' => '2026-10',
            'biaya_tambahan' => 0,
        ])->assertRedirect(route('premi.index', ['periode' => '2026-10']));

        $this->assertDatabaseHas('bpjs', [
            'nip' => 'PG001',
            'periode' => '2026-10',
            'jumlah_tanggungan' => 2,
            'total_premi' => 200000,
        ]);
    }

    public function test_all_report_pages_and_dashboard_render_from_seeded_data(): void
    {
        $this->seed();
        $admin = User::query()->where('username', 'admin.sdm')->firstOrFail();
        $this->actingAs($admin)->get(route('dashboard', ['periode' => '2026-11']))->assertOk();

        foreach (range(1, 9) as $number) {
            $code = 'O-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $this->get(route('reports.show', ['code' => $code, 'periode' => '2026-11']))->assertOk();
        }

        foreach (['divisi', 'jabatan', 'tarif', 'golongan', 'pegawai', 'keluarga', 'perubahan-keluarga', 'klaim', 'naik-kelas', 'tagihan-rs'] as $resource) {
            $this->get(route('resources.index', $resource))->assertOk();
        }
        $this->get(route('premi.index', ['periode' => '2026-11']))->assertOk();
        $this->get(route('potongan.index', ['periode' => '2026-11']))->assertOk();
        $premium = Bpjs::query()->where('nip', 'PG001')->where('periode', '2026-11')->firstOrFail();
        $this->get(route('potongan.slip', $premium))->assertOk();
    }
}
