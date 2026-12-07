<?php
namespace App\Services;
use App\Models\{Event,Team,EventRegistration,EventRegistrationMember};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class EventRegistrationService {
 public function register(Event $event, Team $team):EventRegistration {
  return DB::transaction(function() use($event,$team){
   $event=Event::whereKey($event->id)->lockForUpdate()->firstOrFail();
   abort_unless($event->status==='open',403,'Регистрация закрыта.');
   $now=now();
   if($now->lt($event->registration_starts_at)) throw ValidationException::withMessages(['event'=>'Регистрация ещё не началась.']);
   if($now->gt($event->registration_ends_at)) throw ValidationException::withMessages(['event'=>'Регистрация закрыта.']);
   $members=$team->members()->count();
   if($members<config('ecocity.min_team_size')) throw ValidationException::withMessages(['team'=>'Недостаточно участников команды.']);
   if($members>config('ecocity.max_team_size')) throw ValidationException::withMessages(['team'=>'Превышен лимит участников команды.']);
   if(EventRegistration::where('event_id',$event->id)->where('team_id',$team->id)->whereIn('status',['confirmed','waitlist'])->exists()) throw ValidationException::withMessages(['team'=>'Команда уже зарегистрирована.']);
   $occupied=EventRegistration::where('event_id',$event->id)->where('status','confirmed')->withCount('members')->get()->sum('members_count');
   if($event->capacity-$occupied<$members) throw ValidationException::withMessages(['event'=>'Недостаточно свободных мест. Используйте лист ожидания.']);
   $registration=EventRegistration::create(['event_id'=>$event->id,'team_id'=>$team->id,'status'=>'confirmed']);
   foreach($team->members as $member) EventRegistrationMember::create(['event_registration_id'=>$registration->id,'user_id'=>$member->user_id]);
   return $registration;
  });
 }
}
