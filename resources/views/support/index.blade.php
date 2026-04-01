<x-app-layout>
    <div class="flex overflow-hidden text-slate-800">
        <div class="flex-1 flex flex-col overflow-hidden">

            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-extrabold text-slate-900">Support Tickets</h1>
                        <p class="text-slate-500 text-sm">Manage and respond to support tickets</p>
                    </div>

                    <!-- 🔔 NOTIFICATION BELL -->
                    <div class="relative flex">
                        <a href="{{ route('support.create') }}"
                            class=" mx-3 px-4 py-2 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 flex items-center space-x-2">
                            <i class="fas fa-plus"></i>
                            <span>Add New Ticket</span>
                        </a>
                        <button id="notifBtn" class="text-xl">🔔</button>
                        <span id="notifCount"
                            class="absolute -top-1 -right-2 bg-red-500 text-white text-xs px-2 rounded-full hidden">0</span>
                    </div>
                </div>

                <!-- CARD -->
                <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">

                    <!-- FILTER -->
                    <div class="p-4 border-b flex gap-3">
                        <select id="statusFilter" class="px-3 py-2 border rounded-lg text-sm">
                            <option value="">All Status</option>
                            <option value="OPEN">Open</option>
                            <option value="CLOSED">Closed</option>
                        </select>

                        <select id="priorityFilter" class="px-3 py-2 border rounded-lg text-sm">
                            <option value="">All Priority</option>
                            <option value="HIGH">High</option>
                            <option value="MEDIUM">Medium</option>
                            <option value="LOW">Low</option>
                        </select>
                    </div>

                    <!-- TABLE -->
                    <div class="overflow-auto">
                        <table class="min-w-full text-sm" id="">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-2">#</th>
                                    <th class="px-4 py-2">Ticket</th>
                                    <th class="px-4 py-2">User</th>
                                    <th class="px-4 py-2">Title / Message</th>
                                    <th class="px-4 py-2">Priority</th>
                                    <th class="px-4 py-2">Status</th>
                                    <th class="px-4 py-2 text-right">Action</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach ($tickets as $item)
                                    <tr class="ticket-row" data-status="{{ $item->status }}"
                                        data-priority="{{ $item->priority }}"
                                        data-ticket='@json($item->load('messages', 'attachments', 'user'))'>

                                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-2">{{ $item->uuid }}</td>
                                        <td class="px-4 py-2">{{ $item->user->name ?? 'N/A' }}</td>

                                        <td class="px-4 py-2">
                                            <div class="font-semibold">{{ $item->title }}</div>
                                            <div class="text-xs text-slate-500 truncate max-w-xs">
                                                {{ Str::limit($item->messages->first()->message ?? '', 50) }}
                                            </div>
                                        </td>

                                        <td class="px-4 py-2">{{ ucfirst(strtolower($item->priority)) }}</td>
                                        <td class="px-4 py-2">{{ ucfirst(strtolower($item->status)) }}</td>

                                        <td class="px-4 py-2 text-right">
                                            <button class="viewBtn text-blue-600 text-sm">View</button>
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

    <!-- MODAL -->
    <div id="modal" class="fixed inset-0 bg-black/40 hidden z-50 flex items-center justify-center">
        <div class="bg-white w-full max-w-5xl rounded-2xl shadow-xl flex flex-col h-[85vh]">

            <!-- HEADER -->
            <div class="p-4 border-b flex justify-between items-center">
                <h2 id="modalTitle" class="font-bold"></h2>
                <button onclick="closeModal()" class="text-xl">✕</button>
            </div>

            <div class="flex flex-1 overflow-hidden">

                <!-- CHAT -->
                <div class="flex-1 flex flex-col">
                    <div id="chatBox" class="flex-1 p-4 overflow-y-auto bg-slate-50"></div>

                    <!-- TYPING -->
                    <div id="typingIndicator" class="px-4 text-xs text-slate-400 hidden">
                        Typing...
                    </div>

                    <!-- INPUT -->
                    <div class="p-3 border-t flex gap-2 items-center">
                        <input id="replyInput" type="text" class="flex-1 border rounded px-3 py-2"
                            placeholder="Type message...">

                        <!-- FILE -->
                        <input type="file" id="fileInput" class="hidden">
                        <button onclick="document.getElementById('fileInput').click()">📎</button>

                        <button onclick="sendMessage()" class="bg-blue-600 text-white px-4 rounded">
                            Send
                        </button>
                    </div>
                </div>

                {{-- <!-- ADMIN ACTIONS -->
                <div class="w-64 border-l p-4 space-y-3">
                    <select id="assignAdmin" class="w-full border rounded p-2 text-sm">
                        <option value="">Assign to Admin</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                        @endforeach
                    </select>

                    <button class="w-full bg-green-600 text-white py-2 rounded"
                        onclick="adminAction('resolve')">Resolve</button>
                    <button class="w-full bg-yellow-500 text-white py-2 rounded"
                        onclick="adminAction('escalate')">Escalate</button>
                </div> --}}

            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div id="toast" class="fixed bottom-5 right-5 bg-black text-white px-4 py-2 rounded hidden"></div>

    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    {{-- <script type="module" src="/js/echo.js"></script> --}}
    <!-- Laravel Echo -->
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.11.2/dist/echo.iife.js"></script>
    <script>
        window.Pusher = Pusher;

        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ env('PUSHER_APP_KEY') }}',
            cluster: '{{ env('PUSHER_APP_CLUSTER') }}',
            forceTLS: true
        });
    </script>
    <script>
        let currentTicket = null;
        let typingTimeout;
        let modal = document.getElementById('modal');
        let chatBox = document.getElementById('chatBox');
        let replyInput = document.getElementById('replyInput');
        let fileInput = document.getElementById('fileInput');
        let typingIndicator = document.getElementById('typingIndicator');
        let notifCount = 0;

        // ------------------------
        // Open modal and load messages
        // ------------------------
        document.querySelectorAll('.viewBtn').forEach((btn, i) => {
            btn.onclick = () => {
                currentTicket = JSON.parse(document.querySelectorAll('.ticket-row')[i].dataset.ticket);

                modalTitle.innerText = currentTicket.title; // your ticket title
                chatBox.innerHTML = '';

                // load past messages
                (currentTicket.messages || []).forEach(msg => {
                    addMessage(msg.message, msg.user_id == {{ auth()->id() }} ? 'admin' : 'user', msg
                        .attachments || []);
                });

                modal.classList.remove('hidden');

                // Subscribe to private ticket channel
                if (window.Echo && currentTicket.id) {
                    window.Echo.private('ticket.' + currentTicket.id)
                        .listen('.TicketMessageSent', (e) => {
                            addMessage(e.message.message, e.message.user_id == {{ auth()->id() }} ?
                                'admin' : 'user', e.message.attachments || []);
                            showToast('New message received');
                        });
                }
            };
        });

        // ------------------------
        // Close modal
        // ------------------------
        function closeModal() {
            modal.classList.add('hidden');
            chatBox.innerHTML = '';
            if (currentTicket && window.Echo) {
                window.Echo.leave('ticket.' + currentTicket.id);
            }
            currentTicket = null;
        }

        // ------------------------
        // Add message to chat
        // ------------------------
        function addMessage(text, type, attachments = []) {
            let align = type === 'admin' ? 'justify-end' : 'justify-start';
            let bg = type === 'admin' ? 'bg-blue-600 text-white' : 'bg-white';
            let fileHtml = '';

            if (attachments.length) {
                attachments.forEach(file => {
                    fileHtml +=
                        `<a href="${file.file_path}" target="_blank" class="block text-xs underline mt-1">📎 ${file.original_name}</a>`;
                });
            }

            chatBox.innerHTML += `
                <div class="flex ${align} mb-2">
                    <div class="px-3 py-2 rounded-xl ${bg} text-sm shadow max-w-xs break-words">
                        ${text || ''}
                        ${fileHtml}
                    </div>
                </div>`;

            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // ------------------------
        // Typing indicator
        // ------------------------
        replyInput.addEventListener('input', () => {
            typingIndicator.classList.remove('hidden');
            clearTimeout(typingTimeout);
            typingTimeout = setTimeout(() => {
                typingIndicator.classList.add('hidden');
            }, 1000);
        });

        // ------------------------
        // Send message
        // ------------------------
        function sendMessage() {
            if (!currentTicket) return;

            let message = replyInput.value.trim();
            let file = fileInput.files[0];
            if (!message && !file) return;

            // send via AJAX
            let formData = new FormData();
            formData.append('message', message);
            if (file) formData.append('attachment', file);

            fetch(`/support/tickets/${currentTicket.id}/message`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                }).then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {

                        replyInput.value = '';
                        fileInput.value = '';

                        // ✅ CLEAR CHAT
                        chatBox.innerHTML = '';

                        // ✅ RELOAD MESSAGES FROM RESPONSE
                        data.messages.forEach(msg => {
                            addMessage(
                                msg.message,
                                msg.user_id == {{ auth()->id() }} ? 'admin' : 'user',
                                msg.attachments || []
                            );
                        });

                        showToast('Message sent');
                    }
                });

            // locally show immediately
            addMessage(message, 'admin', file ? [{
                file_path: URL.createObjectURL(file),
                original_name: file.name
            }] : []);
        }

        // ------------------------
        // Toast notifications
        // ------------------------
        function showToast(msg) {
            let toast = document.getElementById('toast');
            toast.innerText = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 2000);

            notifCount++;
            let notif = document.getElementById('notifCount');
            notif.innerText = notifCount;
            notif.classList.remove('hidden');
        }
    </script>
</x-app-layout>
