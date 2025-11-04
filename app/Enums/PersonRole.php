<?php

namespace App\Enums;

enum PersonRole: string
{
    case DIRECTOR = 'director';
    case WRITER = 'writer';
    case ACTOR = 'actor';
    case COMPOSER = 'composer';
}
