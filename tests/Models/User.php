<?php

namespace NetworkRailBusinessSystems\Entra\Tests\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use NetworkRailBusinessSystems\Entra\Interfaces\AuthenticatesWithEntra;
use NetworkRailBusinessSystems\Entra\Models\EntraUser;

class User extends Model implements AuthenticatesWithEntra
{
    use Authenticatable;

    public static function findOrCreateByEntraUser(EntraUser $entraUser): AuthenticatesWithEntra
    {
        return new User();
    }
}
