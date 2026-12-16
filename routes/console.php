<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('pesanan:kedaluwarsa')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('pesanan:selesai-otomatis')->daily();
