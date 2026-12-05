<?php
namespace services;

use exceptions\BadPasswordException;
use exceptions\UserNotExistsException;
use JsonException;
use models\User;
use models\UserAccess;
use models\UserPreferences;
use repositories\UserRepository;

class UserServices
{
    private readonly UserRepository $repository;

    const USERS = [
        ["usuario" => "ana", "contrasenia" => "ana123"],
        ["usuario" => "pablo", "contrasenia" => "pablo456"],
        ["usuario" => "maria", "contrasenia" => "pablo789"],
    ];

    /**
     * @param UserRepository $repository
     */
    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @throws UserNotExistsException
     * @throws BadPasswordException
     */
    public function checkUserInArray($userName, $password): bool {
        foreach (self::USERS as $user) {
            if($user["usuario"] !== $userName) {
                throw new UserNotExistsException("El usuario introducido no existe", $userName);
            } else if ($user["contrasenia"] !== $password) {
                throw new BadPasswordException("La contraseña introducida es incorrecta");
            }
        }
        return true;
    }

    public function cacheAnUser(string $userName, string $password, int $instant, int $expiration): void {
        $countUsers = $this->repository->getUserCount();
        $passwordHashed = hash("sha256", $password);

        $user = new User(
            $countUsers,
            $userName,
            $passwordHashed,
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


}