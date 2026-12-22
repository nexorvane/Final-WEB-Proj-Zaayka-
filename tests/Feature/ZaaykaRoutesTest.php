<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\User;
use Tests\TestCase;

class ZaaykaRoutesTest extends TestCase
{
    public function test_public_pages_return_200(): void
    {
        foreach ([
            '/',
            '/menu',
            '/about',
            '/catering',
            '/gallery',
            '/locations',
            '/blogs',
            '/contact',
            '/cart',
            '/track-order',
            '/login',
            '/register',
            '/reservation',
            '/credits',
        ] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed on GET {$uri}");
        }
    }

    public function test_cart_operations_work_via_ajax_and_post(): void
    {
        $item = MenuItem::where('is_available', true)->firstOrFail();

        $addResponse = $this->withHeaders([
            'X-Requested-With' => 'XMLHttpRequest',
        ])->post('/cart/handle', [
            'action' => 'add',
            'item_id' => $item->id,
            'qty' => 2,
            'ajax' => '1',
        ]);

        $addResponse->assertStatus(200)
            ->assertJson(['ok' => true, 'count' => 2]);

        $this->withHeaders(['X-Requested-With' => '']);

        $this->post('/cart/handle', [
            'action' => 'update',
            'item_id' => $item->id,
            'qty' => 3,
            'redirect' => 'cart',
        ])->assertRedirect('/cart');

        $this->get('/cart')->assertStatus(200)->assertSee($item->name);

        $this->post('/cart/handle', [
            'action' => 'remove',
            'item_id' => $item->id,
            'redirect' => 'cart',
        ])->assertRedirect('/cart');

        $this->post('/cart/handle', [
            'action' => 'clear',
            'redirect' => 'cart',
        ])->assertRedirect('/cart');
    }

    public function test_customer_register_login_and_profile(): void
    {
        $email = 'test_' . uniqid() . '@zaayka.test';

        try {
            $this->post('/register', [
                'name' => 'Test Customer',
                'email' => $email,
                'phone' => '0300-1234567',
                'password' => 'secret123',
                'confirm' => 'secret123',
            ])->assertRedirect('/profile');

            $this->get('/profile')->assertStatus(200)->assertSee('Test Customer');
            $this->get('/logout')->assertRedirect('/');

            $this->post('/login', [
                'email' => $email,
                'password' => 'secret123',
            ])->assertRedirect('/profile');
        } finally {
            User::where('email', $email)->delete();
        }
    }

    public function test_admin_login_and_authenticated_pages_return_200(): void
    {
        $this->get('/admin/login')->assertStatus(200);

        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        foreach ([
            '/admin/dashboard',
            '/admin/orders',
            '/admin/menu',
            '/admin/categories',
            '/admin/gallery',
            '/admin/blogs',
            '/admin/branches',
            '/admin/reviews',
            '/admin/messages',
            '/admin/reservations',
            '/admin/catering',
            '/admin/customers',
            '/admin/settings',
        ] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed on GET {$uri}");
        }

        // Verify admin menu Available and Special toggles work and restore original state
        $item = MenuItem::firstOrFail();
        $origAvail = $item->is_available;
        $origSig = $item->is_signature;

        $this->post('/admin/menu', ['action' => 'toggle', 'item_id' => $item->id])->assertRedirect('/admin/menu');
        $this->assertEquals(!$origAvail, $item->fresh()->is_available);
        $this->post('/admin/menu', ['action' => 'toggle', 'item_id' => $item->id])->assertRedirect('/admin/menu');
        $this->assertEquals($origAvail, $item->fresh()->is_available);

        $this->post('/admin/menu', ['action' => 'signature', 'item_id' => $item->id])->assertRedirect('/admin/menu');
        $this->assertEquals(!$origSig, $item->fresh()->is_signature);
        $this->post('/admin/menu', ['action' => 'signature', 'item_id' => $item->id])->assertRedirect('/admin/menu');
        $this->assertEquals($origSig, $item->fresh()->is_signature);
    }

    public function test_security_headers_and_rate_limiting(): void
    {
        $response = $this->get('/');
        $response->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $email = 'ratelimit_' . uniqid() . '@zaayka.test';
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $email,
                'password' => 'wrongpass',
            ])->assertStatus(302);
        }

        $this->post('/login', [
            'email' => $email,
            'password' => 'wrongpass',
        ])->assertStatus(429);

        $this->post('/login', [
            'email' => 'customer@zaayka.pk',
            'password' => 'password123',
        ])->assertRedirect('/profile');

        $this->get('/profile')->assertStatus(200)->assertSee('Test Customer');
        $this->get('/logout')->assertRedirect('/');

        $this->post('/admin/login', [
            'username' => 'manager',
            'password' => 'password123',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Manager Quick Actions')
            ->assertDontSee('Revenue – Last 7 Days');

        $this->get('/admin/customers')->assertRedirect('/admin/dashboard');
        $this->get('/admin/branches')->assertRedirect('/admin/dashboard');
        $this->get('/admin/settings')->assertStatus(200)->assertDontSee('Website Details');
        $this->post('/admin/settings', ['form' => 'site', 'phone' => '0300-9999999'])
            ->assertRedirect('/admin/settings')
            ->assertSessionHas('error');

        $this->get('/admin/logout')->assertRedirect('/admin/login');
    }
}
