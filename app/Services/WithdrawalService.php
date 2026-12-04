<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class WithdrawalService
{
    public const METHODS = [
        'MTN' => 'MTN MoMo',
        'Moov' => 'Moov Money',
        'Celtiis' => 'Celtiis Cash',
    ];

    public function getAvailableBalance(): int
    {
        $confirmed = (float) Order::query()
            ->where('status', 'completed')
            ->sum('total_amount');

        $reserved = (float) Withdrawal::query()
            ->whereIn('status', ['pending', 'approved', 'paid'])
            ->sum('amount');

        return max(0, (int) round($confirmed - $reserved));
    }

    public function create(User $user, int $amount, string $method, string $accountDetails): Withdrawal
    {
        Gate::forUser($user)->authorize('create', Withdrawal::class);

        if (! array_key_exists($method, self::METHODS)) {
            throw ValidationException::withMessages([
                'method' => 'Opérateur invalide.',
            ]);
        }

        if ($amount < 1000) {
            throw ValidationException::withMessages([
                'amount' => 'Le montant minimum est de 1000 FCFA.',
            ]);
        }

        try {
            return Cache::lock('withdrawals.available-balance', 10)
                ->block(5, function () use ($user, $amount, $method, $accountDetails): Withdrawal {
                    return DB::transaction(function () use ($user, $amount, $method, $accountDetails): Withdrawal {
                        $lockedUser = User::query()
                            ->whereKey($user->getKey())
                            ->lockForUpdate()
                            ->firstOrFail();

                        if ($lockedUser->withdrawals()
                            ->whereIn('status', ['pending', 'approved'])
                            ->exists()) {
                            throw ValidationException::withMessages([
                                'amount' => 'Vous avez déjà une demande en cours.',
                            ]);
                        }

                        if ($amount > $this->getAvailableBalance()) {
                            throw ValidationException::withMessages([
                                'amount' => 'Solde insuffisant.',
                            ]);
                        }

                        return $lockedUser->withdrawals()->create([
                            'amount' => $amount,
                            'method' => $method,
                            'account_details' => $accountDetails,
                            'status' => Withdrawal::STATUS_PENDING,
                        ]);
                    });
                });
        } catch (LockTimeoutException) {
            throw ValidationException::withMessages([
                'amount' => 'Une autre demande de retrait est en cours. Réessayez dans quelques instants.',
            ]);
        }
    }
}
