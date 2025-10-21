<?php

namespace App\Models;


use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    protected $table = 'borrows';
    protected $fillable = [
        'book_id',
        'user_id',
        'contact',
        'quantity',
        'borrowed_at',
        'due_at',
        'returned_at',
        'status',
    ];
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🧠 Otomatis tambahkan stok kembali saat status berubah ke dikembalikan
     protected static function booted()
    {
        static::updated(function ($borrow) {
            // Cek kalau status berubah jadi dikembalikan
            if ($borrow->isDirty('status') && $borrow->status === 'dikembalikan') {
                // Isi returned_at otomatis kalau belum ada
                if (is_null($borrow->returned_at)) {
                    $borrow->updateQuietly(['returned_at' => Carbon::now()]);
                }

                // Tambahkan stok kembali
                $borrow->book->increment('stock', $borrow->quantity);
            }
        });
    }
}
