<?php

namespace enums;

enum PreferenceFromString: string
{
    case APP_THEME_CLEAR = "clear";
    case APP_THEME_DARK = "dark";
    case MESSAGE_COLOR_BLACK = "black";
    case MESSAGE_COLOR_BLUE = "blue";
    case MESSAGE_COLOR_GREEN = "green";
    case MESSAGE_COLOR_RED = "red";
    case SHOW_ACCESS_HISTORY = "show";
}
