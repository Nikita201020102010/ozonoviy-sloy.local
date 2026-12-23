<?php
declare(strict_types=1);

namespace App\Models;

final class User
{
    public function __construct(
        private ?int $id,
        private string $name,
        private string $lastName,
        private ?string $patronymic,
        private string $email,
        private string $password,
        private string $role = 'user'
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            isset($row['id']) ? (int)$row['id'] : null,
            (string)$row['name'],
            (string)($row['last_name'] ?? ''),
            $row['patronymic'] ?? null,
            (string)$row['email'],
            (string)($row['password'] ?? ''),
            (string)($row['role'] ?? 'user')
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getLastName(): string { return $this->lastName; }
    public function getPatronymic(): ?string { return $this->patronymic; }
    public function getEmail(): string { return $this->email; }
    public function getPassword(): string { return $this->password; }
    public function getRole(): string { return $this->role; }

    public function getFullName(): string
    {
        return trim("{$this->lastName} {$this->name} " . ($this->patronymic ?? ''));
    }

    public function verifyPassword(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->password);
    }
}