<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>CRUD Pelayanan Laundry</title>
  <style>
    body{font-family:Arial;margin:30px}
    table{border-collapse:collapse;width:100%}
    th,td{border:1px solid #ddd;padding:8px}
    th{background:#f5f5f5}
    input,select{padding:8px}
    .row{display:flex;gap:10px;flex-wrap:wrap}
    .row > div{flex:1;min-width:160px}
    .card{padding:14px;border:1px solid #ddd;border-radius:10px;margin-bottom:16px}
  </style>
</head>
<body>
  <div class="row" style="justify-content:space-between;align-items:center">
    <h2>Pelayanan Laundry (Harga 7.000 / Kg)</h2>
    <form method="post" action="/logout">
      @csrf
      <button type="submit">Logout</button>
    </form>
  </div>

  <div class="card">
    <h3>Tambah Order</h3>
    <form method="post" action="/laundry-orders">
      @csrf
      <div class="row">
        <div>
          <label>Nama Pelanggan</label><br>
          <input name="customer_name" required>
        </div>
        <div>
          <label>Telepon</label><br>
          <input name="phone">
        </div>
        <div>
          <label>Berat (Kg)</label><br>
          <input name="weight_kg" type="number" step="0.01" min="0.01" required>
        </div>
        <div>
          <label>Status</label><br>
          <select name="status" required>
            <option value="baru">baru</option>
            <option value="proses">proses</option>
            <option value="selesai">selesai</option>
            <option value="diambil">diambil</option>
          </select>
        </div>
      </div>
      <div style="margin-top:10px">
        <label>Catatan</label><br>
        <input name="notes" style="width:100%">
      </div>
      <button type="submit" style="margin-top:10px">Simpan</button>
    </form>
  </div>

  <div class="card">
    <h3>Daftar Order</h3>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Pelanggan</th>
          <th>Telp</th>
          <th>Kg</th>
          <th>Harga/Kg</th>
          <th>Total</th>
          <th>Status</th>
          <th>Catatan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      @foreach($orders as $o)
        <tr>
          <td>{{ $o['id'] }}</td>
          <td>{{ $o['customer_name'] }}</td>
          <td>{{ $o['phone'] ?? '-' }}</td>
          <td>{{ $o['weight_kg'] }}</td>
          <td>{{ $o['price_per_kg'] }}</td>
          <td>{{ $o['total_price'] }}</td>
          <td>{{ $o['status'] }}</td>
          <td>{{ $o['notes'] ?? '-' }}</td>
          <td>
            <!-- Update (simple: form inline) -->
            <details>
              <summary>Edit</summary>
              <form method="post" action="/laundry-orders/{{ $o['id'] }}/update" style="margin-top:8px">
                @csrf
                <input name="customer_name" value="{{ $o['customer_name'] }}" required>
                <input name="phone" value="{{ $o['phone'] }}" placeholder="phone">
                <input name="weight_kg" type="number" step="0.01" min="0.01" value="{{ $o['weight_kg'] }}" required>
                <select name="status" required>
                  @foreach(['baru','proses','selesai','diambil'] as $st)
                    <option value="{{ $st }}" @if($o['status']===$st) selected @endif>{{ $st }}</option>
                  @endforeach
                </select>
                <input name="notes" value="{{ $o['notes'] }}" placeholder="notes">
                <button type="submit">Update</button>
              </form>
            </details>

            <!-- Delete -->
            <form method="post" action="/laundry-orders/{{ $o['id'] }}/delete" onsubmit="return confirm('Hapus order ini?')" style="margin-top:8px">
              @csrf
              <button type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</body>
</html>