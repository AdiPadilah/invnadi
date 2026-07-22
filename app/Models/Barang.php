<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Barang extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logUnguarded()
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created'  => 'Menambahkan barang baru: ' . $this->nama_barang,
                'updated'  => 'Memperbarui barang: ' . $this->nama_barang,
                'deleted'  => 'Menghapus barang: ' . $this->nama_barang,
                default    => $eventName . ' barang: ' . $this->nama_barang,
            });
    }

    protected $guarded = ['id'];

    
    protected $casts = [
        'tanggal_pengadaan' => 'date',
    ];
    
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
    
    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }
}
