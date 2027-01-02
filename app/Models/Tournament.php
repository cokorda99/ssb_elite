<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Tournament extends Model
{
    protected $fillable = ['title','banner_path','event_at','location','description','age_level','status'];
    protected $casts = ['event_at' => 'datetime'];
}
