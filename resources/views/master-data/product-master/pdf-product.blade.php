<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; font-size: 12px; }
        h2, h3 { text-align: center; margin: 0; }
    </style>
</head>
<body>

<h2>PT SUSU ALAM JAYA</h2>
<h3>Rekap Stock Produk Gudang</h3>
<br>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Unit</th>
            <th>Category</th>
            <th>Description</th>
            <th>Stock</th>
            <th>Supplier</th>
            <th>Created</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->product_name }}</td>
            <td>{{ $item->unit }}</td>
            <td>{{ $item->type }}</td>
            <td>{{ $item->information }}</td>
            <td>{{ $item->qty }}</td>
            <td>{{ $item->producer }}</td>
            <td>{{ $item->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
