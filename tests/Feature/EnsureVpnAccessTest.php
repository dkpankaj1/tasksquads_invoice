<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class EnsureVpnAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('vpn')->get('/_test/vpn', fn () => 'allowed');
    }

    public function test_allows_all_requests_when_no_ips_are_configured(): void
    {
        config(['vpn.allowed_ips' => []]);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.50'])
            ->get('/_test/vpn')
            ->assertOk()
            ->assertSee('allowed');
    }

    public function test_allows_request_from_allowed_ip(): void
    {
        config(['vpn.allowed_ips' => ['203.0.113.10']]);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->get('/_test/vpn')
            ->assertOk();
    }

    public function test_allows_request_from_allowed_cidr_range(): void
    {
        config(['vpn.allowed_ips' => ['10.8.0.0/24']]);

        $this->withServerVariables(['REMOTE_ADDR' => '10.8.0.42'])
            ->get('/_test/vpn')
            ->assertOk();
    }

    public function test_allows_ipv6_request_from_allowed_range(): void
    {
        config(['vpn.allowed_ips' => ['2001:db8::/32']]);

        $this->withServerVariables(['REMOTE_ADDR' => '2001:db8::1'])
            ->get('/_test/vpn')
            ->assertOk();
    }

    public function test_blocks_request_from_disallowed_ip_with_403(): void
    {
        config(['vpn.allowed_ips' => ['10.8.0.0/24']]);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.50'])
            ->get('/_test/vpn')
            ->assertForbidden();
    }

    public function test_vpn_middleware_protects_application_routes(): void
    {
        config(['vpn.allowed_ips' => ['10.8.0.0/24']]);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.50'])
            ->get('/login')
            ->assertForbidden();
    }
}
