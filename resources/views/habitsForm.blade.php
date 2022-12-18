<x-guest-layout>
    <div class="container" style="height: 100%">
        <div class="row header">
            <div class="col-12">
                <h1 class="titulo"><span>Fase de registro - </span>Frecuencia de Consumo</h1>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('habitsForm.store') }}">
            @csrf
            <div class="row content overflow-auto">
                <div class="table-responsive">
                    <table class="table-bordered table">
                        <thead class="text-center">
                            <tr>
                                <th rowspan="3" style="vertical-align : middle;text-align:center;">Grupo de aliementos</th>
                                <th colspan="17">Consumo medio durante el año pasado</th>
                            </tr>
                            <tr class="periodos">
                                <th rowspan="2" class="nunca">Nunca o casi nunca</th>
                                <th colspan="3" class="mensual">Mensualmente</th>
                                <th colspan="6" class="semanal">Semanalmente</th>
                                <th colspan="6" class="diario">Diariamente</th>
                            </tr>
                            <tr>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>5</th>
                                <th>6</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>5</th>
                                <th>≥6</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($errors->any())
                                <div style="color: red">
                                    @if (count($errors->all()) > 4)
                                        <p>
                                            Tienes que rellenar todos los campos para continuar.
                                        </p>
                                    @else
                                        @foreach ($errors->all() as $key => $error)
                                            <p>
                                                {{ $error }}
                                            </p>
                                        @endforeach
                                    @endif

                                </div>
                            @endif

                            @php($totalColumnas = 16)
                            @php($nfila = 0)
                            @foreach (json_decode($grupoAlimentos[0]['questions']) as $item)
                                <tr>
                                    <td>{{ $item }}</td>

                                    @php($nColumna = 1)
                                    @while ($nColumna <= $totalColumnas)
                                        <td class="st-cell_basic">
                                            <input id="{{ $totalColumnas * $nfila + $nColumna }}" class="st-Radio" type="radio"
                                                name="{{ $item }}" value="{{ $nColumna }}"
                                                {{ old(str_replace(' ', '_', $item)) == $nColumna ? 'checked' : '' }}>
                                        </td>
                                        @php($nColumna++)
                                    @endwhile
                                </tr>
                                @php($nfila++)
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row navigation text-center">
                <div class="col">
                    <button type="submit" class="button" style="width: 75%;margin-top: 20px;">Siguiente</button>
                </div>
            </div>
        </form>
    </div>

</x-guest-layout>
