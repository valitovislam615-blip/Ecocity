<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TeamMember extends Model { protected $fillable=['team_id','user_id','joined_at','left_at','leave_reason']; protected $casts=['joined_at'=>'datetime','left_at'=>'datetime']; public function user(){return $this->belongsTo(User::class);} public function team(){return $this->belongsTo(Team::class);} }
