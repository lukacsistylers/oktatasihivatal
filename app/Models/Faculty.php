<?php

declare(strict_types=1);


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Faculty extends Model
{
    protected $fillable = ['university', 'faculty', 'major'];

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }
}
