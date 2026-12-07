<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class EventRequest extends FormRequest {
 public function authorize():bool{return auth()->check()&&auth()->user()->isAdmin();}
 public function rules():array{return ['direction_id'=>'required|exists:directions,id','title'=>'required|string|min:5|max:150','description'=>'required|string|min:50|max:10000','starts_at'=>'required|date','ends_at'=>'required|date|after:starts_at','address'=>'required|string|max:255','capacity'=>'required|integer|min:'.config('ecocity.min_team_size').'|max:1000','registration_starts_at'=>'required|date','registration_ends_at'=>'required|date|after_or_equal:registration_starts_at|before_or_equal:starts_at'];}
}
