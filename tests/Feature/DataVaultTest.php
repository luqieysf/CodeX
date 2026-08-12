<?php

namespace Tests\Feature;

use App\Models\CyberUser;
use App\Models\File;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DataVaultTest extends TestCase
{
    use RefreshDatabase;

    protected array $session;
    protected string $handle;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handle = 'vault_'.uniqid();
        $user = CyberUser::create(['real_name' => 'Keeper', 'cyber_nickname' => $this->handle, 'password' => bcrypt('x')]);
        $this->session = ['cyber_user_id' => $user->id];
    }

    public function test_index_renders(): void
    {
        $this->withSession($this->session)->get(route('datavault.index'))
            ->assertOk()->assertSee('DATA VAULT', false);
    }

    public function test_upload_is_attributed_to_operative(): void
    {
        $upload = UploadedFile::fake()->create('brief.pdf', 120);

        $this->withSession($this->session)->from(route('datavault.index'))
            ->post(route('datavault.store'), ['file' => $upload, 'description' => 'ops brief'])
            ->assertRedirect(route('datavault.index'))
            ->assertSessionHas('success');

        $record = File::where('name', 'brief.pdf')->first();
        $this->assertNotNull($record);
        $this->assertSame($this->handle, $record->user_name, 'upload should be attributed to the operative');

        @unlink(public_path($record->path)); // clean up the moved file
    }

    public function test_add_comment_returns_json(): void
    {
        $file = File::create(['name' => 'f', 'path' => 'uploads/f', 'type' => 'txt', 'version' => 1]);

        $this->withSession($this->session)
            ->post(route('datavault.addComment', $file->id), ['user_name' => $this->handle, 'comment' => 'nice find'])
            ->assertOk()
            ->assertJsonFragment(['comment' => 'nice find', 'user_name' => $this->handle]);

        $this->assertDatabaseHas('comments', ['file_id' => $file->id, 'comment' => 'nice find']);
    }

    public function test_destroy_deletes_record(): void
    {
        $file = File::create(['name' => 'gone', 'path' => 'uploads/missing', 'type' => 'txt', 'version' => 1]);

        $this->withSession($this->session)->from(route('datavault.index'))
            ->delete(route('datavault.destroy', $file->id))
            ->assertRedirect(route('datavault.index'));

        $this->assertDatabaseMissing('files', ['id' => $file->id]);
    }
}
