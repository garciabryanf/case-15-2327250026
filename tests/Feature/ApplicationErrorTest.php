<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class ApplicationErrorTest extends TestCase
{
    public function test_missing_pages_show_an_alert(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('role="alert"', false);
    }

    public function test_forbidden_pages_show_an_alert(): void
    {
        Route::get('/error-test/403', fn () => abort(403));

        $this->get('/error-test/403')
            ->assertForbidden()
            ->assertSee('Akses dibatasi')
            ->assertSee('role="alert"', false);
    }

    public function test_a_server_failure_shows_a_public_message_without_internal_details(): void
    {
        config(['app.debug' => false]);
        Route::get('/error-test/500', fn () => throw new RuntimeException('Detail internal pengujian'));

        $this->get('/error-test/500')
            ->assertStatus(500)
            ->assertSee('Aplikasi sedang bermasalah')
            ->assertSee('role="alert"', false)
            ->assertDontSee('Detail internal pengujian');

        $this->getJson('/error-test/500')
            ->assertStatus(500)
            ->assertJsonStructure(['message'])
            ->assertDontSee('Detail internal pengujian');
    }

    public function test_unavailable_service_shows_an_alert(): void
    {
        Route::get('/error-test/503', fn () => abort(503));

        $this->get('/error-test/503')
            ->assertStatus(503)
            ->assertSee('Layanan sementara tidak tersedia')
            ->assertSee('role="alert"', false);
    }
}
