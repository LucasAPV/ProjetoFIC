<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de Consultas</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['"IBM Plex Mono"', 'monospace'],
                    },
                }
            }
        }
    </script>

    <style>
        .punch {
            position: absolute;
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 9999px;
            background: #0E1B2C;
        }
    </style>
</head>

<body class="bg-[#0E1B2C] font-sans min-h-screen">
<x-navbar />


<div class="max-w-3xl mx-auto px-4 py-12 md:py-20">

    <!-- Cabeçalho -->
    <header class="mb-10 md:mb-14">
        <div class="mb-6">
            <a href="{{ route('flights.index') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-[#C9973E] hover:text-[#DFB365] transition-colors">
                <span aria-hidden="true">&larr;</span>
                <span>Voltar para busca de voos</span>
            </a>
        </div>

        <h1 class="font-mono text-3xl md:text-5xl font-semibold text-[#FBF8F2] tracking-tight">
            Histórico de consultas
        </h1>
        <p class="mt-3 text-[#A9B4C4] max-w-lg">
            Consulte as pesquisas de voos registradas no banco de dados e refaça qualquer trajeto rapidamente.
        </p>
    </header>

    @if(session('status'))
        <div class="mb-8 bg-[#16273D] border border-[#C9973E]/40 text-[#FBF8F2] rounded-xl px-5 py-4 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <!-- CARD: Filtro de histórico em forma de bilhete -->
    <div class="relative bg-[#FBF8F2] rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
        <form action="{{ route('flights.history') }}" method="GET">

            <!-- Origem / Destino -->
            <div class="grid grid-cols-1 md:grid-cols-[1fr_auto_1fr] gap-6 p-8 md:p-10 items-end">
                <div class="flex flex-col">
                    <label for="departure_id" class="text-sm font-medium text-[#4B5568] mb-2">Filtrar por origem</label>
                    <input type="text" id="departure_id" name="departure_id" maxlength="3" placeholder="GRU"
                           value="{{ request('departure_id') }}"
                           class="uppercase font-mono text-xl font-semibold tracking-wider text-[#263041] bg-transparent border-b-2 border-[#D8D2C4] pb-2 focus:outline-none focus:border-[#C9973E] transition-colors">
                </div>

                <button type="button" id="swap-btn" aria-label="Trocar origem e destino"
                        class="hidden md:flex items-center justify-center w-10 h-10 mb-2 rounded-full border border-[#D8D2C4] text-[#8B93A1] hover:text-[#C9973E] hover:border-[#C9973E] transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 16V4M7 4L3 8M7 4l4 4" />
                        <path d="M17 8v12m0 0l4-4m-4 4l-4-4" />
                    </svg>
                </button>

                <div class="flex flex-col">
                    <label for="arrival_id" class="text-sm font-medium text-[#4B5568] mb-2">Filtrar por destino</label>
                    <input type="text" id="arrival_id" name="arrival_id" maxlength="3" placeholder="DCA"
                           value="{{ request('arrival_id') }}"
                           class="uppercase font-mono text-xl font-semibold tracking-wider text-[#263041] bg-transparent border-b-2 border-[#D8D2C4] pb-2 focus:outline-none focus:border-[#C9973E] transition-colors">
                </div>
            </div>

            <!-- Datas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 px-8 md:px-10 pb-8 md:pb-10">
                <div class="flex flex-col">
                    <label for="outbound_date" class="text-sm font-medium text-[#4B5568] mb-2">Data de ida</label>
                    <input type="date" id="outbound_date" name="outbound_date" value="{{ request('outbound_date') }}"
                           class="font-mono text-sm text-[#263041] bg-white border border-[#D8D2C4] rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#C9973E]">
                </div>
                <div class="flex flex-col">
                    <label for="return_date" class="text-sm font-medium text-[#4B5568] mb-2">Data de volta</label>
                    <input type="date" id="return_date" name="return_date" value="{{ request('return_date') }}"
                           class="font-mono text-sm text-[#263041] bg-white border border-[#D8D2C4] rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#C9973E]">
                </div>
            </div>

            <!-- Perfuração do bilhete -->
            <div class="relative border-t-2 border-dashed border-[#D8D2C4]">
                <span class="punch -left-3 -top-3"></span>
                <span class="punch -right-3 -top-3"></span>
            </div>

            <!-- Canhoto: ações do filtro -->
            <div class="flex flex-wrap items-center justify-between gap-4 px-8 md:px-10 py-6 bg-[#F3EEE3]">
                <a href="{{ route('flights.history') }}"
                   class="text-sm font-medium text-[#4B5568] hover:text-[#0E1B2C] transition-colors">
                    Limpar filtros
                </a>
                <button type="submit"
                        class="bg-[#0E1B2C] text-[#FBF8F2] font-medium px-8 py-3 rounded-lg hover:bg-[#1B2C42] focus:outline-none focus:ring-2 focus:ring-[#C9973E] focus:ring-offset-2 focus:ring-offset-[#F3EEE3] transition-colors">
                    Filtrar histórico
                </button>
            </div>
        </form>
    </div>

    <!-- LISTAGEM DO HISTÓRICO -->
    <section class="mt-14">
        <div class="flex items-baseline justify-between mb-6">
            <h2 class="font-mono text-xl font-semibold text-[#FBF8F2]">Consultas registradas</h2>
            @if($histories->count() > 0)
                <p class="text-sm font-mono text-[#8B93A1]">
                    {{ $histories->count() }} {{ $histories->count() === 1 ? 'consulta encontrada' : 'consultas encontradas' }}
                </p>
            @endif
        </div>

        <div class="flex flex-col gap-4">
            @forelse($histories as $history)
                @php
                    $menorPreco = $history->flights->min('price');
                    $totalResultados = $history->flights->count();
                @endphp

                <div class="relative flex flex-col md:flex-row bg-[#FBF8F2] rounded-2xl overflow-hidden shadow-lg shadow-black/30">

                    <div class="flex-1 p-6 md:p-7">
                        <div class="flex items-center gap-3 font-mono text-lg font-semibold text-[#263041]">
                            <span>{{ strtoupper($history->origin) }}</span>
                            <span class="text-[#C9973E]">&rarr;</span>
                            <span>{{ strtoupper($history->destination) }}</span>
                        </div>

                        <div class="flex flex-wrap gap-x-6 gap-y-1 text-sm text-[#6B7686] mt-2">
                            <span>
                                Ida: <strong class="font-mono font-medium text-[#263041]">{{ $history->departure_date->format('d/m/Y') }}</strong>
                            </span>
                            @if($history->return_date)
                                <span>
                                    Volta: <strong class="font-mono font-medium text-[#263041]">{{ $history->return_date->format('d/m/Y') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="inline-block text-xs font-medium text-[#4B5568] bg-[#EFEAE0] rounded-full px-3 py-1">
                                Consultado em {{ $history->created_at->format('d/m/Y H:i') }}
                            </span>

                            <span class="inline-block text-xs font-medium text-[#4B5568] bg-[#EFEAE0] rounded-full px-3 py-1">
                                {{ $totalResultados }} {{ $totalResultados === 1 ? 'resultado' : 'resultados' }}
                            </span>
                        </div>
                    </div>

                    <!-- Perfuração vertical -->
                    <div class="hidden md:block relative w-px border-l-2 border-dashed border-[#D8D2C4]">
                        <span class="punch -top-3 -left-3"></span>
                        <span class="punch -bottom-3 -left-3"></span>
                    </div>

                    <div class="flex flex-col items-center justify-center gap-3 md:w-48 bg-[#F3EEE3] p-6 text-center">
                        @if($menorPreco)
                            <p class="font-mono text-xl font-semibold text-[#2F6F4E]">
                                R$ {{ number_format($menorPreco, 2, ',', '.') }}
                            </p>
                        @endif

                        <a href="{{ route('flights.index', [
                                'departure_id' => $history->origin,
                                'arrival_id' => $history->destination,
                                'outbound_date' => $history->departure_date->format('Y-m-d'),
                                'return_date' => $history->return_date ? $history->return_date->format('Y-m-d') : null,
                            ]) }}"
                           class="inline-flex items-center justify-center w-full bg-[#0E1B2C] text-[#FBF8F2] text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-[#1B2C42] focus:outline-none focus:ring-2 focus:ring-[#C9973E] transition-colors">
                            Refazer busca
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-[#16273D] border border-[#233247] rounded-2xl p-10 text-center">
                    <p class="text-[#C7CEDA]">Nenhuma consulta encontrada no histórico.</p>
                    <p class="text-sm text-[#8B93A1] mt-1">
                        Realize uma busca de voos ou tente ajustar os filtros informados.
                    </p>
                    <a href="{{ route('flights.index') }}"
                       class="inline-block mt-6 bg-[#C9973E] text-[#0E1B2C] font-medium px-6 py-2.5 rounded-lg hover:bg-[#D9A74E] transition-colors">
                        Buscar voos
                    </a>
                </div>
            @endforelse
        </div>
    </section>
</div>

<script>
    document.getElementById('swap-btn')?.addEventListener('click', function () {
        const departure = document.getElementById('departure_id');
        const arrival = document.getElementById('arrival_id');
        [departure.value, arrival.value] = [arrival.value, departure.value];
    });
</script>

</body>

</html>
