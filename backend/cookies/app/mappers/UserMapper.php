<?php
namespace mappers;

use models\User;
use models\UserAccess;
use models\UserPreferences;

class UserMapper {
    public static function arrayToAccess(array $access): UserAccess {
        return new UserAccess(
            accessId: $access["accessId"],
            accessTime: $access["accessTime"]
        );
    }

    public static function arrayToPreferences(array $preferences): UserPreferences {
        return new UserPreferences(
            appTheme: $preferences["appTheme"],
            messageColor: $preferences["messageColor"],
            showAccessHistory: $preferences["showAccessHistory"]
        );
    }

    public static function arrayToUser(array $user): User {
        return new User(
            userId: $user["userId"],
            userName: $user["userName"],
            password: $user["password"],
            accesses: array_map(fn($access) => self::arrayToAccess($access), $user["accesses"]),
            sessionExpiration: $user["sessionExpiration"],
            userPreferences: self::arrayToPreferences($user["userPreferences"])
        );
    }
}