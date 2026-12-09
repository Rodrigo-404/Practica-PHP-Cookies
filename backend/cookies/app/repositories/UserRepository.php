<?php
namespace repositories;

use models\User;

interface UserRepository {
    public function createUser(User $user): bool;

    public function getUserById(int $id): ?User;

    /**
     * @param string $userNameId El nombre del usuario, SIN el prefijo 'user'
     * @return User|null
     */
    public function getUserByName(string $userNameId): ?User;

    /**
     * @return array<string, User>
     */
    public function getAllUsers(): array;

    public function getUserCount(): int;

    public function patchUser(User $user): ?User;

    public function deleteUser(User $user): User;
}