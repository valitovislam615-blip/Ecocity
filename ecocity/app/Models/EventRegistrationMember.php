<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EventRegistrationMember extends Model { protected $fillable=['event_registration_id','user_id','attended']; protected $casts=['attended'=>'boolean']; }
