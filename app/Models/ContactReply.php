<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactReply extends Model
{
    protected $fillable = ['ticket_id', 'user_id', 'message', 'is_admin'];

    protected $casts = ['is_admin' => 'boolean'];

    public function ticket()
    {
        return $this->belongsTo(ContactTicket::class, 'ticket_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
