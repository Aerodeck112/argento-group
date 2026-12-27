<?php

namespace Tests\Feature;

use App\Models\SystemUpdate;
use App\Services\Updates\Installer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Actualizările pe hosting partajat: o încercare oprită de server nu mai blochează panoul,
 * iar pachetele programate rulează din cron sau sunt respinse, nu rămân agățate.
 */
class UpdateQueueTest extends TestCase
{
    use RefreshDatabase;

    private array $cleanup = [];

    protected function tearDown(): void
    {
        foreach ($this->cleanup as $path) {
            is_dir($path) ? @rmdir($path) : @unlink($path);
        }
        parent::tearDown();
    }

    private function record(string $status, string $log = ''): SystemUpdate
    {
        return SystemUpdate::create(['version_from' => '0.2.0', 'version_to' => '0.2.2', 'package_sha256' => str_repeat('a', 64),
            'status' => $status, 'log' => $log, 'started_at' => now()->subMinutes(3)]);
    }

    public function test_attempt_killed_by_the_server_is_closed_instead_of_blocking(): void
    {
        $before = $this->record('in_curs', "[10:00:01] Pachet verificat: semnătură argento-release-2026, 10717 fișiere, 945 ștergeri.");
        $during = $this->record('in_curs', "[10:00:01] Pachet verificat.\n[10:02:10] Mod mentenanță activ.");
        $staging = Installer::workDir().'/staging-'.$before->id;
        @mkdir($staging, 0700, true);
        $this->cleanup[] = $staging;

        $this->assertSame(2, app(Installer::class)->sweep());

        $this->assertSame('intrerupt', $before->fresh()->status);
        $this->assertStringContainsString('înainte de orice modificare', $before->fresh()->log);
        $this->assertSame('esuat_critic', $during->fresh()->status);
        $this->assertDirectoryDoesNotExist($staging);
        $this->artisan('argento:updates')->assertSuccessful();
    }

    public function test_running_installation_is_not_touched(): void
    {
        $running = $this->record('in_curs', '[10:00:01] Pachet verificat.');
        $lock = fopen(Installer::workDir().'/install.lock', 'c');
        flock($lock, LOCK_EX);
        try {
            $this->assertSame(0, app(Installer::class)->sweep());
            $this->assertSame('in_curs', $running->fresh()->status);
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public function test_queued_package_waits_while_another_installation_runs(): void
    {
        $queued = $this->record('programat');
        $zip = Installer::workDir().'/programat-'.$queued->id.'.zip';
        file_put_contents($zip, 'nu este o arhivă');
        $this->cleanup[] = $zip;
        $lock = fopen(Installer::workDir().'/install.lock', 'c');
        flock($lock, LOCK_EX);
        try {
            $this->assertNull(app(Installer::class)->runQueued());
            $this->assertSame('programat', $queued->fresh()->status);
            $this->assertFileExists($zip);
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public function test_invalid_queued_package_is_refused_and_removed(): void
    {
        $queued = $this->record('programat');
        $zip = Installer::workDir().'/programat-'.$queued->id.'.zip';
        file_put_contents($zip, 'nu este o arhivă');
        $this->cleanup[] = $zip;

        $this->artisan('argento:updates')->assertSuccessful();

        $this->assertSame('respins', $queued->fresh()->status);
        $this->assertStringContainsString('Respinsă', $queued->fresh()->log);
        $this->assertFileDoesNotExist($zip);
    }

    public function test_files_copied_by_hand_from_cpanel_are_finished_automatically(): void
    {
        $stuck = $this->record('in_curs', '[10:00:01] Pachet verificat.');
        $onDisk = config('argento.version');
        config(['argento.version' => '0.2.0']); // configurarea din cache a versiunii vechi

        $this->artisan('argento:updates')->assertSuccessful();

        $done = SystemUpdate::where('version_to', $onDisk)->where('version_from', '0.2.0')->latest('id')->first();
        $this->assertNotNull($done);
        $this->assertSame('instalat', $done->status);
        $this->assertStringContainsString('copiate manual', $done->log);
        $this->assertStringContainsString('Nicio migrație nouă', $done->log);
        $this->assertSame('intrerupt', $stuck->fresh()->status);
        $this->assertSame($onDisk, config('argento.version'));
        // a doua rulare nu mai găsește nimic de făcut
        $this->assertNull(app(Installer::class)->finishManualUpdate());
    }
}
