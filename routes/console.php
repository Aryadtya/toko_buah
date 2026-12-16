<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('pesanan:kedaluwarsa')->everyMinute()->withoutOverlapping();
Schedule::command('pesanan:selesai-otomatis')->daily();
