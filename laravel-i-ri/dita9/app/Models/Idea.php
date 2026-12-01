<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Vetëm këto fusha mund të caktohen në grup me create/update; kjo nuk zëvendëson validimin.
#[Fillable(['title', 'description', 'category_id', 'user_id'])]
// Sipas konventës, modeli Idea lidhet me tabelën ideas në databazë.
class Idea extends Model
{
    // Çdo ide i përket një kategorie; lidhja përdor kolonën category_id.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
