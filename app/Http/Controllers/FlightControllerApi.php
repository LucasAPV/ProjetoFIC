<?php

namespace App\Http\Controllers;

use App\Service\FlightHistoryInsertService;
use App\Service\FlightService;
use Illuminate\Http\Request;

class FlightControllerApi extends Controller
{
    public function best_flights(Request $request)
    {
        $service = app(FlightService::class);
        $bestFlights = $service->getBestFlights($request);

        // Registra a consulta no banco de dados usando o serviço de inserção
        if ($request->hasAny(['departure_id', 'arrival_id', 'outbound_date', 'return_date'])) {
            $insertService = app(FlightHistoryInsertService::class);

            $dadosConsulta = [
                'departure_id' => strtoupper($request->input('departure_id', 'GRU')),
                'arrival_id' => strtoupper($request->input('arrival_id', 'DCA')),
                'outbound_date' => $request->input('outbound_date', now()->format('Y-m-d')),
                'return_date' => $request->input('return_date'),
            ];

            $insertService->inserir($dadosConsulta, $bestFlights);
        }

        // Retorno do Json
        return $bestFlights;
    }
}
