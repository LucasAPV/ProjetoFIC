<?php

namespace App\Http\Controllers;

use App\Service\FlightHistoryInsertService;
use App\Service\FlightService;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    protected $flightService;
    protected $flightHistoryInsertService;

    public function __construct(
        FlightService $flightService,
        FlightHistoryInsertService $flightHistoryInsertService
    ) {
        $this->flightService = $flightService;
        $this->flightHistoryInsertService = $flightHistoryInsertService;
    }

    public function index(Request $request)
    {
        $bestFlights = $this->flightService->getBestFlights($request);

        if ($request->hasAny(['departure_id', 'arrival_id', 'outbound_date', 'return_date'])) {
            $dadosConsulta = [
                'departure_id' => strtoupper($request->input('departure_id', 'GRU')),
                'arrival_id' => strtoupper($request->input('arrival_id', 'DCA')),
                'outbound_date' => $request->input('outbound_date', now()->format('Y-m-d')),
                'return_date' => $request->input('return_date'),
            ];

            $this->flightHistoryInsertService->inserir($dadosConsulta, $bestFlights);
        }

        return view('flights.index', compact('bestFlights'));
    }
}
