<?php
namespace mappers;

use models\User;

class UserMapper
{
    public static function arrayToUser(array $user): User {
        return new User(
            userId: $user["userId"],
            userName: $user["userName"],
            password: $user["password"],
            accessCount: $user["accessCount"],
            firstAccess: $user["firstAccess"],
            lastAccess: $user["lastAccess"],
            sessionExpiration: $user["sessionExpiration"],
            userPreferences: $user["userPreferences"]
        );
    }
}