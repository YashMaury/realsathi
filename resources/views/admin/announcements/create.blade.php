<x-app-layout>
    <div class="flex h-screen overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">Add Announcement</h1>
                    <p class="text-slate-500 text-sm">Create a new announcement to notify users</p>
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

                <!-- FORM CARD -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm max-w-2xl mx-auto">
                    <form action="{{ route('announcements.store') }}" method="POST" class="p-8 space-y-6">
                        @csrf

                        <!-- TYPE -->
                        <div>
                            <label for="type" class="block text-sm font-bold mb-2">Type <span class="text-red-500">*</span></label>
                            <select name="type" id="type" required
                                class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                                <option value="NOTICE">NOTICE</option>
                                <option value="ALERT">ALERT</option>
                                <option value="WARNING">WARNING</option>
                                <option value="UPDATE">UPDATE</option>
                            </select>
                        </div>

                        <!-- DESCRIPTION -->
                        <div>
                            <label for="description" class="block text-sm font-bold mb-2">Description <span class="text-red-500">*</span></label>
                            <input type="text" name="description" id="description" maxlength="500" required
                                class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600"
                                placeholder="Enter announcement description">
                        </div>

                        <!-- SUBMIT BUTTON -->
                        <div>
                            <button type="submit"
                                class="w-full px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700">
                                Submit
                            </button>
                        </div>

                    </form>
                </div>

            </main>
        </div>

    </div>
</x-app-layout>