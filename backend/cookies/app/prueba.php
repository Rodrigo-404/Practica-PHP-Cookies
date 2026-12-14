<?php
require_once("autoload.php");

use repositories\UserRepositoryImpl;
use services\UserServices;
use utils\PanelRenderer;
use utils\PanelUtils;

$userServices = new UserServices(new UserRepositoryImpl());

//$userServices->cacheAnUser("ana", "ana123", time());
$userServices->registerNewAccess("ana", time());

$user = $userServices->getUserInCookie("ana", "ana123");
PanelRenderer::updateUserPanel($user);