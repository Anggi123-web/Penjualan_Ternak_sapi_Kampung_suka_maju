<?php

use App\Models\Transaksi;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('transaksi:auto-complete', function () {
    $count = Transaksi::autoCompleteExpiredOrders();
    $this->info("Berhasil mengonfirmasi otomatis {$count} pesanan yang melewati batas waktu 3 hari.");
})->purpose('Konfirmasi selesai otomatis pesanan dikirim yang melewati batas 3 hari');

Schedule::call(function () {
    Transaksi::autoCompleteExpiredOrders();
})->hourly();
