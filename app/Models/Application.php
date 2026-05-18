<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    public $timestamps = false;

    protected $table = 'applyform';

    protected $primaryKey = 'Matric';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'NAME',
        'Matric',
        'Faculty',
        'Programme',
        'PhoneNo',
        'Session',
        'Photo',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'Matric', 'matric');
    }

    public function programmeLabel(): string
    {
        return config('matric.programmes.'.$this->Programme, 'N/A');
    }

    public function cardStyleClass(): string
    {
        $code = $this->Programme ?? '';

        if (in_array($code, config('matric.diploma_codes'), true)) {
            return 'diploma-card';
        }

        if (in_array($code, config('matric.bachelor_codes'), true)) {
            return 'bachelor-card';
        }

        return 'default-card';
    }

    public function photoUrl(): string
    {
        $filename = is_string($this->Photo) ? $this->Photo : '';

        return \App\Support\StudentPhotoStorage::url($filename);
    }
}
