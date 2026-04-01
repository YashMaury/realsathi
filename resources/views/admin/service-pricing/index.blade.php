<x-app-layout>
    <div class="flex overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">Service Pricing</h1>
                    <p class="text-slate-500 text-sm">Manage service pricing and rates</p>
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

                    <!-- CARD HEADER -->
                    <div class="p-4 border-b flex items-center justify-between font-bold text-slate-800">
                        <div><i class="fas fa-dollar-sign mr-2"></i>Service Pricing List</div>

                        <!-- ADD BUTTON -->
                        {{-- <a href="{{ route('service-pricing.create') }}"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                            + Add Pricing
                        </a> --}}
                        <div></div>
                    </div>

                    <!-- TABLE -->
                    <div class="p-4">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold">#</th>
                                    <th class="px-4 py-2 text-left font-semibold">Service</th>
                                    <th class="px-4 py-2 text-left font-semibold">Price</th>
                                    <th class="px-4 py-2 text-left font-semibold">Commission</th>
                                    <th class="px-4 py-2 text-left font-semibold">Final Price</th>
                                    <th class="px-4 py-2 text-left font-semibold">Status</th>
                                    <th class="px-4 py-2 text-right font-semibold">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach ($pricings as $pricing)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-2">{{ $loop->iteration }}</td>

                                        <td class="px-4 py-2">
                                            {{ $pricing->service ?? '-' }}
                                        </td>

                                        <td class="px-4 py-2 font-medium text-slate-700">
                                            ₹{{ $pricing->pricing }}
                                        </td>

                                        <td class="px-4 py-2 text-orange-600">
                                            @foreach ($pricing->commission as $role => $value)
                                                <div>{{ $role }}: ₹{{ $value }}</div>
                                            @endforeach
                                        </td>

                                        <td class="px-4 py-2 font-semibold text-green-600">
                                            @foreach ($pricing->commission as $role => $value)
                                                <div>
                                                    {{ $role }}: ₹{{ $pricing->pricing - $value }}
                                                </div>
                                            @endforeach
                                        </td>

                                        <td class="px-4 py-2">
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-semibold
                                                {{ $pricing->status === 'active' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                                {{ ucfirst($pricing->status) }}
                                            </span>
                                        </td>

                                        <!-- ACTIONS -->
                                        <td class="px-4 py-2 text-right space-x-2">
                                            <a href="{{ route('service-pricing.edit', $pricing->id) }}"
                                                class="text-blue-600 hover:underline text-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('service-pricing.destroy', $pricing->id) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="text-red-600 hover:underline text-sm">
                                                    Delete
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
