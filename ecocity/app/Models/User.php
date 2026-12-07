<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class User extends Authenticatable {
 use HasFactory, Notifiable;
 protected $fillable=['name','email','phone','password','role','is_blocked','must_change_password'];
 protected $hidden=['password','remember_token'];
 protected $casts=['email_verified_at'=>'datetime','password'=>'hashed','is_blocked'=>'boolean','must_change_password'=>'boolean'];
 public function teamMembership(){return $this->hasOne(TeamMember::class)->whereNull('left_at');}
 public function ledTeams(){return $this->hasMany(Team::class,'captain_id');}
 public function isAdmin():bool{return $this->role==='admin';}
}
