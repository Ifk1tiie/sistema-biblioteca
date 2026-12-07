<?php

use App\Models\Reservation;
use App\Services\LoanSignatureService;
use App\Services\OpenSslDigitalSigner;
use App\Services\ReservationService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('reservations:expire', function (ReservationService $reservations): void {
    $expired = $reservations->expireDue();
    $this->info("Reservas vencidas procesadas: {$expired}");
})->purpose('Libera ejemplares de reservas vencidas sin retiro');

Schedule::command('reservations:expire')->everyMinute()->withoutOverlapping();

Artisan::command('loans:keys', function (OpenSslDigitalSigner $signer): int {
    if ($signer->initialize()) {
        $this->info('Claves de firma generadas en el almacenamiento privado.');
    } else {
        $this->info('Las claves de firma ya están configuradas.');
    }

    return 0;
})->purpose('Configura el par de claves de firma sin reemplazar las claves existentes');

Artisan::command('loans:signature {id} {--sign : Firma un préstamo existente si todavía no tiene firma}', function (LoanSignatureService $signatures): int {
    $loan = Reservation::whereNotNull('loaned_at')->find($this->argument('id'));
    if ($loan === null) {
        $this->error('No se encontró un préstamo con entrega registrada.');

        return 1;
    }

    try {
        $signature = $this->option('sign') ? $signatures->sign($loan) : $loan->signature()->first();
        if ($signature !== null && $signatures->verify($loan, $signature)) {
            $this->info('Firma válida para el préstamo #'.$loan->id.'.');

            return 0;
        }
        $this->error($signature === null ? 'El préstamo aún no tiene firma.' : 'La firma no es válida.');
    } catch (Throwable $exception) {
        report($exception);
        $this->error('No se pudo procesar la firma del préstamo.');
    }

    return 1;
})->purpose('Verifica la firma digital de un préstamo');
