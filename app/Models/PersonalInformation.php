<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class PersonalInformation extends Model
{
    use SoftDeletes;

    protected $table = 'personal_information';

    protected $fillable = [
        'user_id',
        'title',
        'type',
        'encrypted_data',
        'notes',
    ];

    // Encrypt data before saving
    public function setEncryptedDataAttribute($value)
    {
        if (is_array($value)) {
            $value = json_encode($value);
        }
        $this->attributes['encrypted_data'] = Crypt::encryptString($value);
    }

    // Decrypt data when accessing
    public function getDecryptedDataAttribute()
    {
        $decrypted = Crypt::decryptString($this->encrypted_data);
        return json_decode($decrypted, true) ?? $decrypted;
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
