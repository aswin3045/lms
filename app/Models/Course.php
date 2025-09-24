<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    protected $fillable = ['title','description','price'];

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_user');
    }

    public function scopeSearch($query, $term)
    {
        if (!empty($term)) {
            $term = "%{$term}%";
            $query->where('title', 'like', $term)
            ->orWhere('description', 'like', $term);
        }
    }
    public function courses()
{
    return $this->belongsToMany(\App\Models\Course::class, 'course_user')->withTimestamps();
}

}
