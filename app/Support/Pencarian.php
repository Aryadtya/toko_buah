<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/** Penyesuaian kecil agar kueri berperilaku sama di MySQL (lokal) dan Postgres (Vercel). */
class Pencarian
{
    /** Operator pencarian teks: Postgres membedakan huruf besar/kecil kecuali memakai ILIKE. */
    public static function like(): string
    {
        return DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
    }

    /** Urut menurun; di Postgres nilai NULL otomatis di depan, jadi dipindah ke belakang seperti di MySQL. */
    public static function urutTurun(Builder $query, string $kolom): Builder
    {
        return DB::connection()->getDriverName() === 'pgsql'
            ? $query->orderByRaw("{$kolom} desc nulls last")
            : $query->orderByDesc($kolom);
    }
}
