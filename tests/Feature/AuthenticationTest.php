<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test đăng nhập thành công
     */
    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
    }

    /**
     * Test đăng nhập thất bại với email không tồn tại
     */
    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'password',
        ]);

        $this->assertGuest();
    }

    /**
     * Test route bảo vệ redirect về login khi chưa đăng nhập
     */
    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/articles/create');
        
        $response->assertRedirect('/login');
    }

    /**
     * Test authenticated user có thể truy cập trang create
     */
    public function test_authenticated_user_can_access_create_article(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/articles/create');
        
        $response->assertStatus(200);
    }
}

