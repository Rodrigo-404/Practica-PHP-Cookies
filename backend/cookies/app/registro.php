<?php
include_once("autoload.php");

use exceptions\BadPasswordException;
use exceptions\EmptyCampException;
use exceptions\UserNotExistsException;
use repositories\UserRepositoryImpl;
use services\UserServices;

$userName = $_POST["nombreUsuario"] ?? null;
$password = $_POST["contrasenia"] ?? null;

/**
 * @throws EmptyCampException cuando un campo llega vacío
 */
function checkCamps(): void {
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

$userServices = new UserServices(new UserRepositoryImpl());

try {
    checkCamps();
    $userServices->checkUserInArray($userName, $password);
    $userServices->cacheAnUser($userName, $password, time(), 0);

} catch (EmptyCampException $e) {
    $emptyCamps = join(", ", $e->getCampos());

    echo "<h2>Error con los datos</h2>" .
        "{$e->getMessage()} $emptyCamps. </br>" .
        "Vuelve al <a href='../autenticacion.php'>formulario</a> para introducir los datos de nuevo.";
} catch (JsonException $e) {
} catch (BadPasswordException $e) {
} catch (UserNotExistsException $e) {
}
