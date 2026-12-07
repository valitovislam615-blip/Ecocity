<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\Event;
class CloseEventRegistrations extends Command {
 protected $signature='events:close-registrations';
 protected $description='Закрывает регистрацию мероприятий по окончании периода';
 public function handle():int {
  $count=Event::where('status','open')->where('registration_ends_at','<',now())->update(['status'=>'closed','updated_at'=>now()]);
  $this->info("Обработано мероприятий: {$count}");
  return self::SUCCESS;
 }
}
