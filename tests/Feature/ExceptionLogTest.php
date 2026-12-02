<?php

namespace Tests\Feature;

use App\Models\ExceptionLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class ExceptionLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_unhandled_exception_is_persisted(): void
    {
        Route::get('/_boom', fn () => throw new RuntimeException('fallo forzado'));

        $user = User::factory()->create();

        $this->actingAs($user)->get('/_boom')->assertStatus(500);

        $log = ExceptionLog::first();

        $this->assertNotNull($log);
        $this->assertSame('fallo forzado', $log->message);
        $this->assertSame(RuntimeException::class, $log->class);
        $this->assertSame($user->id, $log->user_id);
        $this->assertStringContainsString('/_boom', $log->url);
        $this->assertNotEmpty($log->trace);
        $this->assertGreaterThan(0, $log->line);
    }

    public function test_not_found_is_not_logged(): void
    {
        $this->get('/no-existe')->assertNotFound();

        $this->assertSame(0, ExceptionLog::count());
    }

    public function test_logger_does_not_recurse_when_storage_fails(): void
    {
        \Illuminate\Support\Facades\Schema::drop('exceptions');

        ExceptionLog::record(new RuntimeException('sin tabla'));

        $this->assertTrue(true);
    }
}
