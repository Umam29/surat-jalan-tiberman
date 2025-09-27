@extends('layouts.app')

@section('css')
    <style>
        table tr td {
            padding: 10px;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <h1>Surat Jalan #{{ $deliveryOrder->number }}</h1>
        <table>
            <tr>
                <td><strong>Tujuan</strong></td>
                <td>:</td>
                <td>{{ "$deliveryOrder->receiver - $deliveryOrder->address" }}</td>
            </tr>
            <tr>
                <td><strong>Deskripsi</strong></td>
                <td>:</td>
                <td>{{ $deliveryOrder->descripption ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Status</strong></td>
                <td>:</td>
                <td><span class="badge bg-info">{{ $deliveryOrder->status }}</span></td>
            </tr>
            <tr>
                <td><strong>QR</strong></td>
                <td>:</td>
                <td>{!! $qr !!}</td>
            </tr>
        </table>

        <div class="my-4">
            <h5>Lokasi Terkini</h5>
            <div id="map" style="height: 300px;"></div>
        </div>


        <div class="my-4">
            <h5>Bukti Serah Terima</h5>
            @if ($deliveryOrder->pods->count() > 0)
                <div class="mb-3">
                    <img src="{{ Storage::url($deliveryOrder->pods->foto) }}" alt="Bukti" class="img-thumbnail"
                        style="max-width: 200px;">
                    <p><strong>Penerima:</strong> {{ $deliveryOrder->pods->receiver_name }}</p>
                    <p><strong>Waktu:</strong> {{ $deliveryOrder->pods->received_at }}</p>
                </div>
            @endif

            @can('upload proofs')
                <form action="" method="POST" enctype="multipart/form-data" x-data="{ preview: null }"
                    @submit="if(!confirm('Yakin ingin upload bukti serah terima?')) $event.preventDefault()">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Foto Bukti</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" required
                            @change="preview = URL.createObjectURL($event.target.files[0])">
                        <template x-if="preview">
                            <img :src="preview" alt="Preview" class="img-thumbnail mt-2" style="max-width:200px;">
                        </template>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="nama_penerima" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal & Waktu Terima</label>
                        <input type="datetime-local" name="waktu_terima" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success">Upload Bukti</button>
                </form>
            @endcan
        </div>

        <div class="my-4">
            <h5>Log Aktivitas</h5>
            <ul class="list-group">
                @foreach ($deliveryOrder->logs as $log)
                    <li class="list-group-item">
                        {{ $log->created_at }} - {{ $log->user->name }} - {{ $log->action }}
                    </li>
                @endforeach
            </ul>
        </div>


        <a href="{{ route('delivery-order.index') }}" class="btn btn-secondary">Kembali</a>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var map = L.map('map').setView([{{ $deliveryOrder->current_lat ?? '-6.2' }},
                {{ $deliveryOrder->current_lng ?? '106.8' }}
            ], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
            }).addTo(map);
            L.marker([{{ $deliveryOrder->current_lat ?? '-6.2' }}, {{ $deliveryOrder->current_lng ?? '106.8' }}])
                .addTo(map)
                .bindPopup("Lokasi Terkini")
                .openPopup();
        });
    </script>
@endsection
