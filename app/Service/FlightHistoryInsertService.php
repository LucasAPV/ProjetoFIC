<?php

namespace App\Service;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class FlightHistoryInsertService
{
    public function inserir(array $dadosConsulta, array $bestFlights = []): bool
    {
        try {
            return DB::transaction(function () use ($dadosConsulta, $bestFlights) {

                $user = Auth::user();

                if (!$user) {
                    return false;
                }

                $flightSearch = $user->flightSearches()->create([
                    'origin' => $dadosConsulta['departure_id'],
                    'destination' => $dadosConsulta['arrival_id'],
                    'departure_date' => $dadosConsulta['outbound_date'],
                    'return_date' => $dadosConsulta['return_date'] ?: null,
                ]);

                foreach ($bestFlights as $flight) {

                    $duration = data_get($flight, 'total_duration');
                    $price = data_get($flight, 'price');

                    if (!is_numeric($duration) || !is_numeric($price)) {
                        continue;
                    }

                    $flightSearch->flights()->create([
                        'departure_airport_name' => data_get($flight, 'departure_airport.name'),
                        'arrival_airport_name' => data_get($flight, 'arrival_airport.name'),
                        'departure_at' => data_get($flight, 'departure_airport.time'),
                        'arrival_at' => data_get($flight, 'arrival_airport.time'),
                        'duration_minutes' => $duration,
                        'stops' => max(count(data_get($flight, 'flights', [])) - 1, 0),
                        'price' => $price,
                    ]);
                }

                return true;
            });

        } catch (Throwable $e) {
            report($e);
            return false;
        }
    }
}
