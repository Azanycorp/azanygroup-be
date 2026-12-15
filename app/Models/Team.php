<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'name',
    'role',
    'email',
    'position',
    'profile_image',
    'social_image',
    'bio',
    'meta_title',
    'meta_description',
    'is_published',
])]
class Team extends Model
{

}
