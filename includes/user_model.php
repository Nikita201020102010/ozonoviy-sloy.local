<?php

function getUserByEmail($conn, string $email): ?array {
    $stmt = mysqli_prepare($conn, "SELECT id, name, last_name, patronymic, email, password, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result) ?: null;
}

function getUserById($conn, int $id): ?array {
    $stmt = mysqli_prepare($conn, "SELECT id, name, last_name, patronymic, email, password, role FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result) ?: null;
}

function createUser($conn, string $name, string $lastName, ?string $patronymic, string $email, string $passwordHash): int|false {
    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, last_name, patronymic, email, password) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $name, $lastName, $patronymic, $email, $passwordHash);
    if (mysqli_stmt_execute($stmt)) {
        return (int)mysqli_insert_id($conn);
    }
    return false;
}

function updateUserPassword($conn, int $userId, string $newPasswordHash): bool {
    $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $newPasswordHash, $userId);
    return mysqli_stmt_execute($stmt);
}
