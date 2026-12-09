<?php
namespace repositories;

use JsonException;
use mappers\UserMapper;
use models\User;
use function Ds\set;

class UserRepositoryImpl implements UserRepository {
    public function __construct() {}

    /**
     * @throws JsonException
     */
    public function getUserList(): array {
        $registeredUsers = $_COOKIE["users"] ?? json_encode([]);

        return
            array_map(fn($u) => trim($u), json_decode($registeredUsers, flags:JSON_THROW_ON_ERROR));
    }

    /**
     * @throws JsonException
     * @return array<string, User>
     */
    public function refreshUsers(): array {
        $userList = $this->getUserList();

        return
            array_map(fn($arrayUser) => UserMapper::arrayToUser($arrayUser),
                array_map(fn($userCoded) => json_decode($userCoded, true, flags: JSON_THROW_ON_ERROR),
                    array_map(fn($uName) => $_COOKIE[$uName], $userList)));
    }

    /**
     * Crea las cookies con las claves de los usuarios. Se organizan de esta manera:
     * <ul>
     *     <li><b>Cookie principal:</b> Índice de los usuarios cacheados</li>
     *     <li><b>Cookies de cada usuario...</b></li>
     * </ul>
     * @param User $user
     * @return bool
     * @throws JsonException
     */
    public function createUser(User $user): bool {
        $users = $this->getUserList();

        $users[] = "user-{$user->getUserName()}";
        $usersCoded = json_encode($users);

        // Actualiza la cookie del navegador
        $uploadKeysResult = setcookie("users", $usersCoded);

        // Actualiza la variable
        $_COOKIE["users"] = $usersCoded;

        $userCoded = json_encode($user);
        $uploadUserResult = setcookie(
            "user-{$user->getUserName()}",
            $userCoded,
            $user->getSessionExpiration()
        );
        $_COOKIE["user-{$user->getUserName()}"] = $userCoded;

        return $uploadKeysResult && $uploadUserResult;
    }

    /**
     * Método no recomendado, ya que no está optimizado. En su lugar se usa el de recoger usuario por su nombre.
     * @throws JsonException
     */
    public function getUserById(int $id): ?User {
        $users = $this->refreshUsers();
        $userWithId = array_filter($users, fn($u) => $u->getUserId() === $id);

        return reset($userWithId);
    }

    /**
     * @param string $userNameId El nombre del usuario, SIN el prefijo 'user'
     * @return User|null
     */
    public function getUserByName(string $userNameId): ?User {
        $user = $_COOKIE["user-$userNameId"];

        if(empty($user)) {
            return null;
        }

        $userDecrypted = json_decode($user, true);
        return UserMapper::arrayToUser($userDecrypted);
    }

    /**
     * @return array<string, User>
     * @throws JsonException
     */
    public function getAllUsers(): array {
        return $this->refreshUsers();
    }

    /**
     * @throws JsonException
     */
    public function getUserCount(): int {
        return count($this->getUserList());
    }

    public function patchUser(User $user): User {
        $userCoded = json_encode($user);
        $stringId = "user-{$user->getUserName()}";

        setcookie($stringId, $userCoded, $user->getSessionExpiration());
        $_COOKIE[$stringId] = $userCoded;

        return $this->getUserByName($user->getUserName());
    }

    /**
     * @throws JsonException
     */
    public function deleteUser(User $user): User {
        $users = $this->getUserList();
        $stringId = "user-{$user->getUserName()}";

        $usersFiltered = array_filter($users, fn($userNameId) => $userNameId !== $stringId);
        $usersEncoded = json_encode($usersFiltered);

        // Desindexa el usuario
        setcookie("users", $usersEncoded);
        $_COOKIE["users"] = $usersEncoded;

        // Elimina la cookie
        setcookie($stringId, "", time() - 3600);
        unset($_COOKIE[$stringId]);

        return $user;
    }
}