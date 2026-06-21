<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Category extends Model
{
    protected $fillable = ['name', 'icon'];

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
