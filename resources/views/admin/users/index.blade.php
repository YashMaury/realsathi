<x-app-layout>
    <div class="p-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">All Users</h1>
                <p class="text-sm text-slate-500 mt-1">Manage platform users and their details</p>
            </div>

            <a href="{{ route('users.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow flex items-center gap-2">
                <i class="fas fa-plus"></i> Add User
            </a>
        </div>

        <!-- Alerts -->
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl">
                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('message'))
            <div class="mb-4 bg-blue-50 border border-blue-200 text-blue-700 p-4 rounded-xl text-sm">
                {{ session('message') }}
            </div>
        @endif

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow p-6">

            <!-- Card Header -->
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-table"></i> Users List
                </h3>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="datatablesSimple">

                    <!-- Header -->
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">

                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Sr No.</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Member Info
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Role &
                                Balance
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Contact
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Date</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">
                                Actions</th>
                        </tr>
                    </thead>

                    <!-- Body -->
                    <tbody class="text-sm divide-y divide-slate-100">

                        @foreach ($users as $user)
                            <tr class="hover:bg-slate-50/80 transition-colors group">

                                <td class="px-6 py-4">
                                    <div class="w-10 h-10 flex items-center justify-center font-bold text-sm">
                                        {{ $loop->iteration }}
                                    </div>
                                </td>
                                <!-- Member Info -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-sm">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-extrabold text-slate-800 text-base">
                                                {{ $user->name }}
                                            </p>
                                            <p class="text-xs font-semibold text-slate-500">
                                                {{ $user->username }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Role & ID -->
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-block bg-blue-50 border border-blue-100 text-blue-700 px-2 py-0.5 rounded text-xs font-bold mb-1">
                                        {{ $user->roles->pluck('name')->join(', ') }}
                                    </span>
                                    <p class="text-xs font-bold text-slate-800">
                                        Balance: ₹{{ $user->wallet->balance }}
                                    </p>
                                </td>

                                <!-- Contact -->
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-700 text-sm">
                                        <i class="fas fa-phone text-slate-400 w-4 text-xs"></i>
                                        {{ $user->phone }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        <i class="fas fa-envelope text-slate-400 w-4 text-xs"></i>
                                        {{ $user->email }}
                                    </p>
                                </td>

                                <!-- Wallet -->
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-xs text-slate-500">
                                        Joined: {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y h:i:a') }}
                                    </p>
                                    <p class="font-semibold text-xs text-slate-500">
                                        Last Active:
                                        {{ !empty($user->metadata['last_active']) ? \Carbon\Carbon::parse($user->metadata['last_active'])->format('d M Y h:i:a') : 'Never' }}
                                    </p>
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">
                                    @if ($user->status == 1)
                                        <span
                                            class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-md text-xs font-bold flex items-center gap-1.5 w-fit">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Active
                                        </span>
                                    @elseif ($user->status == 0)
                                        <span
                                            class="bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-md text-xs font-bold flex items-center gap-1.5 w-fit">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                            Unpaid
                                        </span>
                                    @elseif ($user->status == 2)
                                        <span
                                            class="bg-red-100 text-red-700 px-2.5 py-1 rounded-md text-xs font-bold flex items-center gap-1.5 w-fit">
                                            <i class="fas fa-lock text-[10px]"></i>
                                            Blocked
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 text-right">
                                    <div
                                        class="flex justify-end gap-2 group-hover:opacity-100 transition-opacity">

                                        <!-- View -->
                                        {{-- <a href="#"
                                            class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-blue-600 hover:bg-blue-50 flex items-center justify-center shadow-sm">
                                            <i class="fas fa-eye text-sm"></i>
                                        </a> --}}

                                        <!-- Edit -->
                                        <a href="{{ route('users.edit', $user->id) }}"
                                            class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 flex items-center justify-center shadow-sm">
                                            <i class="fas fa-pen text-sm"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-red-500 hover:bg-red-50 flex items-center justify-center shadow-sm">
                                                <i class="fas fa-trash text-sm"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        </div>

    </div>
</x-app-layout>
