<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class Password extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'username',
        'encrypted_password',
        'website',
        'notes',
        'category',
        'is_favorite',
    ];

    protected $casts = [
        'is_favorite' => 'boolean',
    ];

    // Encrypt password before saving
    public function setEncryptedPasswordAttribute($value)
    {
        $this->attributes['encrypted_password'] = Crypt::encryptString($value);
    }

    // Decrypt password when accessing
    public function getDecryptedPasswordAttribute()
    {
        return Crypt::decryptString($this->encrypted_password);
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shares()
    {
        return $this->hasMany(PasswordShare::class);
    }
}
