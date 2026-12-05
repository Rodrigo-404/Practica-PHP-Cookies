<?php
namespace repositories;

use JsonException;
use mappers\UserMapper;
use models\User;
use function Ds\set;

class UserRepositoryImpl implements UserRepository
{
    /**
     * @throws JsonException
     */
    public function __construct()
    {
        $this->refreshUsers();
    }

    /**
     * @throws JsonException
     */
    public function refreshUsers(): array {
        $registeredUsers = $_COOKIE["users"] ?? json_encode([]);
        return json_decode($registeredUsers, true, flags:JSON_THROW_ON_ERROR);
    }

    /**
     * Crea o actualiza las cookies con las claves de los usuarios. Se organizan de esta manera:
     * <ul>
     *     <li><b>Cookie principal:</b> Índice de los usuarios cacheados</li>
     *     <li><b>Cookies de cada usuario...</b></li>
     * </ul>
     * @param User $user
     * @return bool
     * @throws JsonException
     */
    public function createUser(User $user): bool {
        $users = $this->refreshUsers();

        $users[] = "user-{$user->getUserId()}";
        $usersCoded = json_encode($users);

        // Actualiza la cookie del navegador
        $uploadKeysResult = setcookie("users", $usersCoded);

        // Actualiza la variable
        $_COOKIE["users"] = $users;

        $userCoded = json_encode($user);
        $uploadUserResult = setcookie(
            "user-{$user->getUserId()}",
            $userCoded,
            $user->getSessionExpiration()
        );
        $_COOKIE["user-{$user->getUserId()}"] = $userCoded;

        return $uploadKeysResult && $uploadUserResult;
    }

    /**
     * @throws JsonException
     */
    public function getUserByStringId(string $id): User {
        $users = $this->refreshUsers();

        $userArray = $users[$id];
        return UserMapper::arrayToUser($userArray);
    }

    /**
     * @return array<string, User>
     * @throws JsonException
     */
    public function getAllUsers(): array {
        $users = $this->refreshUsers();

        $keys = array_keys($users);
        return array_map(fn($k) => $this->getUserByStringId($k), $keys);
    }

    /**
     * @throws JsonException
     */
    public function getUserCount(): int {
        return count($this->refreshUsers());
    }

    /**
     * @throws JsonException
     */
    public function patchUser(User $user): User {
        $userCoded = json_encode($user);
        $stringId = "user-{$user->getUserId()}";

        setcookie($stringId, $userCoded, $user->getSessionExpiration());
        $_COOKIE[$stringId] = $userCoded;

        return $this->getUserByStringId($stringId);
    }

    /**
     * @throws JsonException
     */
    public function deleteUser(User $user): User {
        $users = $this->refreshUsers();
        $stringId = "user-{$user->getUserId()}";

        array_filter($users, fn($u, $key) => $key != $stringId);

        // Desindexa el usuario
        setcookie("users", $users);
        $_COOKIE["users"] = $users;

        // Elimina la cookie
        setcookie($stringId, "", time() - 3600);
        unset($_COOKIE[$stringId]);

        return $user;
    }

}