<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-800 leading-tight">Keluhan Penghuni</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div id="ajax-notice" class="hidden mb-4 p-3 rounded"></div>

            <form method="GET" class="mb-4 flex flex-wrap gap-2">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama penghuni"
                       class="border-stone-300 rounded-lg text-sm w-full sm:w-64">
                <select name="status" class="border-stone-300 rounded-lg text-sm">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Keluhan::STATUS as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="px-3 py-2 bg-white border border-stone-300 hover:bg-stone-50 font-medium rounded-lg text-sm shadow-sm">Cari</button>
                @if (request()->hasAny(['q', 'status']))
                    <a href="{{ url()->current() }}" class="px-3 py-2 text-sm text-stone-500 underline">Reset</a>
                @endif
            </form>

            <div class="bg-white border border-stone-200 shadow-sm rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-stone-50 text-left text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Penghuni</th>
                            <th class="p-3">Kamar</th>
                            <th class="p-3">Judul</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($keluhans as $keluhan)
                            <tr class="border-t">
                                <td class="p-3">{{ $keluhan->created_at->format('d M Y') }}</td>
                                <td class="p-3 font-medium">{{ $keluhan->user->name }}</td>
                                <td class="p-3">{{ $keluhan->kamar->nomor }}</td>
                                <td class="p-3">{{ $keluhan->judul }}</td>
                                <td class="p-3">
                                    <select class="status-select border-stone-300 rounded-lg text-sm py-1"
                                            data-url="{{ route('admin.keluhan.status', $keluhan) }}"
                                            data-current="{{ $keluhan->status }}">
                                        @foreach (\App\Models\Keluhan::STATUS as $s)
                                            <option value="{{ $s }}" @selected($keluhan->status === $s)>
                                                {{ ucfirst($s) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-3">
                                    <a href="{{ route('admin.keluhan.show', $keluhan) }}" class="text-brand-600">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6 text-center text-stone-500">{{ request()->hasAny(['q', 'status']) ? 'Tidak ada keluhan yang cocok.' : 'Belum ada keluhan.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $keluhans->links() }}</div>
        </div>
    </div>

    <script>
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const notice = document.getElementById('ajax-notice');

        function showNotice(message, ok) {
            notice.textContent = message;
            notice.className = 'mb-4 p-3 rounded ' + (ok ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
            setTimeout(() => notice.classList.add('hidden'), 3000);
        }

        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', async () => {
                const previous = select.dataset.current;
                select.disabled = true;

                try {
                    const res = await fetch(select.dataset.url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({ status: select.value }),
                    });

                    if (!res.ok) throw new Error('Request gagal');

                    const data = await res.json();
                    select.dataset.current = data.status;
                    showNotice(data.message, true);
                } catch (err) {
                    select.value = previous;   // kembalikan pilihan kalau gagal
                    showNotice('Gagal mengubah status. Coba lagi.', false);
                } finally {
                    select.disabled = false;
                }
            });
        });
    </script>
</x-app-layout>