<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['section', 'question', 'answer', 'published_date', 'is_published'])]
class Faq extends Model
{
    //
}
