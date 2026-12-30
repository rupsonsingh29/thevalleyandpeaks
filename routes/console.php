<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Article;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



Schedule::call(function () {
    Article::where('status', 'scheduled')
        ->where('scheduled_at', '<=', now())
        ->get()
        ->each->update(['status' => 'published']);
})->everyMinute();