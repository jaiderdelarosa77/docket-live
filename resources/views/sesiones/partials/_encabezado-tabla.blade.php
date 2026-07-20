<thead class="bg-stone-50 border-b border-stone-200">
    <tr>
        @if ($mostrarDespachoEnFila ?? false)
            <th class="th-cell">Despacho</th>
        @endif
        @foreach ($config['columnas'] as $columna)
            <th class="th-cell">{{ $columna['etiqueta'] }}</th>
        @endforeach
        @if (isset($config['campo_decision']))
            <th class="th-cell">{{ $config['campo_decision']['etiqueta'] }}</th>
        @endif
        <th class="th-cell"></th>
    </tr>
</thead>
