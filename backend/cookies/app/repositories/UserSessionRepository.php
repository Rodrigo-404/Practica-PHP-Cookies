<?php
namespace repositories;

use JsonException;
use mappers\UserMapper;
use models\NullUser;
use models\User;
use utils\ArrayUtils;

class UserSessionRepository implements UserRepository {

    public function __construct() {
        session_start();
    }

    private function indexUser(array $users, User $user): bool {
        $users[] = "user-{$user->getUserName()}";
        $usersCoded = json_encode($users);

        // Actualiza la variable
        $_SESSION["users"] = $usersCoded;

        return true;
    }

    private function desIndexUser(array $users, string $userName): bool {
        $stringId = "user-$userName";

        $usersFiltered = array_filter($users, fn($userNameId) => $userNameId !== $stringId);
        $usersEncoded = json_encode($usersFiltered);

        // Desindexa el usuario
        $_SESSION["users"] = $usersEncoded;

        return true;
    }

    /**
     * @throws JsonException
     */
    private function getUserList(): array {
        $registeredUsers = $_SESSION["users"] ?? json_encode([]);

        return
            array_map(fn($u) => trim($u), json_decode($registeredUsers, flags:JSON_THROW_ON_ERROR));
    }

    /**
     * @throws JsonException
     * @return array<string, User>
     */
    private function refreshUsers(): array {
        $userList = $this->getUserList();

        // Obtiene usuarios
        $users =
            array_map(fn($uName) => $_SESSION[$uName] ?? new NullUser($uName),
                $userList);

        // Filtra por nulos y los desindexa
        $nullUsers =
            array_filter($users, fn($u) => $u instanceof NullUser);

        array_walk($nullUsers, fn($u) => $this->desIndexUser($userList, str_replace("user-", "", $u->getUserName())));

        // Filtra por no nulos y los mapea a usuarios
        $nonNullUsers =
            array_filter($users, fn($u) => !($u instanceof NullUser));

        return
            array_map(fn($arrayUser) => UserMapper::arrayToUser($arrayUser),
                array_map(fn($userCoded) => json_decode($userCoded, true, flags: JSON_THROW_ON_ERROR),
                    $nonNullUsers));
    }

    private function markUserAsLast(User $user): void {
        $userCoded = json_encode($user);

        $_SESSION["lastUser"] = $userCoded;
    }

    /**
     * @throws JsonException
     */
    public function getLastUser(): ?User {
        $lastUserCoded = $_SESSION["lastUser"];
        $userArray = json_decode($lastUserCoded, true, flags: JSON_THROW_ON_ERROR);

        if(empty($userArray)) {
            return null;
        }

        return UserMapper::arrayToUser($userArray);
    }

    /**
     * Crea las cookies con las claves de los usuarios.
     * @param User $user
     * @return bool
     * @throws JsonException
     */
    public function createUser(User $user): bool {
        $users = $this->getUserList();

        $uploadKeysResult = $this->indexUser($users, $user);

        $userCoded = json_encode($user);
        $_SESSION["user-{$user->getUserName()}"] = $userCoded;

        $this->markUserAsLast($user);
        return $uploadKeysResult;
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
     * @throws JsonException
     */
    public function getUserByName(string $userNameId): ?User {
        $userKey = "user-$userNameId";
        $user = $_SESSION[$userKey] ?? null;

        // Desindexa el usuario si no existe.
        if(empty($user)) {
            $this->desIndexUser($this->getUserList(), $userNameId);
            return null;
        }

        // Si por algún motivo no está indexado se indexa.
        $users = $this->getUserList();
        if (!ArrayUtils::any($users, fn($k) => $k === $userKey)) {
            $this->indexUser($users, $user);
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

    /**
     * @throws JsonException
     */
    public function patchUser(User $user): User {
        $userCoded = json_encode($user);
        $stringId = "user-{$user->getUserName()}";

        $_SESSION[$stringId] = $userCoded;

        $this->markUserAsLast($user);
        return $this->getUserByName($user->getUserName());
    }

    /**
     * @throws JsonException
     */
    public function deleteUser(User $user): User {
        $users = $this->getUserList();
        $stringId = "user-{$user->getUserName()}";

        $this->desIndexUser($users, $user->getUserName());

        unset($_SESSION[$stringId]);

        return $user;
    }
}