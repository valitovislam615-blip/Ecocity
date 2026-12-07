<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class RegisterRequest extends FormRequest {
 public function authorize():bool{return true;}
 public function rules():array{return ['name'=>'required|string|min:2|max:100','email'=>'required|email|max:255|unique:users,email','phone'=>['required','regex:/^\+7[0-9]{10}$/','unique:users,phone'],'password'=>'required|string|min:8|confirmed|regex:/[A-Za-zА-Яа-я]/|regex:/[0-9]/'];}
 protected function prepareForValidation():void{$this->merge(['email'=>mb_strtolower(trim((string)$this->email)),'phone'=>preg_replace('/[\s()\-]/','',(string)$this->phone)]);}
}
