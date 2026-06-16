<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Model;



class Article extends Model
{
    protected $guarded = []; 
                             
    protected $fillable = [
        'title',
        'slug',
        'tag',
        'image',
        'excerpt',  
        'content',  
        'is_published',
    ];
}
