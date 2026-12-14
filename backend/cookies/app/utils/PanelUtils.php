<?php
namespace utils;

use DateTime;
use Exception;
use models\UserAccess;
use models\UserPreferences;

class PanelUtils
{
    /**
     * @param UserAccess[] $accesses
     * @return string
     */
    public static function getLastAccess(array $accesses): string {
        if(empty($accesses)) {
            return "<b>No hay ningún acceso registrado</b>";
        }

        $lastAccess = reset($accesses);

        return DateFormatter::getDateTime($lastAccess->getAccessTime());
    }

    /**
     * @param UserAccess[] $accesses
     * @return string
     * @throws Exception
     */
    public static function getTimeSinceLastAccess(array $accesses): string {
        if(empty($accesses)) {
            return "<b>Sin accesos</b>";
        }
        if(count($accesses) === 1) {
            $lastAccess = reset($accesses);
        } else {
            $lastAccess = $accesses[1];
        }

        $accessTime = $lastAccess->getAccessTime();

        $todayDate = new DateTime("now");
        $lastAccessTime = new DateTime("@$accessTime");

        $interval = date_diff($todayDate, $lastAccessTime);

        return "{$interval->d}d {$interval->h}h {$interval->i}min {$interval->s}s";
    }

    /**
     * @param UserAccess[] $accesses
     * @return string
     */
    public static function getFirstAccess(array $accesses): string {
        if(empty($accesses)) {
            return "<b>Sin accesos</b>";
        }

        $access = $accesses[count($accesses)-1];
        return DateFormatter::getDateTime($access->getAccessTime());
    }

    /**
     * @param UserAccess[] $accesses
     * @return string
     */
    public static function getAccessBeforeTheLastOne(array $accesses): string {
        if(empty($accesses)) {
            return "<b>Sin accesos</b>";
        }
        if(count($accesses) === 1) {
            return DateFormatter::getDateTime(reset($accesses)->getAccessTime());
        }

        $access = $accesses[1];
        return DateFormatter::getDateTime($access->getAccessTime());
    }

    /**
     * Añade una clase al elemento que conmuta su visibilidad mediante el booleano en las preferencias.
     * @param UserPreferences $preferences
     * @return string
     */
    public static function getHistoryVisibility(UserPreferences $preferences): string {
        return $preferences->isShowAccessHistory()? "visible": "noVisible";
    }

    /**
     * @param UserAccess[] $accesses
     * @return string
     */
    public static function getLast5Accesses(array $accesses): string {
        if(empty($accesses)) {
            return "<b>Sin accesos</b>";
        }
        $last5Accesses = array_slice($accesses, 0, 5, true);

        $rows =
            array_map(fn($r) =>
                "<tr>
                    <td> " . $r->getAccessId()+1 . "</td> 
                    <td>". DateFormatter::formatToLocalDate($r->getAccessTime())."</td>
                    <td>". TimeFormatter::formatToLocalTime($r->getAccessTime()) ."</td>
                </tr>",
                $last5Accesses);

        return "<table>" . join($rows) . "</table>";
    }

    /**
     * @param int $radioValue
     * @param UserPreferences $userPreferences
     */
    public static function radioThemeIsPicked(int $radioValue, UserPreferences $userPreferences): void {
        $theme = $userPreferences->getAppTheme();

        if($theme === $radioValue) {
            echo "checked";
        }
    }

    public static function messageColorIsPicked(int $radioValue, UserPreferences $userPreferences): void {
        $messageColor = $userPreferences->getMessageColor();

        if($messageColor === $radioValue) {
            echo "checked";
        }
    }
}