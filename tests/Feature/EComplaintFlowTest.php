<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\Role;
use App\Models\ServiceUnit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EComplaintFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_can_submit_complaint_and_automatic_routing_is_recorded(): void
    {
        $pelapor = $this->userWithRole('pelapor');
        $category = $this->category();

        $response = $this->actingAs($pelapor)->post(route('pelapor.complaints.store'), [
            'complaint_category_id' => $category->id,
            'title' => 'Nilai praktikum belum tampil',
            'description' => 'Nilai praktikum belum tampil di sistem akademik setelah batas pengumuman.',
            'location' => 'Portal akademik',
        ]);

        $complaint = Complaint::query()->first();

        $response->assertRedirect(route('pelapor.complaints.show', $complaint));
        $this->assertNotNull($complaint);
        $this->assertStringStartsWith('ECM-', $complaint->ticket_number);
        $this->assertSame('routed', $complaint->status);
        $this->assertSame($category->service_unit_id, $complaint->service_unit_id);
        $this->assertSame(1, $complaint->statusHistories()->count());
    }

    public function test_admin_unit_can_respond_update_status_and_escalate_complaint(): void
    {
        $pelapor = $this->userWithRole('pelapor');
        $admin = $this->userWithRole('admin_unit');
        $manager = $this->userWithRole('manajemen');
        $category = $this->category();

        $complaint = Complaint::query()->create([
            'ticket_number' => 'ECM-20260505-0001',
            'reported_by' => $pelapor->id,
            'complaint_category_id' => $category->id,
            'service_unit_id' => $category->service_unit_id,
            'title' => 'Akun akademik tidak bisa login',
            'description' => 'Akun akademik tidak bisa login sejak pagi.',
            'priority' => 'high',
            'status' => 'routed',
            'submitted_at' => now(),
            'due_at' => now()->addHours(48),
        ]);

        $this->actingAs($admin)->post(route('admin-unit.complaints.responses.store', $complaint), [
            'message' => 'Keluhan sudah diterima dan sedang dicek oleh admin unit.',
            'visibility' => 'public',
            'status_after' => 'in_progress',
        ])->assertRedirect();

        $complaint->refresh();
        $this->assertSame('in_progress', $complaint->status);
        $this->assertSame(1, $complaint->responses()->count());

        $this->actingAs($admin)->post(route('admin-unit.complaints.escalate', $complaint), [
            'to_unit_id' => $category->service_unit_id,
            'escalated_to' => $manager->id,
            'reason' => 'Butuh perhatian manajemen karena mendekati batas SLA.',
        ])->assertRedirect();

        $complaint->refresh();
        $this->assertSame('escalated', $complaint->status);
        $this->assertSame($manager->id, $complaint->assigned_to);
        $this->assertSame(1, $complaint->escalations()->count());
    }

    public function test_role_based_dashboards_are_accessible_to_the_right_users(): void
    {
        $pelapor = $this->userWithRole('pelapor');
        $admin = $this->userWithRole('admin_unit');
        $manajemen = $this->userWithRole('manajemen');
        $superAdmin = $this->userWithRole('super_admin');

        $this->actingAs($pelapor)->get(route('pelapor.dashboard'))->assertOk()->assertSee('Dashboard Keluhan Saya');
        $this->actingAs($admin)->get(route('admin-unit.dashboard'))->assertOk()->assertSee('Monitoring Keluhan Masuk');
        $this->actingAs($manajemen)->get(route('manajemen.dashboard'))->assertOk()->assertSee('Evaluasi Layanan Akademik');
        $this->actingAs($superAdmin)->get(route('super-admin.dashboard'))->assertOk()->assertSee('Konfigurasi Sistem E-Complaint');

        $this->actingAs($pelapor)->get(route('admin-unit.dashboard'))->assertForbidden();
    }

    public function test_super_admin_or_management_controls_category_priority_and_sla(): void
    {
        $manager = $this->userWithRole('manajemen');
        $category = $this->category();
        $unit = $category->serviceUnit;

        $this->actingAs($manager)->patch(route('master.complaint-categories.update', $category), [
            'service_unit_id' => $unit->id,
            'name' => 'Nilai dan KHS',
            'description' => 'Keluhan terkait nilai dan KHS.',
            'priority' => 'urgent',
            'sla_hours' => 12,
            'is_active' => '1',
        ])->assertRedirect(route('master.complaint-categories.index'));

        $category->refresh();

        $this->assertSame('urgent', $category->priority);
        $this->assertSame(12, $category->sla_hours);
    }

    public function test_inactive_user_is_redirected_to_login(): void
    {
        $pelapor = $this->userWithRole('pelapor', ['is_active' => false]);

        $this->actingAs($pelapor)
            ->get(route('pelapor.dashboard'))
            ->assertRedirect(route('login'));
    }

    protected function userWithRole(string $code, array $attributes = []): User
    {
        $role = Role::query()->firstOrCreate(
            ['code' => $code],
            ['name' => str_replace('_', ' ', $code)],
        );

        return User::factory()->create(array_merge([
            'role_id' => $role->id,
        ], $attributes));
    }

    protected function category(): ComplaintCategory
    {
        $unit = ServiceUnit::query()->firstOrCreate(
            ['code' => 'akademik'],
            ['name' => 'Bagian Akademik', 'is_active' => true],
        );

        return ComplaintCategory::query()->firstOrCreate(
            ['code' => 'nilai-khs'],
            [
                'service_unit_id' => $unit->id,
                'name' => 'Nilai dan KHS',
                'priority' => 'high',
                'sla_hours' => 48,
                'is_active' => true,
            ],
        );
    }
}
