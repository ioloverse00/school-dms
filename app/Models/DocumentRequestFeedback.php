<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentRequestFeedback extends Model
{
    protected $fillable = ['user_id', 'rating', 'comment'];

    protected $casts = ['rating' => 'integer'];

    public function documentRequest()
    {
        return $this->belongsTo(DocumentRequest::class);
    }
}
