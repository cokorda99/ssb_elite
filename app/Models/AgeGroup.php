<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class AgeGroup extends Model
{
    protected $fillable = ['name','min_age','max_age','monthly_fee','description','is_active'];
    protected $casts = ['is_active'=>'boolean','monthly_fee'=>'integer'];
    public function students(): HasMany { return $this->hasMany(Student::class); }
}
