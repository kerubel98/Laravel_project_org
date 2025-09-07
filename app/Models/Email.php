<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    /** @use HasFactory<\Database\Factories\EmailFactory> */
    use HasFactory;
    protected $guarded = [];

    public function mailbox()
    {
        return $this->belongsTo(Mailbox::class);
    }
    public function attchments()
    {
        return $this->hasMany(EmailAttachemnts::class);
    }

}
