<?php


use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

app(\Illuminate\Console\Scheduling\Schedule::class)
    ->command('fuel:refresh')
    ->dailyAt('06:00')
    ->timezone('Asia/Karachi');

app(\Illuminate\Console\Scheduling\Schedule::class)
    ->command('engagement:send-reminders')
    ->everyMinute();

