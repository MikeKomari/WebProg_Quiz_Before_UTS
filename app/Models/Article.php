<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;  
    protected $fillable = ['title', 'excerpt', 'content', 'category_id', 'writer_id', 'image', 'published_at', 'views'];
    public function category() { 
      return $this->belongsTo(Category::class); 
    }
    public function writer() { 
      return $this->belongsTo(Writer::class); 
    } 
}


