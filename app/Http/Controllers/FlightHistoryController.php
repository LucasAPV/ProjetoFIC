<?php

namespace App\Http\Controllers;

use App\Service\FlightHistoryListService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlightHistoryController extends Controller
{
    protected $flightHistoryListService;

    public function __construct(FlightHistoryListService $flightHistoryListService)
    {
        $this->flightHistoryListService = $flightHistoryListService;
    }

    /**
     * Exibe a página com o histórico de consultas registradas no banco de dados.
     */
    public function index(Request $request): View
    {
        $histories = $this->flightHistoryListService->listar();

        if ($request->filled('departure_id')) {
            $origem = strtoupper(trim($request->input('departure_id')));
            $histories = $histories->where('origin', $origem);
        }

        if ($request->filled('arrival_id')) {
            $destino = strtoupper(trim($request->input('arrival_id')));
            $histories = $histories->where('destination', $destino);
        }

        if ($request->filled('outbound_date')) {
            $dataIda = $request->input('outbound_date');
            $histories = $histories->filter(function ($item) use ($dataIda) {
                return $item->departure_date->format('Y-m-d') === $dataIda;
            });
        }

        if ($request->filled('return_date')) {
            $dataVolta = $request->input('return_date');
            $histories = $histories->filter(function ($item) use ($dataVolta) {
                return $item->return_date && $item->return_date->format('Y-m-d') === $dataVolta;
            });
        }

        return view('flights.history', compact('histories'));
    }
}
