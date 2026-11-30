<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'main_image_url',
        'main_link',
        'sub_image_1_url',
        'sub_link_1',
        'sub_image_2_url',
        'sub_link_2',
        'sub_image_3_url',
        'sub_link_3',
        'bottom_image_url',
        'bottom_link',
    ];
}
