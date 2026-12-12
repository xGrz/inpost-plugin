<?php

namespace Xgrz\InPost\Enums;

enum AddressType: int
{
    case SENDER = 1;
    case RECEIVER = 2;
    case DISPATCH = 3;
}
