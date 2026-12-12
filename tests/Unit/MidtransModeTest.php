<?php

namespace Tests\Unit;

use App\Services\Midtrans;
use Tests\TestCase;

class MidtransModeTest extends TestCase
{
    private function useEnv(string $env, bool|string|null $override = null): Midtrans
    {
        $this->app['env'] = $env;
        config(['services.midtrans.is_production' => $override]);

        return new Midtrans();
    }

    public function test_local_uses_sandbox(): void
    {
        $this->assertFalse($this->useEnv('local')->isProduction());
    }

    public function test_production_env_uses_production(): void
    {
        $this->assertTrue($this->useEnv('production')->isProduction());
    }

    public function test_empty_setting_follows_app_env(): void
    {
        $this->app['env'] = 'production';
        config(['services.midtrans.is_production' => '']); // MIDTRANS_IS_PRODUCTION= (kosong)

        $this->assertTrue((new Midtrans())->isProduction());
    }

    public function test_explicit_setting_overrides_app_env(): void
    {
        $this->assertFalse($this->useEnv('production', false)->isProduction());
        $this->assertTrue($this->useEnv('local', true)->isProduction());
    }
}
