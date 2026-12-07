<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VolunteerApplication extends Model { protected $fillable=['name','email','phone','participation_type','team_name','direction_id','preferred_times','comment','status','decision_reason']; protected $casts=['preferred_times'=>'array']; }
