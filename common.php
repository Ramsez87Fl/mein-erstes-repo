<?php
session_start();
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('Ungültige Anfrage.'); }
}
function users_file(): string { return __DIR__ . '/users.json'; }
function load_users(): array {
    if (!file_exists(users_file())) return [];
    return json_decode(file_get_contents(users_file()), true) ?: [];
}
function save_users(array $users): void {
    file_put_contents(users_file(), json_encode($users, JSON_PRETTY_PRINT), LOCK_EX);
}
