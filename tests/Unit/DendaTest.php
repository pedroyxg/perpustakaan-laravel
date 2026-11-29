<?php

namespace Tests\Unit;

use App\Models\Peminjaman;
use Tests\TestCase;

class DendaTest extends TestCase
{
    public function test_tepat_waktu_tidak_didenda(): void
    {
        $this->assertSame(0, Peminjaman::hitungDenda('2026-11-17', '2026-11-17'));
        $this->assertSame(0, Peminjaman::hitungDenda('2026-11-17', '2026-11-10'));
    }

    public function test_terlambat_dikali_tarif_per_hari(): void
    {
        $this->assertSame(3000, Peminjaman::hitungDenda('2026-11-17', '2026-11-20'));
    }
}
