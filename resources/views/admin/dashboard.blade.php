@include('admin.header')
    <style>
       
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #333;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        <!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px auto;
            background: #fff;
        }
        table th, table td {
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: center;
        }
        table th {
            background: #343a40;
            color: white;
        }
        select {
            padding: 5px;
        }
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            margin-left: 5px;
        }
        .btn-accept {
            background: #28a745;
            color: white;
        }
        .btn-reject {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>

    <h2 style="text-align:center; margin:20px;">Data Usulan</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Pemohon</th>
                <th>Kabupaten</th>
                <th>Jenis Usulan</th>
                <th>Penyebab</th>
                <th>Dokumen</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemohon as $index => $p)
            <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $p->kode_pengajuan }}</td>
                <td>{{ $p->user_id }}</td>
                <td>{{ $p->kab }}</td>
                <td>{{ $p->jenis_usulan }}</td>
                <td>{{ $p->penyebab }}</td>
                <td>
                    @if($p->dokumen ?? false)
                        ✅ Ada
                    @else
                        ❌ Belum ada
                    @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.updateStatus', $p->id) }}" style="display:inline;">
                        @csrf
                        @method('PUT')
                        <select name="status">
                            <option value="Permohonan Layanan" {{ $p->status=='Permohonan Layanan'?'selected':'' }}>Permohonan Layanan</option>
                            <option value="Verifikasi" {{ $p->status=='Verifikasi'?'selected':'' }}>Verifikasi</option>
                            <option value="Berkas Lengkap" {{ $p->status=='Berkas Lengkap'?'selected':'' }}>Berkas Lengkap</option>
                            <option value="Pengambilan SK" {{ $p->status=='Pengambilan SK'?'selected':'' }}>Pengambilan SK</option>
                        </select>

                        <button type="submit" class="btn btn-accept">Terima</button>
                    </form>

                    <button class="btn btn-reject" onclick="rejectPengajuan({{ $p->id }})">Tolak</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script>
    function rejectPengajuan(id) {
        Swal.fire({
            title: 'Tolak Pengajuan',
            input: 'textarea',
            inputLabel: 'Alasan Penolakan',
            inputPlaceholder: 'Tuliskan alasan...',
            showCancelButton: true,
            confirmButtonText: 'Kirim',
            cancelButtonText: 'Batal',
            inputValidator: (value) => {
                if (!value) {
                    return 'Alasan wajib diisi!';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ url('admin/reject') }}/" + id; 

                let token = document.createElement('input');
                token.type = 'hidden';
                token.name = '_token';
                token.value = '{{ csrf_token() }}';
                form.appendChild(token);

                let method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'PUT';
                form.appendChild(method);

                let alasan = document.createElement('input');
                alasan.type = 'hidden';
                alasan.name = 'alasan';
                alasan.value = result.value;
                form.appendChild(alasan);

                document.body.appendChild(form);
                form.submit();
            }
        });
    }
    </script>

</body>
</html>
