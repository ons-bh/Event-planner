<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'place',
        'capacity',
        'price',
        'is_free',
        'image',
        'status',
        'category_id',
        'created_by',

    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_free' => 'boolean',
    ];

    /**
     * Relation avec User (créateur de l'événement)
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relation avec Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relation avec Registration (inscriptions)
     */
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Relation Many-to-Many avec User (utilisateurs inscrits)
     */
    public function participants()
    {
        return $this->belongsToMany(User::class, 'registrations')
            ->withTimestamps();
    }

    /**
     * Accesseur pour l'URL de l'image
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/'.$this->image);
        }

        // Image par défaut si aucune image n'est définie
        return asset('images/default-event.jpg');
    }

    /**
     * Vérifier s'il reste des places disponibles
     */
    public function hasAvailableSeats()
    {
        return $this->registrations()->count() < $this->capacity;
    }

    /**
     * Obtenir le nombre de places restantes
     */
    public function getAvailableSeatsAttribute()
    {
        return $this->capacity - $this->registrations()->count();
    }

    /**
     * Vérifier si un utilisateur est inscrit à cet événement
     */
    public function isUserRegistered($userId)
    {
        return $this->registrations()
            ->where('user_id', $userId)
            ->exists();
    }

    // Méthode pour retourner le nombre de places restantes
    public function remainingSeats()
    {
        return $this->capacity - $this->registrations()->count();
    }
}
