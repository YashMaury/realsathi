<x-app-layout>
    <div class="flex overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">Services List</h1>
                    <p class="text-slate-500 text-sm">Manage service availability and status</p>
                </div>

                <!-- ALERTS -->
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl">
                        <ul class="text-sm">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('message'))
                    <div class="mb-4 bg-blue-100 border border-blue-300 text-blue-700 px-4 py-3 rounded-xl">
                        {{ session('message') }}
                    </div>
                @endif
                <!-- CARD -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-auto">

                    <div class="p-4 border-b flex items-center justify-between font-bold text-slate-800">
                        <div><i class="fas fa-table mr-2"></i>All Services List</div>
                    </div>

                    <div class="p-4">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold">#</th>
                                    <th class="px-4 py-2 text-left font-semibold">Icon</th>
                                    <th class="px-4 py-2 text-left font-semibold">Service Name</th>
                                    <th class="px-4 py-2 text-left font-semibold">Service Link</th>
                                    <th class="px-4 py-2 text-left font-semibold">Description</th>
                                    <th class="px-4 py-2 text-left font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($services as $service)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-2 text-center">
                                            <i class="fas fa-{{ $service['extras']['icon'] }} text-lg"></i>
                                        </td>
                                        <td class="px-4 py-2">{{ $service['service'] }}</td>
                                        <td class="px-4 py-2">
                                            <a href="{{ $service->link }}" class="text-blue-600 hover:underline">Go to
                                                service</a>
                                        </td>
                                        <td class="px-4 py-2">{{ $service['extras']['description'] }}</td>
                                        <td class="px-4 py-2">
                                            <form action="{{ route('services-list.destroy', $service->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1 rounded-full text-xs font-semibold 
                                                    {{ $service->status === 'active' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                                    {{ ucfirst($service->status) }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

            </main>
        </div>

    </div>
</x-app-layout>
