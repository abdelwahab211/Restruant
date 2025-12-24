<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug', 'description'];

     public function meals(){ 
        return $this->hasMany(Meal::class); 
    } 
    public function index() { 
    $categories = Category::latest()->get(); 
        return view('categories.index', compact('categories')); 
}
}
