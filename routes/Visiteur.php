<?php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
class visiteur extends Authenticatable
{
    use HasApiTokens;
    protected $hidden = [
        'pwd_visiteur',
        'remember_token',
    ];
    public function getAuthPassword()
    {
        return $this->pwd_visiteur;
    }
}
