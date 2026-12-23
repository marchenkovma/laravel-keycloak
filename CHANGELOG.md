# Release Notes

## [Unreleased](https://github.com/marchenkovma/laravel-keycloak/compare/v0.7.0...HEAD)

## [v0.7.0](https://github.com/marchenkovma/laravel-keycloak/compare/v0.6.0...v0.7.0) - 2026-12-23

Требования прежние: PHP 8.4+ с расширением openssl, Laravel 13. Несовместимых изменений нет: слушатель `SignInFailed` необязателен.

### Вход пользователей

- Использованный или просроченный код входа (`invalid_grant`) уводит на `on_failure` с `auth_notice = session_expired` вместо ответа 500. Постоянные отказы Keycloak по-прежнему дают 500.
- Событие `SignInFailed` с причиной (`SignInFailure`) на каждый неудавшийся вход: для журнала безопасности проекта, см. README, раздел «Переадресации».

## [v0.6.0](https://github.com/marchenkovma/laravel-keycloak/compare/v0.5.1...v0.6.0) - 2026-11-25

Требования прежние: PHP 8.4+ с расширением openssl, Laravel 13. Несовместимых изменений нет: без `KEYCLOAK_FALLBACK_ROLE` вход работает как в v0.5.1.

### Вход пользователей

- Роль по умолчанию для входа без роли приложения: `KEYCLOAK_FALLBACK_ROLE` (`keycloak.web.fallback_role`). Пользователь без группы и роли клиента из `keycloak.web.roles` получает её вместо 403. Совпавшее правило важнее, пустое значение выключает настройку. `Keycloak::roleFor()` без совпадения возвращает её же. Роль получит каждый, кто может войти в клиент Keycloak, поэтому её права ограничивает проект, см. README, раздел «Роли».

### Документация

- README: выход гостя без middleware `auth` и событие `Logout` с `user = null` для слушателей.

## [v0.5.1](https://github.com/marchenkovma/laravel-keycloak/compare/v0.5.0...v0.5.1) - 2026-10-16

Требования прежние: PHP 8.4+ с расширением openssl, Laravel 13. Код пакета не менялся, изменения только в документации.

### Документация

- README, раздел «Страница входа»: если в `resources/js/app.ts` layout по умолчанию задан для всех страниц, `Welcome` нужно исключить из него по имени, `layout: (name) => (name === 'Welcome' ? null : AppLayout)`. Иначе опубликованная страница входа открывается с боковым меню. `layout: null` внутри самой страницы не помогает: Inertia подставляет для него layout по умолчанию.

## [v0.5.0](https://github.com/marchenkovma/laravel-keycloak/compare/v0.4.0...v0.5.0) - 2026-10-15

Требования прежние: PHP 8.4+ с расширением openssl, Laravel 13. Несовместимых изменений нет.

### Вход пользователей

- Заготовка публичной страницы входа для проектов на Inertia и Vue: `php artisan vendor:publish --tag=keycloak-welcome` копирует `app/Http/Controllers/Auth/WelcomeController.php` и `resources/js/pages/Welcome.vue`. После публикации это код проекта. Маршрут `welcome` и `after_logout`/`on_failure` проект прописывает сам, см. README, раздел «Страница входа».
- Страница не начинает вход сама: после выхода человек видит кнопку «Войти» и сообщение по `auth_notice`, а не форму Keycloak, которая без присмотра устаревает и даёт `session_expired`.
- Тексты страницы в переводах пакета `keycloak::messages.welcome` (ru, en), `laravel-vue-i18n` в проекте не нужен. Общий тег `keycloak` заготовку не публикует.

## [v0.4.0](https://github.com/marchenkovma/laravel-keycloak/compare/v0.3.0...v0.4.0) - 2026-10-15

Требования прежние: PHP 8.4+ с расширением openssl, Laravel 13. Несовместимых изменений нет: с заданным `KEYCLOAK_API_CLIENTS` и без `KEYCLOAK_API_ROLE` guard работает как раньше.

### API

- Доступ по роли клиента-API: `KEYCLOAK_API_ROLE` (`keycloak.api.role`). Guard пускает токен, если роль есть в `resource_access.{KEYCLOAK_API_AUDIENCE}.roles`. Роль выдаётся вызывающему клиенту в Keycloak на вкладке Service account roles, `aud` добавляет стандартный mapper Audience Resolve, перевыкладывать API ради нового клиента не нужно.
- `KEYCLOAK_API_CLIENTS` стал необязательным сужением по `azp`: вместе с ролью нужно и то, и другое. Без роли и без списка guard не пускает никого.
- Новые причины отказа в логе: `role missing` и `access rule not configured`.
- `KeycloakClient::hasRole()` принимает roles строкой (mapper без Multivalued), как вход пользователей и проверка KEYCLOAK_API_ROLE.

