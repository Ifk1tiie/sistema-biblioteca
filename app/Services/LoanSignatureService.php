<?php

namespace App\Services;

use App\Contracts\DigitalSigner;
use App\Models\LoanSignature;
use App\Models\Reservation;
use LogicException;

class LoanSignatureService
{
    public function __construct(private DigitalSigner $signer) {}

    public function sign(Reservation $loan): LoanSignature
    {
        if ($loan->loaned_at === null) {
            throw new LogicException('El préstamo aún no ha sido entregado.');
        }

        $existing = $loan->signature()->first();
        if ($existing !== null) {
            return $existing;
        }

        return $loan->signature()->firstOrCreate([], $this->signer->sign($this->payload($loan)) + [
            'algorithm' => $this->signer->algorithm(),
        ]);
    }

    public function verify(Reservation $loan, LoanSignature $signature): bool
    {
        return $loan->loaned_at !== null && $signature->algorithm === $this->signer->algorithm()
            && $this->signer->verify($this->payload($loan), $signature->signature, $signature->key_fingerprint);
    }

    private function payload(Reservation $loan): string
    {
        return json_encode([
            'version' => 1,
            'reservation_id' => (int) $loan->id,
            'book_id' => (int) $loan->book_id,
            'user_id' => (int) $loan->user_id,
            'borrower_type' => $loan->borrower_type,
            'duration_days' => $loan->duration_days,
            'reserved_at' => $loan->reserved_at->utc()->toIso8601String(),
            'loaned_at' => $loan->loaned_at?->utc()->toIso8601String(),
            'due_at' => $loan->due_at->utc()->toIso8601String(),
        ], JSON_THROW_ON_ERROR);
    }
}
