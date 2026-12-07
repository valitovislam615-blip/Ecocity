<?php
return [
 'name'=>env('APP_NAME','EcoCity'),'env'=>env('APP_ENV','production'),'debug'=>(bool)env('APP_DEBUG',false),'url'=>env('APP_URL','http://localhost'),'timezone'=>env('APP_TIMEZONE','Asia/Almaty'),'locale'=>env('APP_LOCALE','ru'),'fallback_locale'=>'ru','faker_locale'=>'ru_RU','key'=>env('APP_KEY'),'cipher'=>'AES-256-CBC',
 'previous_keys'=>array_filter(explode(',',env('APP_PREVIOUS_KEYS',''))),
 'maintenance'=>['driver'=>env('APP_MAINTENANCE_DRIVER','file'),'store'=>env('APP_MAINTENANCE_STORE','database')],
];
