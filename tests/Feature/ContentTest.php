<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_and_regular_accounts_cannot_manage_content(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
        $this->post('/admin/announcements')->assertRedirect('/admin/login');

        $this->actingAs($this->newUser(false))
            ->post('/admin/announcements')
            ->assertForbidden();
    }

    public function test_only_an_administrator_can_sign_in_through_the_admin_form(): void
    {
        $regularUser = $this->newUser(false);

        $this->from('/admin/login')->post('/admin/login', [
            'email' => $regularUser->email,
            'password' => 'classroom-test-password',
        ])->assertSessionHasErrors('email');

        $admin = $this->newUser();
        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'classroom-test-password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk();
        $this->post('/admin/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    #[DataProvider('sections')]
    public function test_an_administrator_can_add_edit_hide_and_delete_entries(
        string $section,
        string $publicPath,
        string $table,
        string $nameField,
        array $form
    ): void {
        $path = '/admin/'.$section;
        $form[$nameField] = 'Classroom practice entry';
        $form['is_published'] = '1';

        $this->actingAs($this->newUser());
        $this->get($path.'/create')->assertOk();
        $this->post($path, [])->assertSessionHasErrors($nameField);
        $this->post($path, $form)->assertRedirect($path);

        $id = DB::table($table)->where($nameField, $form[$nameField])->value('id');
        $this->assertNotNull($id);
        $this->get($path)->assertOk()->assertSee($form[$nameField]);
        $this->get($path.'/'.$id.'/edit')->assertOk()->assertSee($form[$nameField]);
        $this->get($publicPath)->assertOk()->assertSee($form[$nameField]);

        $form[$nameField] = 'Updated practice entry';
        $form['is_published'] = '0';
        $this->put($path.'/'.$id, $form)->assertRedirect($path);
        $this->get($path)->assertOk()->assertSee($form[$nameField]);
        $this->get($publicPath)->assertOk()->assertDontSee($form[$nameField]);
        if ($section === 'announcements') {
            $this->get('/')->assertOk()->assertDontSee($form[$nameField]);
        }

        $this->delete($path.'/'.$id)->assertRedirect($path);
        $this->assertDatabaseMissing($table, ['id' => $id]);
    }

    public static function sections(): array
    {
        return [
            'guides' => ['guides', '/guides', 'guides', 'title', [
                'category' => 'Classroom example', 'content' => 'Practice instructions', 'checklist' => "First item\nSecond item",
            ]],
            'contacts' => ['contacts', '/contacts', 'contacts', 'name', [
                'mobile' => '00000000000',
            ]],
            'evacuation centers' => ['evacuation-centers', '/evacuation', 'evacuation_centers', 'name', [
                'address' => 'Example address', 'capacity' => 50,
            ]],
            'announcements' => ['announcements', '/announcements', 'announcements', 'title', [
                'body' => 'Practice announcement', 'posted_by' => 'Classroom demo',
            ]],
        ];
    }

    private function newUser(bool $admin = true): User
    {
        $user = new User([
            'name' => $admin ? 'Admin' : 'Resident',
            'email' => $admin ? 'admin@example.test' : 'resident@example.test',
            'password' => 'classroom-test-password',
        ]);
        $user->is_admin = $admin;
        $user->save();

        return $user;
    }
}
