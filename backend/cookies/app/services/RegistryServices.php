<?php
namespace services;

use exceptions\BadPasswordException;
use exceptions\EmptyCampException;
use exceptions\HtmlElementNotExistsException;
use exceptions\UserNotExistsException;
use mappers\UserPreferenceMapper;
use models\ErrorObject;
use models\User;
use models\UserPreferences;
use utils\ErrorRecompilation;

class RegistryServices
{
    const USERS = [
        ["usuario" => "ana", "contrasenia" => "ana123"],
        ["usuario" => "pablo", "contrasenia" => "pablo456"],
        ["usuario" => "maria", "contrasenia" => "pablo789"],
    ];

    private UserServices $userServices;

    /**
     * @param UserServices $userServices
     */
    public function __construct(UserServices $userServices)
    {
        $this->userServices = $userServices;
    }

    /**
     * @throws EmptyCampException cuando un campo llega vacío
     */
    function checkCamps($userName, $password): void {
        if (empty($userName) || empty($password)) {
            $errors = [];

            if (empty($userName)) {
                $errors[] = "nombre de usuario";
            }
            if (empty($password)) {
                $errors[] = "contraseña";
            }

            throw new EmptyCampException("<b>Se han introducido uno o más campos sin rellenar: </b>", $errors);
        }
    }

    /**
     * @throws UserNotExistsException
     * @throws BadPasswordException
     */
    public function checkUserInArray($userName, $password): bool {
        foreach (self::USERS as $user) {
            if($user["usuario"] === $userName) {
                if ($user["contrasenia"] === $password) {
                    return true;
                }
                throw new BadPasswordException("La contraseña introducida es incorrecta.");
            }
        }
        throw new UserNotExistsException("El usuario introducido no existe:", $userName);
    }

    /**
     * @throws EmptyCampException
     * @throws UserNotExistsException
     * @throws BadPasswordException
     */
    public function doLogin(string $userName, string $password): User {
        $this->checkCamps($userName, $password);

        $this->checkUserInArray($userName, $password);
        $user = $this->userServices->getUserInCookie($userName, $password);

        if($user === null) {
            $this->userServices->cacheAnUser($userName, $password, time());
            return $this->userServices->getUserInCookie($userName, $password);
        }

        return $this->userServices->registerNewAccess($userName, time());
    }

    /**
     * Guarda las preferencias teniendo en cuenta los posibles errores.
     * @throws EmptyCampException
     * @throws HtmlElementNotExistsException
     * @throws UserNotExistsException
     */
    public function savePreferences(string $userName): User {
        if(empty($userName)) {
            throw new EmptyCampException("El campo de usuario está vacío");
        }

        // ERRORES DE ELEMENTOS FALTANTES EN EL FORMULARIO
        $appTheme = $_POST["theme"] ?? null;
        $messageColor = $_POST["colorPicked"] ?? null;
        $showAccessHistory = $_POST["showHistory"] ?? null;

        $emptyCamps = ErrorRecompilation::recopilateErrorsOnCamps(fn($e) => empty($e->getElement()),
            [
                new ErrorObject($appTheme, "Tema de la aplicación"),
                new ErrorObject($messageColor, "Color de mensaje")
            ]
        );
        if(count($emptyCamps) > 0) {
            throw new HtmlElementNotExistsException(
                "Los siguientes elementos HTML no existen o no tienen valor:",
                $emptyCamps
            );
        }

        // ERRORES DE PREFERENCIAS NO EXISTENTES
        $appThemePreference = UserPreferenceMapper::getPreferenceByString($appTheme);
        $messageColorPreference = UserPreferenceMapper::getPreferenceByString($messageColor);
        $showAccessHistoryPreference = UserPreferenceMapper::getPreferenceByString($showAccessHistory);

        $emptyCamps = ErrorRecompilation::recopilateErrorsOnCamps(fn($e) => $e->getElement() === -1,
            [
                new ErrorObject($appThemePreference, "Tema de la aplicación"),
                new ErrorObject($messageColorPreference, "Color de mensaje")
            ]
        );
        if(count($emptyCamps) > 0) {
            throw new HtmlElementNotExistsException(
                "Los siguientes valores tienen preferencias no válidas:",
                $emptyCamps
            );
        }

        $preferences = new UserPreferences(
            $appThemePreference,
            $messageColorPreference,
            $showAccessHistoryPreference === 1
        );

        return $this->userServices->saveUserPreferences($userName, $preferences);
    }

    /**
     * @throws EmptyCampException
     * @throws UserNotExistsException
     */
    public function deleteHistory(string $userName): User {
        if(empty($userName)) {
            throw new EmptyCampException("El campo de usuario está vacío");
        }

        return $this->userServices->deleteAccessHistory($userName);
    }

    /**
     * @throws EmptyCampException
     * @throws UserNotExistsException
     */
    public function resetPreferences(string $userName): User {
        if(empty($userName)) {
            throw new EmptyCampException("El campo de usuario está vacío");
        }

        return $this->userServices->resetPreferences($userName);
    }

    /**
     * @throws EmptyCampException
     * @throws UserNotExistsException
     */
    public function deleteAllData(string $userName): User {
        if(empty($userName)) {
            throw new EmptyCampException("El campo de usuario está vacío");
        }

        return $this->userServices->deleteUser($userName);
    }
}