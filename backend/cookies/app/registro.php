<?php
include_once("autoload.php");

use exceptions\BadPasswordException;
use exceptions\EmptyCampException;
use exceptions\UserNotExistsException;
use repositories\UserRepositoryImpl;
use services\UserServices;
use utils\PanelUtils;

$userServices = new UserServices(new UserRepositoryImpl());

$userName = $_POST["nombreUsuario"] ?? null;
$password = $_POST["contrasenia"] ?? null;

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

try {
    checkCamps($userName, $password);

    $userServices->checkUserInArray($userName, $password);
    $user = $userServices->getUserInCookie($userName, $password);

    if($user === null) {
        $userServices->cacheAnUser($userName, $password, time());
        $user = $userServices->getUserInCookie($userName, $password);
    } else {
        $user = $userServices->registerNewAccess($userName, time());
    }

    PanelUtils::updateUserPanel($user);

} catch (EmptyCampException $e) {
    $emptyCamps = join(", ", $e->getCampos());

    echo "<h2>Error por campos vacíos</h2>" .
        "{$e->getMessage()} $emptyCamps. </br>" .
        "Vuelve al <a href='../autenticacion.php'>formulario</a> para introducir los datos de nuevo.";

} catch (UserNotExistsException $e) {
    echo "<h2>Error por el nombre de usuario</h2>" .
        "{$e->getMessage()} {$e->getUserName()}. </br>" .
        "Vuelve al <a href='../autenticacion.php'>formulario</a> para introducir los datos de nuevo.";

} catch (BadPasswordException $e) {
    echo "<h2>Error por contraseña incorrecta</h2>" .
        "{$e->getMessage()}. </br>" .
        "Vuelve al <a href='../autenticacion.php'>formulario</a> para introducir los datos de nuevo.";

}
