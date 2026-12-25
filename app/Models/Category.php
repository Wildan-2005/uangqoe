<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'type',
        'color',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    public static function seedDefaultsForUser(User $user): void
    {
        $defaults = [
            ['name' => 'Gaji / Uang Saku', 'type' => 'pemasukan', 'color' => '#10b981'],
            ['name' => 'Usaha / Freelance', 'type' => 'pemasukan', 'color' => '#059669'],
            ['name' => 'Pemasukan Lainnya', 'type' => 'pemasukan', 'color' => '#34d399'],

            ['name' => 'Makan & Minum', 'type' => 'pengeluaran', 'color' => '#ef4444'],
            ['name' => 'Transportasi', 'type' => 'pengeluaran', 'color' => '#f97316'],
            ['name' => 'Tagihan & Utilitas', 'type' => 'pengeluaran', 'color' => '#eab308'],
            ['name' => 'Belanja & Hiburan', 'type' => 'pengeluaran', 'color' => '#8b5cf6'],
            ['name' => 'Kesehatan', 'type' => 'pengeluaran', 'color' => '#ec4899'],
            ['name' => 'Pengeluaran Lainnya', 'type' => 'pengeluaran', 'color' => '#64748b'],

            ['name' => 'Tabungan Umum', 'type' => 'tabungan', 'color' => '#0ea5e9'],
            ['name' => 'Dana Darurat', 'type' => 'tabungan', 'color' => '#0284c7'],
        ];

        foreach ($defaults as $item) {
            self::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'name' => $item['name'],
                    'type' => $item['type'],
                ],
                ['color' => $item['color']]
            );
        }
    }
}