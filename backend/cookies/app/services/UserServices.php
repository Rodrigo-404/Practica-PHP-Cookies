<?php
namespace services;

use exceptions\BadPasswordException;
use exceptions\UserNotExistsException;
use JsonException;
use models\User;
use models\UserAccess;
use models\UserPreferences;
use repositories\UserRepository;
use repositories\UserSessionRepository;

class UserServices
{
    private readonly UserRepository $repository;

    /**
     * @param UserRepository $repository
     */
    public function __construct(UserRepository $repository) {
        $this->repository = $repository;
    }

    public function cacheAnUser(string $userName, string $password, int $instant, int $expiration=0): void {
        $countUsers = $this->repository->getUserCount();
        $hashedPassword = hash("sha256", $password);

        $user = new User(
            $countUsers,
            $userName,
            $hashedPassword,
            [new UserAccess(0, $instant)],
            $expiration,
            new UserPreferences(
                UserPreferences::DEFAULT_APP_THEME,
                UserPreferences::DEFAULT_MESSAGE_COLOR,
                UserPreferences::DEFAULT_HISTORY_OPTION
            )
        );

        $this->repository->createUser($user);
    }

    /**
     * @throws JsonException
     */
    public function getLastUser(): ?User {
        if($this->repository instanceof UserSessionRepository) {
            return $this->repository->getLastUser();
        }
        return null;
    }

    public function getUserInSesion(string $userName, string $password): ?User {
        $users = $this->repository->getAllUsers();
        $hashedPassword = hash("sha256", $password);

        $usersFiltered =
            array_filter($users,
                fn($u) => $u->getUserName() === $userName && $u->getPassword() === $hashedPassword);

        return count($usersFiltered) === 1? reset($usersFiltered): null;
    }

    public function registerNewAccess(string $userName, int $accessTime): ?User {
        $user = $this->repository->getUserByName($userName);

        $accesses = $user->getAccesses();
        array_unshift($accesses, new UserAccess(count($accesses), $accessTime));

        $user->setAccesses($accesses);
        return $this->repository->patchUser($user);
    }

    /**
     * @throws UserNotExistsException
     */
    public function saveUserPreferences(string $userName, UserPreferences $preferences): ?User {
        $user = $this->repository->getUserByName($userName);

        if(empty($user)) {
            throw new UserNotExistsException("El usuario a modificar no existe", $userName);
        }

        $user->setUserPreferences($preferences);
        return $this->repository->patchUser($user);
    }

    /**
     * @throws UserNotExistsException
     */
    public function deleteAccessHistory(string $userName): ?User {
        $user = $this->repository->getUserByName($userName);

        if(empty($user)) {
            throw new UserNotExistsException("El usuario a modificar no existe", $userName);
        }

        $user->setAccesses([]);
        return $this->repository->patchUser($user);
    }

    /**
     * @throws UserNotExistsException
     */
    public function resetPreferences(string $userName): ?User {
        $user = $this->repository->getUserByName($userName);

        if(empty($user)) {
            throw new UserNotExistsException("El usuario a modificar no existe", $userName);
        }

        $preferences = new UserPreferences(
            UserPreferences::DEFAULT_APP_THEME,
            UserPreferences::DEFAULT_MESSAGE_COLOR,
            UserPreferences::DEFAULT_HISTORY_OPTION
        );

        $user->setUserPreferences($preferences);
        return $this->repository->patchUser($user);
    }

    /**
     * @throws UserNotExistsException
     */
    public function deleteUser(string $userName): ?User {
        $user = $this->repository->getUserByName($userName);

        if (empty($user)) {
            throw new UserNotExistsException("El usuario a eliminar no existe", $userName);
        }

        return $this->repository->deleteUser($user);
    }
}