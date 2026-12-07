<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Event extends Model {
 protected $fillable=['direction_id','title','description','starts_at','ends_at','address','capacity','registration_starts_at','registration_ends_at','status','image','cancel_reason'];
 protected $casts=['starts_at'=>'datetime','ends_at'=>'datetime','registration_starts_at'=>'datetime','registration_ends_at'=>'datetime'];
 public function direction(){return $this->belongsTo(Direction::class);}
 public function registrations(){return $this->hasMany(EventRegistration::class);}
 public function getOccupiedAttribute(){return (int)$this->registrations()->where('status','confirmed')->withCount('members')->get()->sum('members_count');}
 public function getFreeAttribute(){return max(0,$this->capacity-$this->occupied);}
}
