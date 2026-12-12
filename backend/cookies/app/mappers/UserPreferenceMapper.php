<?php
namespace mappers;

use enums\PreferenceFromString;
use models\UserPreferences;

class UserPreferenceMapper
{
    /**
     * Devuelve el número entero correspondiente a la cadena de la preferencia pasada.
     * @param string|null $preference
     * @return int **-1** si no hay correspondencia.
     */
    public static function getPreferenceByString(string|null $preference): int {
        return match ($preference) {
            PreferenceFromString::APP_THEME_CLEAR->value => UserPreferences::APP_THEME_CLEAR,
            PreferenceFromString::APP_THEME_DARK->value => UserPreferences::APP_THEME_DARK,
            PreferenceFromString::MESSAGE_COLOR_BLACK->value => UserPreferences::MESSAGE_COLOR_BLACK,
            PreferenceFromString::MESSAGE_COLOR_BLUE->value => UserPreferences::MESSAGE_COLOR_BLUE,
            PreferenceFromString::MESSAGE_COLOR_GREEN->value => UserPreferences::MESSAGE_COLOR_GREEN,
            PreferenceFromString::MESSAGE_COLOR_RED->value => UserPreferences::MESSAGE_COLOR_RED,
            PreferenceFromString::SHOW_ACCESS_HISTORY->value => 1,
            default => -1
        };
    }
}