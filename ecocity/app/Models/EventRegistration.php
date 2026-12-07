<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EventRegistration extends Model { protected $fillable=['event_id','team_id','status']; public function event(){return $this->belongsTo(Event::class);} public function team(){return $this->belongsTo(Team::class);} public function members(){return $this->hasMany(EventRegistrationMember::class);} }
