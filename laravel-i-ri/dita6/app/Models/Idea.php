<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

// Vetëm këto fusha mund të caktohen në grup me create/update; kjo nuk zëvendëson validimin.
#[Fillable(['title', 'description'])]
// Sipas konventës, modeli Idea lidhet me tabelën ideas në databazë.
class Idea extends Model {}
