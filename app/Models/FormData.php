<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormData extends Model
{
    use HasFactory;

    protected $table = 'forms_data';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'data',
        'form_id',
        'user_id'
    ];

    public function form() {
        return $this->belongsTo(Form::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
