<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
    	'language_id',
        'name',
        'link',
        'on_off_submenu',
        'submenu',
        'order'
    ];

    public static function isPublicLink(string $url): bool
    {
        if (preg_match('/[\x00-\x20\\\\]/', $url)) {
            return false;
        }

        return (str_starts_with($url, '/') && !str_starts_with($url, '//'))
            || (str_starts_with($url, 'https://') && filter_var($url, FILTER_VALIDATE_URL) !== false);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}
