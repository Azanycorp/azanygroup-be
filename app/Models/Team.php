<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'role',
    'email',
    'position',
    'profile_image',
    'social_image',
    'social_link',
    'bio',
    'meta_title',
    'meta_description',
    'is_published',
])]
class Team extends Model {}
