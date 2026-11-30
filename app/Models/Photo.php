<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Throwable;

class Photo extends Model
{
    protected $fillable = ['file'];

    public static function fromUpload(UploadedFile $file): self
    {
        Validator::make(['image' => $file], [
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
        ])->validate();

        $path = $file->store('', 'site-media');
        try {
            return self::create(['file' => $path]);
        } catch (Throwable $error) {
            Storage::disk('site-media')->delete($path);
            throw $error;
        }
    }
}
