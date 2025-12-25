<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomBranding extends Model
{
    protected $table = 'custom_branding';

    protected $fillable = [
        'user_id',
        'company_name',
        'logo_path',
        'primary_color',
        'secondary_color',
        'favicon_path',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
