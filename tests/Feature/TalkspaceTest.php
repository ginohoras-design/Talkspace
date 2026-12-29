<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Tests\TestCase;

class TalkspaceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->artisan('migrate')->assertSuccessful();
        $this->seed();
    }

    public function test_forum_flow(): void
    {
        $this->get('/')->assertOk()->assertSee('Добро пожаловать на Talkspace!');
        $this->get('/posts/1')->assertOk();
        $this->get('/posts/create')->assertRedirect('/login');
        $this->flushSession();
        $credentials = ['email' => 'reader@example.test', 'password' => 'test-only-password'];
        $this->post('/register', $credentials + [
            'username' => 'reader',
            'password_confirmation' => $credentials['password'],
        ])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->post('/login', $credentials)->assertRedirect('/');
        $this->assertAuthenticated();
        $this->get('/posts/create')->assertOk();
        $this->post('/posts', ['title' => 'Проверка форума', 'body' => 'Текст темы'])->assertRedirect();
        $post = Post::whereTitle('Проверка форума')->firstOrFail();
        $this->get('/?q=Проверка')->assertOk()->assertSee($post->title);
        $url = '/posts/'.$post->id;
        $this->post($url.'/comments', ['body' => 'Первый ответ'])->assertRedirect();
        $this->get($url)->assertOk()->assertSee('Первый ответ');
        $this->get('/profile/posts')->assertOk()->assertSee($post->title);
    }

    public function test_admin_access(): void
    {
        $this->actingAs(User::whereRole('user')->firstOrFail(), 'backpack');
        $this->get('/admin/user')->assertRedirect();
        $this->actingAs(User::whereRole('admin')->firstOrFail(), 'backpack');
        $this->get('/admin/user')->assertOk();
        $this->get('/admin/post')->assertOk();
    }
}
