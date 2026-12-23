<?php

declare(strict_types=1);

namespace Marchenkovma\LaravelKeycloak\Events;

use Marchenkovma\LaravelKeycloak\Enums\SignInFailure;

/**
 * Вход через Keycloak не состоялся: для журнала безопасности проекта.
 * Удавшийся вход сообщает Illuminate\Auth\Events\Login.
 */
final readonly class SignInFailed
{
    public function __construct(
        public SignInFailure $reason,
    ) {}
}
