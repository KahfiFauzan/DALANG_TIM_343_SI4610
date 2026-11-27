<x-app-layout>
    <div class="py-4">
        <div class="container">
            <div class="card shadow p-4" style="border: 2px solid #299E63; border-radius: 1rem;">
                <!-- Judul -->
                <h3 class="text-center mb-4" style="color: #299E63; font-weight: bold; font-size: 2rem;">Pengambilan Sampah</h3>

                <!-- Alert sukses -->
                @if (session('success'))
                    <div class="alert text-center" style="background-color: #E6F4EC; color: #299E63; border: 1px solid #299E63;">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Tabel -->
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle" style="border-color: #299E63;">
                        <thead style="background-color: #299E63; color: white;">
                            <tr>
                                <th>No Telepon</th>
                                <th>Berat Sampah</th>
                                <th>Tanggal Pengambilan</th>
                                <th>Jam</th>
                                <th>Kecamatan</th>
                                <th>Kelurahan</th>
                                <th>Jalan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($exchanges as $exchange)
                                <tr>
                                    <td><strong>{{ $exchange->phone }}</strong></td>
                                    <td>
                                        @php
                                            $details = json_decode($exchange->details, true) ?? [];
                                            $total = collect($details)->sum('weight');
                                        @endphp
                                        {{ $total }} kg
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($exchange->date)->format('d/m/Y') }}</td>
                                    <td>{{ $exchange->time }}</td>
                                    <td>{{ $exchange->district }}</td>
                                    <td>{{ $exchange->subdistrict }}</td>
                                    <td>{{ $exchange->address }}</td>
                                    <td>
                                        @php
                                            $status = $exchange->status ?? 'waiting';
                                            $badgeColor = match($status) {
                                                'Done' => '#299E63',
                                                'Pending' => '#FFD93D',
                                            };
                                        @endphp
                                        <span class="badge rounded-pill" style="background-color: {{ $badgeColor }}; color: #333;">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-muted text-center">Belum ada data pengambilan sampah.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Tombol Kembali -->
                <div class="text-center mt-4">
                    <a href="{{ url()->previous() }}">
                        <button class="btn" style="background-color: #299E63; color: white; padding: 0.5rem 2rem; border-radius: 2rem;">
                            Kembali
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background-color: #299E63; color: white; padding: 40px 20px; text-align: center; font-family: 'Arial', sans-serif; margin-top: 60px;">
        <div style="max-width: 1100px; margin: 0 auto;">
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 30px;">
                <div style="flex: 1; min-width: 250px; text-align: left;">
                    <h3 style="font-size: 22px; font-weight: bold; margin-bottom: 10px;">Bank Sampah Induk Kota Bandung</h3>
                    <p style="font-size: 16px;">Menginspirasi masyarakat Bandung untuk hidup lebih hijau melalui daur ulang dan pemanfaatan limbah.</p>
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <h4 style="font-size: 18px; font-weight: bold;">Hubungi Kami</h4>
                    <p style="font-size: 16px; margin-top: 10px;">
                        Jl. Cicukang No.60, Bandung<br>
                        Telp: (022) 1234567<br>
                        Email: info@banksampahbdg.com
                    </p>
                </div>
            </div>
            <hr style="margin: 30px 0; border-color: rgba(255, 255, 255, 0.3);">
            <p style="font-size: 14px;">&copy; {{ date('Y') }} Bank Sampah Induk Kota Bandung. All rights reserved.</p>
        </div>
    </footer>
</x-app-layout>
