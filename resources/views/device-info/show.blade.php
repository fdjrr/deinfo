<x-app-layout>
    <div class="min-h-screen bg-slate-50 text-slate-900 ">
        <main class="mx-auto flex w-full max-w-7xl flex-col gap-6 px-4 py-10 md:px-8 md:py-14">
            <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-3xl border border-slate-200 bg-white p-5">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">IP Address</p>
                    <p class="mt-2 break-all text-lg font-semibold text-slate-900">{{ $deviceInfo->ip_address ?? 'Unavailable' }}</p>
                </article>
                <article class="rounded-3xl border border-slate-200 bg-white p-5">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Visited At</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $deviceInfo->visited_at->format('d M Y H:i:s') ?? 'Unavailable' }}</p>
                </article>
                <article class="rounded-3xl border border-slate-200 bg-white p-5">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Browser</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $deviceInsights['browser'] }}</p>
                </article>
                <article class="rounded-3xl border border-slate-200 bg-white p-5">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Platform / Device</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $deviceInsights['platform'] }} / {{ $deviceInsights['deviceType'] }}</p>
                </article>
            </section>

            <section class="grid gap-6 xl:grid-cols-2">
                <article class="rounded-3xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Browser Information</h2>
                    <div class="mt-4 grid gap-3">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">URL</p>
                            <p class="mt-2 break-all text-sm text-slate-700">{{ $deviceInfo->url }}</p>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">User Agent</p>
                            <p class="mt-2 break-all text-sm text-slate-700">{{ $deviceInfo->user_agent }}</p>
                        </div>
                    </div>
                </article>

                <article class="rounded-3xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-slate-900">IP Information</h2>
                    @if ($ipInfo['status'] === 'ok')
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($ipInfo['data'] as $label => $value)
                                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">{{ str_replace('_', ' ', $label) }}</p>
                                    <p class="mt-2 break-all text-sm text-slate-700">{{ $value }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
            </section>
        </main>
    </div>
</x-app-layout>
