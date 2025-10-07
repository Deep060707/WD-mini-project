<?php
// Basic configuration for file-based storage
define('CT_USERS_FILE', __DIR__ . '/data/users.json');

function ct_load_users(): array {
    if (!file_exists(CT_USERS_FILE)) return [];
    $json = file_get_contents(CT_USERS_FILE);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

function ct_save_users(array $users): bool {
    $json = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    return (bool)file_put_contents(CT_USERS_FILE, $json);
}

function ct_find_user(string $identifier): ?array {
    $users = ct_load_users();
    foreach ($users as $u) {
        if (strcasecmp($u['email'] ?? '', $identifier) === 0 || strcasecmp($u['username'] ?? '', $identifier) === 0) {
            return $u;
        }
    }
    return null;
}

function ct_username_exists(string $username): bool {
    $users = ct_load_users();
    foreach ($users as $u) {
        if (strcasecmp($u['username'] ?? '', $username) === 0) return true;
    }
    return false;
}

function ct_email_exists(string $email): bool {
    $users = ct_load_users();
    foreach ($users as $u) {
        if (strcasecmp($u['email'] ?? '', $email) === 0) return true;
    }
    return false;
}

