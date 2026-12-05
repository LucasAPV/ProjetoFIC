<?php
namespace App\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class FlightHistoryListService
{
    public function listar(): Collection
    {
        $user = Auth::user();

        if (!$user) {
            return new Collection();
        }

        return $user->flightSearches()->with('flights')->latest()->get();
    }
}

