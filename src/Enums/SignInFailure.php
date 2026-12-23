<?php

declare(strict_types=1);

namespace Marchenkovma\LaravelKeycloak\Enums;

/**
 * Почему вход не состоялся. Значения стабильны: проекты пишут их в журнал.
 */
enum SignInFailure: string
{
    // state из ответа Keycloak не нашёлся в сессии
    case StaleState = 'stale_state';

    // Код уже обменян или просрочен (invalid_grant)
    case SpentCode = 'spent_code';

    // Keycloak вернул error вместо кода, например пользователь отменил вход
    case NotCompleted = 'not_completed';

    // Вход есть, роли приложения нет
    case NoRole = 'no_role';

    // Keycloak недоступен или отклонил клиента
    case KeycloakError = 'keycloak_error';
}
