<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test chỉ tác giả mới có thể sửa bài viết
     */
    public function test_only_owner_can_edit_article(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        
        $article = Article::factory()->create([
            'user_id' => $owner->id,
            'title' => 'Test Article',
            'body' => 'Test body content',
        ]);

        // Chủ sở hữu có thể truy cập edit
        $response = $this->actingAs($owner)->get("/articles/{$article->id}/edit");
        $response->assertStatus(200);

        // Người dùng khác không thể truy cập edit
        $response = $this->actingAs($otherUser)->get("/articles/{$article->id}/edit");
        $response->assertStatus(403);
    }

    /**
     * Test chỉ tác giả mới có thể xóa bài viết
     */
    public function test_only_owner_can_delete_article(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        
        $article = Article::factory()->create([
            'user_id' => $owner->id,
            'title' => 'Test Article',
            'body' => 'Test body content',
        ]);

        // Người dùng khác không thể xóa
        $response = $this->actingAs($otherUser)->delete("/articles/{$article->id}");
        $response->assertStatus(403);

        // Chủ sở hữu có thể xóa
        $response = $this->actingAs($owner)->delete("/articles/{$article->id}");
        $response->assertStatus(302);
        
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    /**
     * Test admin có thể truy cập khu vực quản trị
     */
    public function test_admin_can_access_admin_area(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    /**
     * Test người dùng thường không thể truy cập khu vực quản trị
     */
    public function test_regular_user_cannot_access_admin_area(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        
        $response = $this->actingAs($user)->get('/admin/dashboard');
        $response->assertStatus(403);
    }
}

