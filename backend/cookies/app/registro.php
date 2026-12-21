<?php
include_once("autoload.php");

use exceptions\BadPasswordException;
use exceptions\EmptyCampException;
use exceptions\HtmlElementNotExistsException;
use exceptions\UserNotExistsException;
use repositories\UserSessionRepository;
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

$userServices = new UserServices(new UserSessionRepository());
$registryServices = new RegistryServices($userServices);

try {
    $user = match (true) {
        $loginButton !== null => $registryServices->doLogin($userName, $password),
        $savePreferencesButton !== null => $registryServices->savePreferences($userName),
        $deleteHistoryButton !== null => $registryServices->deleteHistory($userName),
        $resetPreferencesButton !== null => $registryServices->resetPreferences($userName),
        default => null
    };

    if($deleteAllButton === null && $user !== null) {
        PanelRenderer::updateUserPanel($user);
    } else if($deleteAllButton === null && $user === null) {
        header("Location: ./autenticacion.php");
    } else {
        $user = $registryServices->deleteAllData($userName);

        echo
            "<div class='error'>
                <h2>Usuario eliminado</h2>
                <span>El usuario {$user->getUserName()} ha sido eliminado.</span>
                <span>Vuelve al <a href='autenticacion.php'>formulario</a> para registrarse</span>
            </div>";
    }

} catch (EmptyCampException $e) {
    $emptyCamps = join(", ", $e->getCamps());

    echo
        "<div class='error'>
            <h2>Error por campos vacíos</h2>
            <span>{$e->getMessage()} $emptyCamps</span></br>
            <span>Vuelve al <a href='autenticacion.php'>formulario</a> para introducir los datos de nuevo</span>.
        </div>";

} catch (UserNotExistsException $e) {
    echo
        "<div class='error'>
            <h2>Error por el nombre de usuario</h2>
            <span>{$e->getMessage()} {$e->getUserName()}</br></span>
            <span>Vuelve al <a href='autenticacion.php'>formulario</a> para introducir los datos de nuevo.</span>
        </div>";

} catch (BadPasswordException $e) {
    echo
        "<div class='error'>
            <h2>Error por contraseña incorrecta</h2>
            <span>{$e->getMessage()} </br></span>
            <span>Vuelve al <a href='autenticacion.php'>formulario</a> para introducir los datos de nuevo.</span>
        </div>";

} catch (HtmlElementNotExistsException $e) {
    echo "<div class='error'>
            <h2>Elemento HTML no existente</h2>
            <span>{$e->getMessage()} </br></span>
            <span>Vuelve al <a href='autenticacion.php'>formulario</a> para introducir los datos de nuevo.</span>
        </div>";

} catch (JsonException $e) {
    echo "<div class='error'>
            <h2>Error al deserializar un JSON</h2>
            <span>{$e->getMessage()} </br></span>
            <span>Vuelve al <a href='autenticacion.php'>formulario</a> para introducir los datos de nuevo.</span>
        </div>";

}
?>
<html lang="es">
<head>
    <link rel="stylesheet" href="../resources/login.css">
</head>
</html>