### Тесты

- При заданной роли `withKeycloakToken()` и `keycloakToken()` кладут её в `resource_access` сами. В `phpunit.xml` проекта достаточно `KEYCLOAK_API_AUDIENCE` и `KEYCLOAK_API_ROLE`. Отказ без роли проверяется через `withKeycloakToken(['resource_access' => null])`.

## [v0.3.0](https://github.com/marchenkovma/laravel-keycloak/compare/v0.2.0...v0.3.0) - 2026-10-15

Требования прежние: PHP 8.4+ с расширением openssl, Laravel 13. Несовместимых изменений нет.

### Вход пользователей

- `client_roles` в `keycloak.web.roles` сверяются с ролями клиента `keycloak.client_id` из `resource_access.{client_id}.roles`, стандартного формата Keycloak. Это тот же формат, который в API читает `KeycloakClient::hasRole()`.
- Плоский claim `roles` работает как раньше: он берётся, если записи клиента в `resource_access` нет.
- В README обновлена настройка mapper-а ролей: Token Claim Name `resource_access.${client_id}.roles` и Add to userinfo.

## [v0.2.0](https://github.com/marchenkovma/laravel-keycloak/compare/v0.1.0...v0.2.0) - 2026-10-15

Требования прежние: PHP 8.4+ с расширением openssl, Laravel 13.

### Несовместимые изменения

- `Keycloak::roleFor()` принимает claims userinfo одним массивом: `Keycloak::roleFor(['groups' => [...], 'roles' => [...]])` вместо двух отдельных массивов.
- В контракте `ResolvesKeycloakUser` остался один метод `resolve()`. В bypass-режиме в него приходит фейковый пользователь: username `bypass`, имя из `keycloak::messages.bypass_name`, почта `bypass@localhost`. Метод `bypass()` из своей реализации можно удалить.
- У `TokenVerifier` публичными остались `verify()` и `acceptedClaims()`. Методы `issuer()`, `clients()`, `jwksUrl()` и `cacheJwks()` убраны.

### Вход пользователей

- `Keycloak::idToken()`: id_token входа из сессии. Запись сессии ведёт только класс `Keycloak`, а `actingAsKeycloakUser()` пишет её тем же методом, что и настоящий вход.
- Пустой id_token в сессии считается отсутствующим: выход идёт сразу на `redirects.after_logout`, без end_session.

### API

- Ключи подписи берутся через интерфейс `SigningKeys`. В приложении это `JwksSigningKeys`: JWKS realm-а, кеш и ротация ключей. Разобранные ключи переиспользуются в памяти процесса, пока в кеше тот же JWKS, поэтому под Octane и в очередях JWKS не разбирается на каждый запрос.
- В логе отказа причина `unknown kid` заменена на `no signing key for kid`.

### Тесты

- `withKeycloakToken()` и `keycloakToken()` больше не пишут в кеш: тестовый ключ подставляется через `FakeSigningKeys`. `CACHE_STORE=array` в тестах проекта больше не нужен.

## [v0.1.0](https://github.com/marchenkovma/laravel-keycloak/releases/tag/v0.1.0) - 2026-10-14

Требования: PHP 8.4+ с расширением openssl, Laravel 13.

### Вход пользователей

- Маршруты `auth/login`, `auth/callback`, `auth/logout`: Authorization Code + PKCE через Socialite, драйвер `keycloak` регистрирует пакет, `services.keycloak` не нужен.
- Роль приложения по группам и ролям клиента (`keycloak.web.roles`), хранится в сессии. `Keycloak::role()`, `Keycloak::hasRole()`, middleware `keycloak.role`.
- Устаревший state или `error` от Keycloak ведут на `redirects.on_failure` с `auth_notice` (`session_expired`, `login_failed`), выход на end_session с `id_token_hint`, для Inertia 409 с `X-Inertia-Location`.
- Bypass-вход для локальной разработки, в production не действует.
- Свой пользователь через `ResolvesKeycloakUser`, тексты в переводах `keycloak::messages` (ru, en).

### API

- Guard `keycloak`: проверка access-токенов сервисных клиентов по JWKS realm-а (RS256, `iss`, `aud`, `azp`, обязательный `exp`). На чужой токен уступает следующему guard-у, поэтому работает `auth:keycloak,sanctum`.
- `Keycloak::serviceToken()`: токен client credentials для исходящих запросов с кешем до `expires_in` минус 30 с.

### Тесты

- Трейт `InteractsWithKeycloak`: `withKeycloakToken()`, `keycloakToken()`, `actingAsKeycloakUser()`. Тестовый JWKS кладётся в кеш, в сеть guard не ходит.
