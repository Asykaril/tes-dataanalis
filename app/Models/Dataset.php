<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dataset extends Model
{
    protected $fillable = [

        'user_id',

        'nama_dataset',

        'nama_file',

        'sheet',

        'jumlah_baris',

        'jumlah_kolom'

    ];

}