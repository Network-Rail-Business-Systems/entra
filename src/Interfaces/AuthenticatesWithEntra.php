<?php

namespace NetworkRailBusinessSystems\Entra\Interfaces;

use Illuminate\Contracts\Auth\Authenticatable;
use NetworkRailBusinessSystems\Entra\Models\EntraUser;

interface AuthenticatesWithEntra extends Authenticatable
{
    public static function findOrCreateByEntraUser(EntraUser $entraUser): AuthenticatesWithEntra;
}
