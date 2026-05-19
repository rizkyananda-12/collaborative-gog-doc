<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['user_id', 'title', 'content', 'yjs_document_id'];
    
    public function versions()
    {
        return $this->hasMany(DocumentVersion::class);
    }
    
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}