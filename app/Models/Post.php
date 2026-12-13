<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HashFactory;

class Post extends Model
{
    use HashFactory;

    protected $fillable = ['title','description'];

    protected $guarded = []; // don't CRUD
}
