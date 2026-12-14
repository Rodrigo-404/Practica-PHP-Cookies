<?php
namespace models;

class User implements \JsonSerializable
{
    private int $userId;
    private string $userName;
    private string $password;
    private array $accesses;
    private int $sessionExpiration;
    private ?UserPreferences $userPreferences;

    /**
     * @param int $userId
     * @param string $userName
     * @param string $password
     * @param UserAccess[] $accesses
     * @param int $sessionExpiration
     * @param UserPreferences|null $userPreferences
     */
    public function __construct(
            int $userId,
            string $userName,
            string $password,
            array $accesses,
            int $sessionExpiration,
            ?UserPreferences $userPreferences=null
    ) {
        $this->userId = $userId;
        $this->userName = $userName;
        $this->password = $password;
        $this->accesses = $accesses;
        $this->sessionExpiration = $sessionExpiration;
        $this->userPreferences = $userPreferences;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getUserName(): string
    {
        return $this->userName;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * @return UserAccess[]
     */
    public function getAccesses(): array
    {
        return $this->accesses;
    }

    public function getSessionExpiration(): int
    {
        return $this->sessionExpiration;
    }

    public function getUserPreferences(): UserPreferences
    {
        return $this->userPreferences;
    }

    /**
     * @param UserAccess[] $accesses
     * @return $this
     */
    public function setAccesses(array $accesses): User
    {
        $this->accesses = $accesses;
        return $this;
    }

    public function setSessionExpiration(int $sessionExpiration): User
    {
        $this->sessionExpiration = $sessionExpiration;
        return $this;
    }

    public function setUserPreferences(UserPreferences $userPreferences): User
    {
        $this->userPreferences = $userPreferences;
        return $this;
    }

    public function jsonSerialize(): mixed
    {
        return [
            "userId" => $this->userId,
            "userName" => $this->userName,
            "password" => $this->password,
            "accesses" => $this->accesses,
            "sessionExpiration" => $this->sessionExpiration,
            "userPreferences" => $this->userPreferences
        ];
    }
}