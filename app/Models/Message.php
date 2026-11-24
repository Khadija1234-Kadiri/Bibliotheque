<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Import the User model

class Message extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',       // null pour un invité
        'type',          // 'user', 'bot' ou 'contact'
        'sender_name',   // nom saisi dans le formulaire de contact
        'sender_email',  // email saisi dans le formulaire de contact
        'content',       // contenu du message
        'read_at',       // date de lecture par l'admin
    ];

    /**
     * Get the user that owns the message (if applicable).
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

