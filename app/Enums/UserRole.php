<?php

namespace App\Enums;

enum UserRole: string
{
    case User = 'user';
    case SubAdmin = 'sub_admin';
    case SuperAdmin = 'super_admin';
}