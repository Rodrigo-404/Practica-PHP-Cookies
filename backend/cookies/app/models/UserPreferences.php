<?php
namespace models;

class UserPreferences implements \JsonSerializable
{
    const APP_THEME_CLEAR = 0;
    const APP_THEME_DARK = 1;
    const MESSAGE_COLOR_BLACK = 2;
    const MESSAGE_COLOR_BLUE = 3;
    const MESSAGE_COLOR_GREEN = 4;
    const MESSAGE_COLOR_RED = 5;

    const DEFAULT_APP_THEME = self::APP_THEME_CLEAR;
    const DEFAULT_MESSAGE_COLOR = self::MESSAGE_COLOR_BLUE;
    const DEFAULT_HISTORY_OPTION = true;

    private int $appTheme;
    private int $messageColor;
    private bool $showAccessHistory;

    /**
     * @param int $appTheme
     * @param int $messageColor
     * @param bool $showAccessHistory
     */
    public function __construct(int $appTheme, int $messageColor, bool $showAccessHistory)
    {
        $this->appTheme = $appTheme;
        $this->messageColor = $messageColor;
        $this->showAccessHistory = $showAccessHistory;
    }

    public function getAppTheme(): int
    {
        return $this->appTheme;
    }

    public function setAppTheme(int $appTheme): UserPreferences
    {
        $this->appTheme = $appTheme;
        return $this;
    }

    public function getMessageColor(): int
    {
        return $this->messageColor;
    }

    public function setMessageColor(int $messageColor): UserPreferences
    {
        $this->messageColor = $messageColor;
        return $this;
    }

    public function isShowAccessHistory(): bool
    {
        return $this->showAccessHistory;
    }

    public function setShowAccessHistory(bool $showAccessHistory): UserPreferences
    {
        $this->showAccessHistory = $showAccessHistory;
        return $this;
    }

    public function jsonSerialize(): mixed
    {
        return [
            "appTheme" => $this->appTheme,
            "messageColor" => $this->messageColor,
            "showAccessHistory" => $this->showAccessHistory
        ];
    }
}