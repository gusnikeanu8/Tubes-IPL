<?php

namespace Tests\Feature;

use App\Models\GajiPensiun;
use App\Models\Pensiunan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HrdBackendTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, string $email, string $name): User
    {
        return User::query()->create([
            'nama' => $name,
            'email' => $email,
            'password' => 'password123',
            'role' => $role,
        ]);
    }

    private function createPensiunan(User $hrd, string $nip, string $name, string $status = 'Aktif'): array
    {
        $user = $this->createUser('pensiunan', $nip.'@example.test', $name);
        $pensiunan = Pensiunan::query()->create([
            'nip' => $nip,
            'nama' => $name,
            'golongan' => 'III/a',
            'tanggal_masuk' => null,
            'tanggal_pensiunan' => null,
            'status' => $status,
            'id_user' => $user->id,
            'id_hrd' => $hrd->id,
        ]);

        return [$pensiunan, $user];
    }

    public function test_dashboard_and_directory_use_database_data_and_require_hrd_role(): void
    {
        $hrd = $this->createUser('hrd', 'hrd@example.test', 'HRD Tester');
        $pensioner = $this->createUser('pensiunan', 'pensioner@example.test', 'Pensioner');
        Pensiunan::query()->create([
            'nip' => '12345001',
            'nama' => 'Ayu Database',
            'golongan' => 'III/a',
            'tanggal_pensiunan' => null,
            'status' => 'Aktif',
            'id_user' => $pensioner->id,
            'id_hrd' => $hrd->id,
        ]);

        $this->get(route('hrd.pensiunan.index'))->assertRedirect(route('login'));
        $this->actingAs($pensioner)->get(route('hrd.pensiunan.index'))->assertForbidden();

        $this->actingAs($hrd)
            ->get(route('dashboard.hrd'))
            ->assertOk()
            ->assertSee('HRD Tester')
            ->assertSee('Total Pensiunan')
            ->assertSee('1');

        $this->actingAs($hrd)
            ->get(route('hrd.pensiunan.index', ['q' => 'Ayu', 'status' => 'Aktif']))
            ->assertOk()
            ->assertSee('Ayu Database')
            ->assertDontSee('Bunga Cempaka');

        $this->actingAs($hrd)
            ->get(route('hrd.pensiunan.index'))
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('action="'.route('hrd.pensiunan.store').'"', false);
    }

    public function test_creating_pensiunan_creates_linked_hashed_account_and_accepts_null_pension_date(): void
    {
        $hrd = $this->createUser('hrd', 'hrd@example.test', 'HRD Tester');
        $response = $this->actingAs($hrd)->post(route('hrd.pensiunan.store'), [
            'nama' => 'Dewi Baru',
            'nip' => '12345002',
            'golongan' => 'III/b',
            'status' => 'Aktif',
            'email' => 'dewi@example.test',
            'password' => 'temporary123',
            'nomor_rekening' => '0123456789',
        ]);

        $response->assertRedirect(route('hrd.pensiunan.index'));
        $response->assertSessionHas('status', 'Data pensiunan berhasil ditambahkan');

        $user = User::query()->where('email', 'dewi@example.test')->firstOrFail();
        $pensiunan = Pensiunan::query()->where('nip', '12345002')->firstOrFail();

        $this->assertSame('pensiunan', $user->role);
        $this->assertTrue(Hash::check('temporary123', DB::table('users')->where('id', $user->id)->value('password')));
        $this->assertSame($user->id, $pensiunan->id_user);
        $this->assertSame($hrd->id, $pensiunan->id_hrd);
        $this->assertNull($pensiunan->tanggal_pensiunan);
        $this->assertNull($pensiunan->tanggal_masuk);
    }

    public function test_directory_update_preserves_nip_status_transition_sets_date_and_rekening_persists(): void
    {
        $hrd = $this->createUser('hrd', 'hrd@example.test', 'HRD Tester');
        [$pensiunan, $user] = $this->createPensiunan($hrd, '12345003', 'Nama Lama');

        $this->actingAs($hrd)
            ->patch(route('hrd.pensiunan.update', ['nip' => $pensiunan->nip]), [
                'nama' => 'Nama Baru',
                'nip' => '99999999',
                'golongan' => 'III/c',
                'status' => 'Aktif',
                'tanggal_pensiunan' => '',
            ])
            ->assertRedirect(route('hrd.pensiunan.index'));

        $pensiunan->refresh();
        $this->assertSame('12345003', $pensiunan->nip);
        $this->assertSame('Nama Baru', $pensiunan->nama);
        $this->assertSame('Nama Baru', $user->fresh()->nama);

        $this->actingAs($hrd)
            ->patch(route('hrd.pensiunan.status', ['nip' => $pensiunan->nip]), ['status' => 'Pensiun'])
            ->assertSessionHas('status', 'Status pensiunan berhasil diperbarui');
        $this->assertSame(today()->toDateString(), $pensiunan->fresh()->tanggal_pensiunan->toDateString());

        $this->actingAs($hrd)
            ->patch(route('hrd.rekening.update', ['nip' => $pensiunan->nip]), [
                'nama_bank' => 'Bank Mandiri',
                'nomor_rekening' => '001234567890',
                'nama_pemilik_rekening' => 'Nama Baru',
            ])
            ->assertSessionHas('status', 'Data rekening berhasil diperbarui');

        $this->assertSame('001234567890', $pensiunan->fresh()->nomor_rekening);
        $this->actingAs($hrd)
            ->get(route('hrd.rekening.index', ['q' => 'Mandiri', 'nip' => $pensiunan->nip]))
            ->assertOk()
            ->assertSee('001234567890');

        $this->actingAs($hrd)
            ->patch(route('hrd.rekening.update', ['nip' => $pensiunan->nip]), [
                'nama_bank' => '',
                'nomor_rekening' => '',
                'nama_pemilik_rekening' => '',
            ])
            ->assertSessionHas('status', 'Data rekening berhasil diperbarui');
        $this->assertNull($pensiunan->fresh()->nomor_rekening);
    }

    public function test_deletion_is_blocked_for_referenced_records_and_removes_unreferenced_account(): void
    {
        $hrd = $this->createUser('hrd', 'hrd@example.test', 'HRD Tester');
        [$linked, $linkedUser] = $this->createPensiunan($hrd, '12345004', 'Terkait');
        GajiPensiun::query()->create([
            'nip' => $linked->nip,
            'jabatan' => 'Staf',
            'pokok' => '1000000.00',
            'tunjangan' => '0.00',
            'total' => '1000000.00',
        ]);

        $this->actingAs($hrd)
            ->delete(route('hrd.pensiunan.destroy', ['nip' => $linked->nip]))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('pensiunan', ['nip' => $linked->nip]);
        $this->assertDatabaseHas('users', ['id' => $linkedUser->id]);

        [$unlinked, $unlinkedUser] = $this->createPensiunan($hrd, '12345005', 'Tidak Terkait');
        $this->actingAs($hrd)
            ->delete(route('hrd.pensiunan.destroy', ['nip' => $unlinked->nip]))
            ->assertSessionHas('status', 'Data pensiunan berhasil dihapus');
        $this->assertDatabaseMissing('pensiunan', ['nip' => $unlinked->nip]);
        $this->assertDatabaseMissing('users', ['id' => $unlinkedUser->id]);
    }

    public function test_creation_and_rekening_validate_unique_identity_and_numeric_account_number(): void
    {
        $hrd = $this->createUser('hrd', 'hrd@example.test', 'HRD Tester');
        [$pensiunan] = $this->createPensiunan($hrd, '12345006', 'Sudah Ada');

        $this->actingAs($hrd)
            ->from(route('hrd.pensiunan.index'))
            ->post(route('hrd.pensiunan.store'), [
                'nama' => 'Duplikat',
                'nip' => $pensiunan->nip,
                'golongan' => 'III/a',
                'status' => 'Aktif',
                'email' => 'lain@example.test',
                'password' => 'temporary123',
                'nomor_rekening' => 'ABC123',
            ])
            ->assertSessionHasErrorsIn('tambahData', ['nip', 'nomor_rekening']);

        $this->actingAs($hrd)
            ->from(route('hrd.rekening.index'))
            ->patch(route('hrd.rekening.update', ['nip' => $pensiunan->nip]), [
                'nama_bank' => 'BRI',
                'nomor_rekening' => '12-34',
                'nama_pemilik_rekening' => 'Sudah Ada',
            ])
            ->assertSessionHasErrorsIn('ubahRekening', ['nomor_rekening']);
    }
}
