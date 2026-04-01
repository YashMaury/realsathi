<x-app-layout>
    <div class="flex overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">Services Usage Analytics</h1>
                    <p class="text-slate-500 text-sm">Browse all services usage data</p>
                </div>

                <!-- SERVICES GRID -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                    @foreach ($services as $service)
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                            <div class="p-4 text-center border-b border-slate-200">
                                <h3 class="font-bold text-lg text-blue-600">{{ $service['service'] }}</h3>
                            </div>
                            <div class="p-6 flex flex-col items-center justify-center">
                                <a href="{{ str_replace('services', 'reports', $service['link']) }}"
                                    class="flex flex-col items-center">
                                    <i class="fas fa-{{ $service['extras']['icon'] }} text-6xl text-slate-600 mb-4"></i>
                                    <span
                                        class="text-slate-500 text-sm">{{ $service['extras']['description'] ?? '' }}</span>
                                </a>
                            </div>
                        </div>
                    @endforeach

                </div>

            </main>
        </div>

    </div>
</x-app-layout>
