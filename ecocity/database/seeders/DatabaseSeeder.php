<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\{User,Direction,Event};
use Illuminate\Support\Facades\Hash; use Illuminate\Support\Carbon;
class DatabaseSeeder extends Seeder { public function run():void {
 foreach([['admin@ecocity.wsk','Администратор EcoCity','adminpass','admin'],['user01@ecocity.wsk','Алия Садыкова','userpass1','user'],['user02@ecocity.wsk','Иван Петров','userpass1','user']] as [$email,$name,$pass,$role]) User::updateOrCreate(['email'=>$email],['name'=>$name,'phone'=>'+7701'.str_pad((string)(User::count()+1),7,'0',STR_PAD_LEFT),'password'=>Hash::make($pass),'role'=>$role]);
 $dirs=[['Уборка парков и скверов','parks'],['Очистка берегов водоёмов','water'],['Уборка городских улиц','streets'],['Озеленение территорий','greening']];
 foreach($dirs as [$name,$slug])Direction::firstOrCreate(['slug'=>$slug],['name'=>$name]);
 $images=['event-park.jpg','event-river.jpg','event-street.jpg','event-greening.jpg'];
 foreach(Direction::all() as $i=>$d) Event::firstOrCreate(['title'=>['Субботник в Центральном парке','Очистка берега реки Есиль','Чистые улицы города','Высадка деревьев в сквере'][$i]],['direction_id'=>$d->id,'description'=>'Приглашаем волонтёров принять участие в экологическом мероприятии. Вместе сделаем наш город чище, зеленее и комфортнее для жителей.','starts_at'=>now()->addDays(7+$i*7)->setTime(10,0),'ends_at'=>now()->addDays(7+$i*7)->setTime(13,0),'address'=>['Президентский парк, Астана','Набережная реки Есиль, Астана','Проспект Мангилик Ел, Астана','Сквер Победы, Астана'][$i],'capacity'=>30,'registration_starts_at'=>now()->subDays(2),'registration_ends_at'=>now()->addDays(5+$i*7),'status'=>'open','image'=>'media/images/'.$images[$i]]);
 } }
