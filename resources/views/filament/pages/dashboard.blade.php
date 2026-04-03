<x-filament::page>
    {{-- Statistik Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Pemesanan -->
        <div class="p-6 bg-white rounded-xl shadow-lg border flex items-center space-x-4">
            <div class="p-3 bg-blue-100 rounded-full">
                <x-heroicon-o-shopping-cart class="h-8 w-8 text-blue-600"/>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Pemesanan</p>
                <p class="text-3xl font-bold text-gray-800">{{ $this->getStats()['total'] }}</p>
            </div>
        </div>

        <!-- Request -->
        <div class="p-6 bg-white rounded-xl shadow-lg border flex items-center space-x-4">
            <div class="p-3 bg-yellow-100 rounded-full">
                <x-heroicon-o-clock class="h-8 w-8 text-yellow-600"/>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Request</p>
                <p class="text-3xl font-bold text-gray-800">{{ $this->getStats()['request'] }}</p>
            </div>
        </div>

        <!-- Approved -->
        <div class="p-6 bg-white rounded-xl shadow-lg border flex items-center space-x-4">
            <div class="p-3 bg-green-100 rounded-full">
                <x-heroicon-o-check class="h-8 w-8 text-green-600"/>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Approved</p>
                <p class="text-3xl font-bold text-gray-800">{{ $this->getStats()['approved'] }}</p>
            </div>
        </div>
    </div>

    {{-- Tabel Pemesanan Terbaru --}}
    <div class="bg-white shadow-md rounded-lg p-4">
        <h2 class="text-lg font-semibold mb-4">Pemesanan Terbaru</h2>
        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Nama Pemesan</th>
                    <th class="p-2 border">Email</th>
                    <th class="p-2 border">No. Telp</th>
                    <th class="p-2 border">Tanggal Acara</th>
                    <th class="p-2 border">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($this->getRecentOrders() as $order)
                <tr>
                    <td class="p-2 border">{{ $order->nama_pemesan }}</td>
                    <td class="p-2 border">{{ $order->email_pemesan }}</td>
                    <td class="p-2 border">{{ $order->no_telp }}</td>
                    <td class="p-2 border">{{ $order->tanggal_acara->format('d-m-Y') }}</td>
                    <td class="p-2 border">{{ $order->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>


    {{-- Chart Pemesanan (Line) --}}
    <div class="bg-white shadow-md rounded-lg p-4 mt-8">
        <h2 class="text-lg font-semibold mb-4">Tren Pemesanan (Line Chart)</h2>
        @livewire(\App\Filament\Widgets\PesananLineChart::class)
    </div>
</x-filament::page>
