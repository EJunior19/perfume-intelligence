<h2>Orden de Compra</h2>

<table border="1" width="100%" cellpadding="5">
    <tr>
        <th>Código</th>
        <th>Producto</th>
        <th>ML</th>
        <th>Vendidos</th>
    </tr>

    @foreach($productos as $p)
    <tr>
        <td>{{ $p['codigo'] }}</td>
        <td>{{ $p['nombre'] }}</td>
        <td>{{ $p['size_ml'] }}</td>
        <td>{{ $p['vendido'] }}</td>
    </tr>
    @endforeach
</table>
