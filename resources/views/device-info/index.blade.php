<x-app-layout>
    <div class="min-h-screen bg-slate-50 text-slate-900">
        <main class="mx-auto flex w-full max-w-7xl flex-col gap-6 px-4 py-10 md:px-8 md:py-14">
            <section class="grid gap-4 md:grid-cols-3">
                <article class="rounded-3xl border border-slate-200 bg-white p-5">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Total Device Info Tercatat</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($totalDeviceInfoCount) }}</p>
                </article>
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-semibold text-slate-900">Pencarian Rentang Tanggal</h2>
                <form method="GET" action="{{ route('device-info.index') }}" class="mt-4 grid gap-4 md:grid-cols-3">
                    <div class="space-y-2">
                        <label for="start_date" class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Tanggal Mulai</label>
                        <input
                            id="start_date"
                            name="start_date"
                            type="date"
                            value="{{ $filters['start_date'] }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-cyan-500"
                        />
                    </div>
                    <div class="space-y-2">
                        <label for="end_date" class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Tanggal Akhir</label>
                        <input
                            id="end_date"
                            name="end_date"
                            type="date"
                            value="{{ $filters['end_date'] }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-cyan-500"
                        />
                    </div>
                    <div class="flex items-end gap-2">
                        <button
                            type="submit"
                            class="inline-flex items-center rounded-xl bg-cyan-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-600"
                        >
                            Cari
                        </button>
                        <a
                            href="{{ route('device-info.index') }}"
                            class="inline-flex items-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-100"
                        >
                            Reset
                        </a>
                    </div>
                </form>
                @if ($errors->any())
                    <div class="mt-4 rounded-2xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white p-6">
                <div class="mb-4">
                    <h2 class="text-lg font-semibold text-slate-900">Tabel Device Info</h2>
                </div>
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="min-w-full divide-y divide-slate-200 text-left">
                        <thead class="bg-slate-100">
                            <tr class="text-xs font-semibold tracking-wide text-slate-500 uppercase">
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">URL</th>
                                <th class="px-4 py-3">IP Address</th>
                                <th class="px-4 py-3">User Agent</th>
                                <th class="px-4 py-3">Visited At</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white text-sm">
                            @forelse ($deviceInfos as $deviceInfo)
                                <tr class="odd:bg-slate-50">
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ ($deviceInfos->firstItem() ?? 1) + $loop->index }}</td>
                                    <td class="px-4 py-3 text-slate-600">
                                        {{ $deviceInfo->url }}
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">{{ $deviceInfo->ip_address ?? 'Unavailable' }}</td>
                                    <td class="max-w-[28rem] px-4 py-3 text-slate-600">
                                        <span class="line-clamp-2">{{ $deviceInfo->user_agent ? Str::limit($deviceInfo->user_agent) : 'Unavailable' }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">
                                        {{ $deviceInfo->visited_at->format('d M Y H:i:s') }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <a
                                            href="{{ route('device-info.show', $deviceInfo) }}"
                                            class="inline-flex items-center rounded-xl bg-orange-300 px-3 py-1.5 text-xs font-semibold text-slate-900 transition hover:bg-orange-200"
                                        >
                                            Lihat
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">
                                        Belum ada data device info untuk ditampilkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $deviceInfos->links() }}
                </div>
            </section>
        </main>
    </div>
</x-app-layout>
