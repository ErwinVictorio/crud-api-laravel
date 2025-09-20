<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    //

    protected $table = 'notes';

    protected $fillable = [
       'title',
        'user_id',
        'note'
    ];


    //each note belong to the user
    public function notes(){

        return $this->belongsTo(User::class);
    }
}
