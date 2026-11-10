<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactTicket extends Model
{
    protected $fillable = ['name', 'email', 'subject', 'message', 'status', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(ContactReply::class, 'ticket_id')->orderBy('created_at', 'asc');
    }

    public function latestReply()
    {
        return $this->hasOne(ContactReply::class, 'ticket_id')->latestOfMany();
    }
}
