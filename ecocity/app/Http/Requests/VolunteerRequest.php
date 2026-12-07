<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class VolunteerRequest extends FormRequest {
 public function authorize():bool{return !auth()->check();}
 public function rules():array{return ['name'=>'required|string|min:2|max:100','email'=>'required|email|max:255','phone'=>['required','regex:/^\+7[0-9]{10}$/'],'participation_type'=>'required|in:individual,team','team_name'=>'nullable|required_if:participation_type,team|string|max:100','direction_id'=>'required|exists:directions,id','preferred_times'=>'required|array|min:1','preferred_times.*'=>'in:weekdays_morning,weekdays_evening,weekends','comment'=>'nullable|string|max:1000','consent'=>'accepted'];}
 protected function prepareForValidation():void{$this->merge(['email'=>mb_strtolower(trim((string)$this->email)),'phone'=>preg_replace('/[\s()\-]/','',(string)$this->phone)]);}
}
