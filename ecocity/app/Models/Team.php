<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Team extends Model {
 protected $fillable=['name','description','captain_id','is_dissolved'];
 protected $casts=['is_dissolved'=>'boolean'];
 public function captain(){return $this->belongsTo(User::class,'captain_id');}
 public function members(){return $this->hasMany(TeamMember::class)->whereNull('left_at');}
 public function requests(){return $this->hasMany(TeamJoinRequest::class);}
 public function registrations(){return $this->hasMany(EventRegistration::class);}
}
