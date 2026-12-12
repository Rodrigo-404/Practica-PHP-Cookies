<?php
namespace utils;

use Exception;
use models\User;
use models\UserPreferences;

class PanelRenderer
{
    public static function updateUserPanel(User $user): void {
        try {
            ?>
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <title>Title</title>
                <link rel="stylesheet" href="../resources/panel.css">
            </head>
            <body>
            <header>
                <span id="tittle">Gestión de accesos</span>
                <h2 id="welcome">¡Bienvenido de nuevo, <?=$user->getUserName()?>!</h2>
                <span id="actualAccess">Acceso actual <?=PanelUtils::getLastAccess($user->getAccesses())?></span>
            </header>
            <article>
                <section id="accessSection">
                    <section id="cards">
                        <div class="accessCard">
                            <span>Total de accesos</span>
                            <strong id="accessNumber"><?=count($user->getAccesses())?></strong>
                        </div>
                        <div class="accessCard">
                            <span>Tiempo desde el último acceso</span>
                            <strong id="timeSinceAccess"><?=PanelUtils::getTimeSinceLastAccess($user->getAccesses())?></strong>
                        </div>
                    </section>
                    <section id="firstAndLastAccess">
                        <table>
                            <tr>
                                <td>Primer acceso</td>
                                <td><?=PanelUtils::getFirstAccess($user->getAccesses())?></td>
                            </tr>
                            <tr>
                                <td>Último acceso anterior</td>
                                <td><?=PanelUtils::getAccessBeforeTheLastOne($user->getAccesses())?></td>
                            </tr>
                        </table>
                    </section>
                </section>
                <section id="accessHistory" class="<?=PanelUtils::getHistoryVisibility($user->getUserPreferences())?>">
                    <h3>Historial de accesos</h3>
                    <div id="history">
                        <?=PanelUtils::getLast5Accesses($user->getAccesses())?>
                    </div>
                </section>
            </article>
            <form action="registro.php" method="post">
                <input name="nombreUsuario" value="<?=$user->getUserName()?>" class="noVisible">
                <section id="userPreferences">
                    <h3>Preferencias de usuario</h3>
                    <section id="appTheme">
                        <span>Tema de la aplicación</span>
                        <div id="clear" class="radios">
                            <input id="clearTheme" type="radio" name="theme" value="clear"
                                <?php PanelUtils::radioThemeIsPicked(
                                    UserPreferences::APP_THEME_CLEAR,
                                    $user->getUserPreferences()
                                ); ?> >
                            <label for="clearTheme">Claro</label>
                        </div>
                        <div>
                            <input id="darkTheme" type="radio" name="theme" value="dark"
                                <?php PanelUtils::radioThemeIsPicked(
                                    UserPreferences::APP_THEME_DARK,
                                    $user->getUserPreferences()
                                ); ?> >
                            <label for="darkTheme">Oscuro</label>
                        </div>
                    </section>
                    <section id="messageColor">
                        <input type="radio" id="black" class="color" name="colorPicked" value="black"
                            <?php PanelUtils::messageColorIsPicked(
                                UserPreferences::MESSAGE_COLOR_BLACK,
                                $user->getUserPreferences()
                            ); ?> >
                        <input type="radio" id="blue" class="color" name="colorPicked" value="blue"
                            <?php PanelUtils::messageColorIsPicked(
                                UserPreferences::MESSAGE_COLOR_BLUE,
                                $user->getUserPreferences()
                            ); ?> >
                        <input type="radio" id="green" class="color" name="colorPicked" value="green"
                            <?php PanelUtils::messageColorIsPicked(
                                UserPreferences::MESSAGE_COLOR_GREEN,
                                $user->getUserPreferences()
                            ); ?> >
                        <input type="radio" id="red" class="color" name="colorPicked" value="red"
                            <?php PanelUtils::messageColorIsPicked(
                                UserPreferences::MESSAGE_COLOR_RED,
                                $user->getUserPreferences()
                            ); ?> >
                    </section>
                    <section id="accessHistory">
                        <input type="checkbox" id="showHistory" name="showHistory" value="show"
                            <?php if($user->getUserPreferences()->isShowAccessHistory()) echo "checked" ?>>
                        <label for="showHistory">Mostrar historial</label>
                    </section>
                    <button type="submit" id="savePreferences" name="savePreferences" value="savePreferences">
                        Guardar preferencias
                    </button>
                </section>
                <section id="cookiesSection">
                    <button type="submit" id="deleteHistory" name="deleteHistory" value="deleteHistory">
                        Eliminar historial y estadísticas
                    </button>
                    <button type="submit" id="resetPreferences" name="resetPreferences" value="resetPreferences">
                        Restablecer preferencias
                    </button>
                    <button type="submit" id="deleteAll" name="deleteAll" value="deleteAll" class="messageRed">
                        Eliminar toda la información
                    </button>
                </section>
            </form>
            </body>
            </html>
            <?php

        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }
}