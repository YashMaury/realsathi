<x-app-layout>
    <div class="flex h-screen overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-extrabold text-slate-900">Announcements</h1>
                        <p class="text-slate-500 text-sm">View, manage, and delete announcements</p>
                    </div>
                    <a href="{{ route('announcements.create') }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 flex items-center space-x-2">
                        <i class="fas fa-plus"></i>
                        <span>Add Announcement</span>
                    </a>
                </div>

                <!-- ANNOUNCEMENTS TABLE -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-auto">

                    <div class="p-4">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold">#</th>
                                    <th class="px-4 py-2 text-left font-semibold">Type</th>
                                    <th class="px-4 py-2 text-left font-semibold">Description</th>
                                    <th class="px-4 py-2 text-left font-semibold">Status</th>
                                    <th class="px-4 py-2 text-left font-semibold">Created At</th>
                                    <th class="px-4 py-2 text-left font-semibold">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($announcements as $item)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-2 font-semibold">{{ ucfirst($item->type) }}</td>
                                        <td class="px-4 py-2">{{ $item->description }}</td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 text-xs rounded-full 
                                                {{ $item->status === 'active' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2">{{ $item->created_at }}</td>
                                        <td class="px-4 py-2 flex space-x-2">
                                            <form action="{{ route('announcements.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1 text-sm bg-red-500 text-white rounded-xl hover:bg-red-600">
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