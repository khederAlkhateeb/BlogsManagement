<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;
    protected $fillable = ['name'];

    public function blogs(){
        return $this->belongsToMany(Blog::class,'blog_category','category_id','blog_id');
    }
}
