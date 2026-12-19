<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class House extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'locataire_id', // Ajouté pour lier le locataire
        'title',
        'description',
        'price',
        'address',
        'image',
        'status',       // 'status' ou 'statut' selon votre table
    ];

    // Une maison appartient à un gestionnaire (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Une maison appartient à un locataire (quand elle est louée)
    public function locataire()
    {
        return $this->belongsTo(Locataire::class);
    }

    // Une maison peut avoir plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Une maison peut avoir plusieurs baux
    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function isOccupied(): bool
    {
        return $this->locataire_id !== null
            || $this->leases()->where('status', 'actif')->exists();
    }

    public function syncOccupancyStatus(): void
    {
        $status = $this->isOccupied() ? 'louee' : 'disponible';

        if ($this->status !== $status) {
            $this->updateQuietly(['status' => $status]);
        }
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image || ! Storage::disk('public')->exists($this->image)) {
            return null;
        }

        return Storage::disk('public')->url($this->image);
    }
}
