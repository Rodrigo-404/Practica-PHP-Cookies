<?php
namespace models;

class UserAccess implements \JsonSerializable
{
    private int $accessId;
    private int $accessTime;

    /**
     * @param int $accessId
     * @param int $accessTime
     */
    public function __construct(int $accessId, int $accessTime)
    {
        $this->accessId = $accessId;
        $this->accessTime = $accessTime;
    }

    public function getAccessId(): int
    {
        return $this->accessId;
    }

    public function getAccessTime(): int
    {
        return $this->accessTime;
    }

    public function jsonSerialize(): mixed
    {
        return [
            "accessId" => $this->accessId,
            "accessTime" => $this->accessTime
        ];
    }
}