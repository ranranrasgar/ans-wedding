<?php

return [
    /*
    | Booking berstatus "Menunggu Pembayaran" yang belum membayar DP sama sekali
    | dibatalkan otomatis setelah sekian jam sejak dibuat (lihat bookings:expire-unpaid).
    */
    'unpaid_expiry_hours' => (int) env('BOOKING_UNPAID_EXPIRY_HOURS', 48),

    /* Status booking yang mengisi kuota tanggal vendor. */
    'occupying_statuses' => ['confirmed', 'in_preparation', 'completed'],
];
