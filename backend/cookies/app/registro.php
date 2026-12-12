<?php
include_once("autoload.php");

use exceptions\BadPasswordException;
use exceptions\EmptyCampException;
use exceptions\HtmlElementNotExistsException;
use exceptions\UserNotExistsException;
use repositories\UserRepositoryImpl;
use services\RegistryServices;
use services\UserServices;
use utils\PanelRenderer;

$userName = $_POST["nombreUsuario"] ?? null;
$password = $_POST["contrasenia"] ?? null;

$loginButton = $_POST["inicioSesion"] ?? null;
$savePreferencesButton = $_POST["savePreferences"] ?? null;
$deleteHistoryButton = $_POST["deleteHistory"] ?? null;
$resetPreferencesButton = $_POST["resetPreferences"] ?? null;
$deleteAllButton = $_POST["deleteAll"] ?? null;

$userServices = new UserServices(new UserRepositoryImpl());
$registryServices = new RegistryServices($userServices);

try {
    $user = match (true) {
        $loginButton !== null => $registryServices->doLogin($userName, $password),
        $savePreferencesButton !== null => $registryServices->savePreferences($userName),
        $deleteHistoryButton !== null => $registryServices->deleteHistory($userName),
        $resetPreferencesButton !== null => $registryServices->resetPreferences($userName)
    };

    if($deleteAllButton === null && $user !== null) {
        PanelRenderer::updateUserPanel($user);
    } else {
        $user = $registryServices->deleteAllData($userName);

        echo
            "<h2>Usuario eliminado</h2>" .
            "El usuario {$user->getUserName()} ha sido eliminado.<br>" .
            "Vuelve al <a href='../autenticacion.php'>formulario</a> para registrarse.";
    }

} catch (EmptyCampException $e) {
    $emptyCamps = join(", ", $e->getCamps());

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

} catch (HtmlElementNotExistsException $e) {
    echo "<h2>Elemento no existente</h2>" .
        "{$e->getMessage()} </br>" .
        "Vuelve al <a href='../autenticacion.php'>formulario</a> para introducir los datos de nuevo.";

}
