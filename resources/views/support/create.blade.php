<x-app-layout>
    <div class="flex overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">Create Support Ticket</h1>
                    <p class="text-slate-500 text-sm">Open a new ticket to request support</p>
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

                    <form action="{{ route('support.store') }}" method="POST" enctype="multipart/form-data"
                        class="p-8 space-y-6">
                        @csrf

                        <!-- TITLE -->
                        <div>
                            <label class="block text-sm font-bold mb-2">
                                Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" required
                                class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600"
                                placeholder="Enter ticket title">
                        </div>

                        <!-- MESSAGE -->
                        <div>
                            <label class="block text-sm font-bold mb-2">
                                Message <span class="text-red-500">*</span>
                            </label>
                            <textarea name="message" rows="4" required
                                class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600"
                                placeholder="Enter your message"></textarea>
                        </div>

                        <!-- TYPE -->
                        <div>
                            <label class="block text-sm font-bold mb-2">Type</label>
                            <select name="type"
                                class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                                <option value="GENERAL">General</option>
                                <option value="TECHNICAL">Technical</option>
                                <option value="BILLING">Billing</option>
                                <option value="OTHER">Other</option>
                            </select>
                        </div>

                        <!-- PRIORITY -->
                        <div>
                            <label class="block text-sm font-bold mb-2">Priority</label>
                            <select name="priority"
                                class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                                <option value="LOW">Low</option>
                                <option value="MEDIUM" selected>Medium</option>
                                <option value="HIGH">High</option>
                            </select>
                        </div>

                        <!-- FILE ATTACHMENT -->
                        <div>
                            <label class="block text-sm font-bold mb-2">Attachment (optional)</label>

                            <div class="flex items-center gap-3">
                                <input type="file" name="attachment" id="fileInput"
                                    class="block w-full text-sm text-slate-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-lg file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100">
                            </div>

                            <p id="fileName" class="text-xs text-slate-500 mt-1"></p>
                        </div>

                        <!-- SUBMIT -->
                        <div>
                            <button type="submit"
                                class="w-full px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700">
                                Submit Ticket
                            </button>
                        </div>

                    </form>
                </div>

            </main>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        // File preview name
        document.getElementById('fileInput').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                document.getElementById('fileName').innerText = "Selected: " + file.name;
            }
        });
    </script>
</x-app-layout>
