<x-app-layout>
    <div class="flex h-screen overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">User Status Management</h1>
                    <p class="text-slate-500 text-sm">Update user account status (Paid, Unpaid, Blocked)</p>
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

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

                    <!-- LEFT SIDE: FORM -->
                    <div class="xl:col-span-2">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">

                            <form action="{{ route('user-status.store') }}" method="POST">
                                @csrf

                                <div class="p-8 space-y-8">

                                    <!-- USER SEARCH -->
                                    <div>
                                        <label class="block text-sm font-bold mb-2">
                                            1. Select User <span class="text-red-500">*</span>
                                        </label>

                                        <div class="relative">
                                            <input type="text" id="userSearch" autocomplete="off"
                                                placeholder="Search user..."
                                                class="w-full px-4 py-3 border border-slate-200 rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">

                                            <input type="hidden" name="username" id="selectedUser" required>

                                            <div id="userDropdown"
                                                class="absolute z-20 w-full bg-white border rounded-xl mt-2 max-h-60 overflow-y-auto hidden">

                                                @foreach ($users as $user)
                                                    <div onclick="selectUser('{{ $user->id }}','{{ $user->username }} - {{ $user->name }} - {{ $user->status }}')"
                                                        class="px-4 py-2 hover:bg-blue-50 cursor-pointer text-sm">
                                                        {{ $user->username }} - {{ $user->name }}
                                                        <span class="text-xs text-slate-500">{{ $user->status }}</span>
                                                    </div>
                                                @endforeach

                                            </div>
                                        </div>
                                    </div>

                                    <!-- NEW STATUS -->
                                    <div>
                                        <label class="block text-sm font-bold mb-2">
                                            2. Select New Status <span class="text-red-500">*</span>
                                        </label>

                                        <select name="user_status" required
                                            class="w-full px-4 py-3 border border-slate-200 rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                                            <option value="">Select New Status</option>
                                            <option value="paid">Paid</option>
                                            <option value="unpaid">Unpaid</option>
                                            <option value="blocked">Blocked</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="p-6 bg-slate-50 flex justify-end">
                                    <button class="px-8 py-3 bg-blue-600 text-white rounded-xl font-bold">
                                        Update Status
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                    
                </div>

            </main>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        const search = document.getElementById('userSearch');
        const dropdown = document.getElementById('userDropdown');

        search.addEventListener('focus', () => dropdown.classList.remove('hidden'));

        search.addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let items = dropdown.children;

            for (let i = 0; i < items.length; i++) {
                let txt = items[i].innerText.toLowerCase();
                items[i].style.display = txt.includes(filter) ? '' : 'none';
            }
        });

        function selectUser(id, name) {
            document.getElementById('selectedUser').value = id;
            search.value = name;
            dropdown.classList.add('hidden');
        }

        document.addEventListener('click', function(e) {
            if (!search.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

</x-app-layout>
