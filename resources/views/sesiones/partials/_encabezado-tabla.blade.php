<thead class="bg-gray-50 text-xs uppercase text-gray-500">
    <tr>
        @if ($mostrarDespachoEnFila ?? false)
            <th class="px-2 py-2">Despacho</th>
        @endif
        @foreach ($config['columnas'] as $columna)
            <th class="px-2 py-2">{{ $columna['etiqueta'] }}</th>
        @endforeach
        @if (isset($config['campo_decision']))
            <th class="px-2 py-2">{{ $config['campo_decision']['etiqueta'] }}</th>
        @endif
        <th class="px-2 py-2"></th>
    </tr>
</thead>
