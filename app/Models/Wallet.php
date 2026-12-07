<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wallet extends Model
{
    protected $table = 'wallets';
    protected $primaryKey = 'WalletID';
    public $incrementing = false;   // WalletID is not AUTO_INCREMENT in the existing schema
    public $timestamps = false;

    protected $fillable = ['WalletID', 'UserID', 'Balance'];

    protected function casts(): array
    {
        return ['Balance' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
}
