<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Lejojmë caktimin në grup të emrit të kategorisë.
#[Fillable(['name'])]
class Category extends Model
{
    // Një kategori ka shumë ide; Eloquent i lidh përmes category_id te tabela ideas.
    public function ideas(): HasMany
    {
        return $this->hasMany(Idea::class);
    }
}
