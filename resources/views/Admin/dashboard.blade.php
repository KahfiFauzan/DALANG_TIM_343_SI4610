<x-app-layout>
    <!-- Header Sambutan -->
    <div class="bg-success text-white rounded-xl d-flex align-items-center p-4 shadow-sm mb-4">
        <div class="fs-1 me-3">
            ♻️
        </div>
        <div>
            <h1 class="h4 fw-bold mb-1">Selamat Datang di Dashboard Admin</h1>
            <p class="small text-light">Barang terbuat dari sampah yang bisa didaur ulang</p>
        </div>
    </div>

    <div class="py-4 bg-white min-vh-100">
        <div class="container">
            <!-- Statistics Cards -->
            <div class="row mb-4 justify-content-center">
                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="text-success fs-2 mb-2"> 👤 </div>
                            <div class="h3">{{ $totalUsers }}</div>
                            <div class="text-muted small">Total Pengguna</div>
                            <div class="text-success small mt-2">⬆️ 10% Increase</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="text-success fs-2 mb-2"> 🕒 </div>
                            <div class="h3">{{ $totalPending }}</div>
                            <div class="text-muted small">Total Pending Pengambilan</div>
                            <div class="text-success small mt-2">⬆️ 2% Increase</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="text-success fs-2 mb-2"> 💰 </div>
                            <div class="h3">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                            <div class="text-muted small">Total Revenue</div>
                            <div class="text-success small mt-2">⬆️ 1% Increase</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Penukaran Sampah -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="text-center mb-4">Data Penukaran Sampah</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered text-center table-sm">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>Nama User</th>
                                    <th>No Telepon</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Kecamatan</th>
                                    <th>Kelurahan</th>
                                    <th>Alamat</th>
                                    <th>Foto</th>
                                    <th>Catatan</th>
                                    <th>Jenis Barang</th>
                                    <th>Berat Barang</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($exchanges as $exchange)
                                    <tr>
                                        <td>{{ $exchange->user->name ?? '-' }}</td>
                                        <td>{{ $exchange->phone ?? '-' }}</td>
                                        <td>{{ $exchange->date ? \Carbon\Carbon::parse($exchange->date)->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $exchange->time ?? '-' }}</td>
                                        <td>{{ $exchange->district ?? '-' }}</td>
                                        <td>{{ $exchange->subdistrict ?? '-' }}</td>
                                        <td>{{ $exchange->address ?? '-' }}</td>
                                        <td>
                                            @if($exchange->photo)
                                                <img src="{{ asset('storage/'.$exchange->photo) }}" alt="Foto" class="img-thumbnail" width="60">
                                            @else - @endif
                                        </td>
                                        <td>{{ $exchange->additional_notes ?? '-' }}</td>
                                        <td>
                                            @php
                                                $details = is_string($exchange->details) ? json_decode($exchange->details, true) : $exchange->details;
                                            @endphp
                                            @if(is_array($details))
                                                @foreach($details as $detail)
                                                    {{ $detail['type'] ?? '-' }}<br>
                                                @endforeach
                                            @else - @endif
                                        </td>
                                        <td>
                                            @if(is_array($details))
                                                @foreach($details as $detail)
                                                    {{ $detail['weight'] ?? '-' }} kg<br>
                                                @endforeach
                                            @else - @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('exchanges.updateStatus', $exchange->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="Pending" {{ $exchange->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="Done" {{ $exchange->status == 'Done' ? 'selected' : '' }}>Done</option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center text-muted">Belum ada data exchange.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Daftar Pesan -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="mb-4">Daftar Pesan</h4>
                    @isset($contacts)
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="bg-success text-white">
                                    <tr>
                                        <th>No</th>
                                        <th>Gmail</th>
                                        <th>Nama</th>
                                        <th>Pesan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($contacts as $contact)
                                        <tr>
                                            <td>{{ $contact->no }}</td>
                                            <td>{{ $contact->email }}</td>
                                            <td>{{ $contact->nama }}</td>
                                            <td>{{ $contact->pesan }}</td>
                                            <td>
                                                <a href="https://mail.google.com/mail/u/0/?view=cm&fs=1&to={{ $contact->email }}&su=Balasan untuk pesan Anda" target="_blank" class="btn btn-success btn-sm">Balas</a>
                                                <form action="{{ route('contact.destroy', $contact->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Belum ada pesan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted">Data tidak tersedia</div>
                    @endisset
                </div>
            </div>

            <!-- Daftar Rating dan Review -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="mb-4">Rating dan Review Pelanggan</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>No</th>
                                    <th>Invoice</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Produk</th>
                                    <th>Rating</th>
                                    <th>Review</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $index => $order)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $order->invoice_number }}</td>
                                        <td>{{ $order->user->name }}</td>
                                        <td>{{ $order->catalog->nama }}</td>
                                        <td>
                                            @for($i = 1; $i <= $order->rating; $i++)
                                                <span class="text-warning">⭐</span>
                                            @endfor
                                        </td>
                                        <td>{{ $order->review }}</td>
                                        <td>{{ $order->updated_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada rating dan review</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
