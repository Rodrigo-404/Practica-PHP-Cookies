<?php
namespace repositories;

use models\User;

interface UserRepository {
    public function createUser(User $user): bool;

    public function getUserByStringId(string $id): User;

    public function getAllUsers(): array;

    public function getUserCount(): int;

    public function patchUser(User $user): User;

    public function deleteUser(User $user): User;
}