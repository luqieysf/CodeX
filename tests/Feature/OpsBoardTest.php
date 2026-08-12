<?php

namespace Tests\Feature;

use App\Models\CyberUser;
use App\Models\Operation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpsBoardTest extends TestCase
{
    use RefreshDatabase;

    protected array $session;

    protected function setUp(): void
    {
        parent::setUp();
        $user = CyberUser::create(['real_name' => 'Op', 'cyber_nickname' => 'op_'.uniqid(), 'password' => bcrypt('x')]);
        $this->session = ['cyber_user_id' => $user->id];
    }

    public function test_page_renders(): void
    {
        $this->withSession($this->session)->get(route('ops-board'))
            ->assertOk()->assertSee('OPS BOARD', false);
    }

    public function test_store_parses_roles_csv_to_array(): void
    {
        $this->withSession($this->session)->from(route('ops-board'))->post(route('ops-board.store'), [
            'name' => 'Extraction',
            'objective' => 'Pull the asset out',
            'roles' => 'hacker, scout , fixer',
            'threat' => 'Critical',
            'status' => 'To Do',
        ])->assertRedirect(route('ops-board'));

        $op = Operation::where('name', 'Extraction')->first();
        $this->assertNotNull($op);
        $this->assertSame(['hacker', 'scout', 'fixer'], $op->roles);
        $this->assertSame('Critical', $op->threat);
    }

    public function test_update_status_moves_operation(): void
    {
        $op = Operation::create(['name' => 'Recon', 'status' => 'To Do', 'threat' => 'Low']);

        $this->withSession($this->session)
            ->post(route('ops-board.update-status', $op->id), ['status' => 'In Progress'])
            ->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('operations', ['id' => $op->id, 'status' => 'In Progress']);
    }

    public function test_destroy_deletes_operation(): void
    {
        $op = Operation::create(['name' => 'Scrub', 'status' => 'Done', 'threat' => 'Low']);

        $this->withSession($this->session)
            ->delete(route('ops-board.destroy', $op->id))
            ->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseMissing('operations', ['id' => $op->id]);
    }
}
