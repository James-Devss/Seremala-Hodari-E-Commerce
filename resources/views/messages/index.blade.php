<x-app-layout>
    <style>
        .fixed.bottom-8.right-8.z-50.group { display: none !important; }
        
        /* Audio Recording Animation */
        .recording-pulse { animation: pulse-red 1.5s infinite; }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        /* Custom Sleek Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
    </style>

    <div class="py-8 bg-[#faf9f6] min-h-[90vh]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 flex justify-between items-end">
                <div>
                    <h1 class="text-3xl font-black text-[#4a362c]">Messages</h1>
                    <p class="text-gray-500 mt-1">
                        {{ $isAdmin ? 'Manage customer inquiries and support tickets.' : 'Chat with Seremala Hodari Support.' }}
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 flex overflow-hidden h-[75vh] relative">
                
                @if($isAdmin)
                <div class="w-1/3 border-r border-gray-100 bg-gray-50 flex flex-col h-full">
                    <div class="p-4 border-b border-gray-200 bg-white shadow-sm z-10">
                        <h2 class="font-bold text-gray-800">Conversations</h2>
                    </div>
                    <div class="overflow-y-auto flex-1 p-0">
                        @forelse($contacts as $contact)
                            @php
                                $isActive = request('user') == $contact->id || (!$activeContact && $loop->first);
                                $unreadCount = \App\Models\Message::where('sender_id', $contact->id)->where('receiver_id', auth()->id())->where('is_read', false)->count();
                            @endphp
                            
                            <a href="{{ route('messages.index', ['user' => $contact->id]) }}" 
                               class="flex items-center gap-3 p-4 transition-colors relative border-b border-gray-100 {{ $isActive ? 'bg-[#566d46]/10 border-l-4 border-l-[#566d46]' : 'hover:bg-gray-100 border-l-4 border-l-transparent' }}">
                                <div class="relative">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg {{ $isActive ? 'bg-[#566d46] text-white' : 'bg-gray-200 text-gray-600' }}">
                                        {{ strtoupper(substr($contact->name, 0, 1)) }}
                                    </div>
                                </div>
                                <div class="overflow-hidden flex-1">
                                    <div class="flex justify-between items-center mb-0.5">
                                        <h3 class="font-bold truncate {{ $isActive ? 'text-[#4a362c]' : 'text-gray-700' }}">{{ $contact->name }}</h3>
                                        @if($unreadCount > 0)
                                            <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">{{ $unreadCount }}</span>
                                        @endif
                                    </div>
                                    <p class="text-xs truncate {{ $isActive ? 'text-[#566d46]' : 'text-gray-400' }}">{{ $contact->email }}</p>
                                </div>
                            </a>
                        @empty
                            <div class="p-4 text-center text-sm text-gray-500 mt-10">No conversations yet.</div>
                        @endforelse
                    </div>
                </div>
                @endif

                <div class="flex-1 flex flex-col bg-white w-full h-full relative">
                    @if($activeContact)
                        <div class="p-4 border-b border-gray-100 flex items-center gap-4 bg-white shadow-sm z-10">
                            <div class="w-10 h-10 rounded-full bg-[#d97d43] flex items-center justify-center font-bold text-white shadow-sm">
                                {{ strtoupper(substr($isAdmin ? $activeContact->name : 'Seremala', 0, 1)) }}
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-900">{{ $isAdmin ? $activeContact->name : 'Seremala Hodari Support' }}</h2>
                                <p class="text-xs text-emerald-500 font-bold flex items-center gap-1 mt-0.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span> Online
                                </p>
                            </div>
                        </div>

                        <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-[#fbfbfb]" id="chat-box">
                            @forelse($messages as $msg)
                                @php $isSender = $msg->sender_id === Auth::id(); @endphp
                                
                                <div class="flex {{ $isSender ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-[70%] w-fit min-w-[100px] {{ $isSender ? 'bg-[#566d46] text-white rounded-tr-sm' : 'bg-white border border-gray-200 text-gray-800 rounded-tl-sm' }} rounded-2xl px-4 py-3 shadow-sm">
                                        
                                        @if($msg->order_id && $msg->order)
                                            <a href="{{ $isAdmin ? route('admin.orders.show', $msg->order_id) : '#' }}" 
                                               class="block w-full text-left {{ $isSender ? 'bg-[#4a5f3c] hover:bg-[#3d4f31]' : 'bg-gray-50 hover:bg-gray-100 border border-gray-200' }} p-3 rounded-xl mb-3 flex items-center gap-3 transition-all cursor-pointer shadow-sm hover:shadow-md group">
                                                
                                                <div class="text-2xl opacity-80">📦</div>
                                                
                                                <div class="flex-1 pr-4">
                                                    <p class="text-[10px] font-black opacity-75 uppercase tracking-wider mb-0.5">Referenced Order</p>
                                                    <p class="font-bold text-sm leading-tight">#{{ substr($msg->order->order_number, 4) }}</p>
                                                    <p class="text-xs mt-0.5 opacity-90 whitespace-nowrap">Ksh {{ number_format($msg->order->total_amount) }} - <span class="capitalize">{{ $msg->order->status }}</span></p>
                                                </div>

                                                @if($isAdmin)
                                                    <div class="{{ $isSender ? 'text-green-200' : 'text-gray-400' }} opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                                    </div>
                                                @endif
                                            </a>
                                        @endif

                                        @if($msg->file_type === 'image' && $msg->file_path)
                                            <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $msg->file_path) }}" class="rounded-xl mb-3 max-h-60 object-cover cursor-pointer hover:opacity-90 transition">
                                            </a>
                                        @endif

                                        @if($msg->file_type === 'audio' && $msg->file_path)
                                            <audio controls class="h-10 w-full mb-3 min-w-[200px] max-w-[250px]">
                                                <source src="{{ asset('storage/' . $msg->file_path) }}" type="audio/webm">
                                            </audio>
                                        @endif

                                        @if($msg->file_type === 'document' && $msg->file_path)
                                            <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank" 
                                               class="block w-full text-left {{ $isSender ? 'bg-[#4a5f3c] hover:bg-[#3d4f31]' : 'bg-gray-50 hover:bg-gray-100 border border-gray-200' }} p-3 rounded-xl mb-3 flex items-center gap-3 transition-all cursor-pointer shadow-sm hover:shadow-md">
                                                <div class="w-10 h-10 {{ $isSender ? 'bg-white/20' : 'bg-gray-200' }} rounded flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-5 h-5 {{ $isSender ? 'text-white' : 'text-[#566d46]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                </div>
                                                <div class="flex-1 overflow-hidden">
                                                    <p class="font-bold text-sm truncate {{ $isSender ? 'text-white' : 'text-gray-800' }}">Document Attached</p>
                                                    <p class="text-[10px] {{ $isSender ? 'text-green-200' : 'text-gray-500' }} uppercase tracking-widest mt-0.5">Click to Download</p>
                                                </div>
                                            </a>
                                        @endif

                                        @if($msg->message)
                                            <p class="text-sm leading-relaxed whitespace-pre-wrap">{{ $msg->message }}</p>
                                        @endif

                                        <p class="text-[10px] {{ $isSender ? 'text-green-100 text-right' : 'text-gray-400' }} mt-1 opacity-80">{{ $msg->created_at->format('h:i A') }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="h-full flex flex-col items-center justify-center text-gray-400 space-y-3">
                                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                    <p class="text-sm font-medium">Send a message to start the conversation.</p>
                                </div>
                            @endforelse
                        </div>

                        <div id="order-preview" class="hidden px-4 py-2 bg-gray-50 border-t border-gray-100 flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2">
                                <span class="bg-gray-200 p-1 rounded text-lg">📦</span>
                                <div><span class="font-bold text-gray-700">Attaching Order:</span> <span id="preview-order-number" class="text-gray-500"></span></div>
                            </div>
                            <button type="button" onclick="clearOrderSelection()" class="text-red-500 hover:text-red-700 text-xs font-bold">Remove</button>
                        </div>

                        <div id="recording-ui" class="hidden absolute bottom-[72px] left-0 w-full p-4 bg-red-50 text-red-600 border-t border-red-100 flex items-center justify-between z-20">
                            <div class="flex items-center gap-3">
                                <div class="w-3 h-3 bg-red-500 rounded-full animate-ping"></div>
                                <span class="font-bold text-sm">Recording Voice Note...</span>
                                <span id="record-time" class="font-mono text-sm ml-2">0:00</span>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" onclick="cancelRecording()" class="px-3 py-1.5 bg-gray-200 text-gray-700 rounded-lg text-xs font-bold">Cancel</button>
                                <button type="button" onclick="stopAndSendRecording()" class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-xs font-bold flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg> Send
                                </button>
                            </div>
                        </div>

                        <div class="p-4 bg-white border-t border-gray-100">
                            <form id="chat-form" action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data" class="flex gap-3 items-center relative">
                                @csrf
                                <input type="hidden" name="receiver_id" value="{{ $activeContact->id }}" id="receiver-id">
                                <input type="hidden" name="order_id" id="selected-order-id" value="">
                                
                                <input type="file" name="attachment" id="file-upload" class="hidden" onchange="previewFile()">

                                <div class="relative group">
                                    <button type="button" class="w-10 h-10 rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 flex items-center justify-center transition focus:outline-none focus:ring-2 focus:ring-gray-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                    <div class="absolute bottom-full left-0 mb-2 w-48 bg-white border border-gray-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-30 overflow-hidden transform origin-bottom-left">
                                        <button type="button" onclick="triggerUpload('image/*')" class="w-full text-left px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2 border-b border-gray-50">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> Attach Image
                                        </button>
                                        <button type="button" onclick="triggerUpload('.pdf,.doc,.docx,.txt,.csv,.zip')" class="w-full text-left px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2 border-b border-gray-50">
                                            <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> Attach Document
                                        </button>
                                        <button type="button" onclick="openOrderModal()" class="w-full text-left px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg> Refer to an Order
                                        </button>
                                    </div>
                                </div>

                                <input type="text" name="message" id="message-input" placeholder="Type your message..." autocomplete="off"
                                       class="flex-1 rounded-full border border-gray-200 focus:border-[#566d46] focus:ring-2 focus:ring-[#566d46]/20 px-4 py-2.5 text-sm transition-all bg-gray-50 outline-none">
                                
                                <button type="button" id="mic-btn" onclick="startRecording()" class="w-10 h-10 rounded-full text-gray-400 hover:text-red-500 hover:bg-red-50 flex items-center justify-center transition flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                                </button>

                                <button type="submit" class="bg-[#d97d43] hover:bg-[#c66b35] text-white rounded-full w-10 h-10 flex items-center justify-center transition-transform hover:scale-105 shadow-md flex-shrink-0">
                                    <svg class="w-5 h-5 ml-0.5 transform rotate-90" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path></svg>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="h-full flex flex-col items-center justify-center text-gray-400 bg-gray-50">
                            <svg class="w-20 h-20 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                            <h3 class="text-lg font-bold text-gray-500">No Chat Selected</h3>
                            <p class="text-sm mt-1">Select a customer from the sidebar to view messages.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div id="order-modal" class="fixed inset-0 z-[100] bg-black/50 backdrop-blur-sm hidden flex items-center justify-center px-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[80vh] flex flex-col overflow-hidden">
            <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-bold text-gray-800">Select an Order</h3>
                <button onclick="closeOrderModal()" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
            </div>
            <div class="p-2 overflow-y-auto flex-1 space-y-1">
                @if(isset($userOrders) && $userOrders->count() > 0)
                    @foreach($userOrders as $order)
                        <button onclick="selectOrder({{ $order->id }}, '#{{ substr($order->order_number, 4) }}')" class="w-full text-left p-3 hover:bg-gray-50 rounded-xl flex justify-between items-center border border-transparent hover:border-gray-200 transition">
                            <div>
                                <p class="font-bold text-sm text-[#4a362c]">Order #{{ substr($order->order_number, 4) }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $order->created_at->format('M d, Y') }} • <span class="capitalize text-[#566d46]">{{ $order->status }}</span></p>
                            </div>
                            <span class="font-black text-sm">Ksh {{ number_format($order->total_amount) }}</span>
                        </button>
                    @endforeach
                @else
                    <div class="p-6 text-center text-sm text-gray-500">No orders found to reference.</div>
                @endif
            </div>
        </div>
    </div>

    <script>
        const chatBox = document.getElementById('chat-box');
        if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;

        function openOrderModal() { document.getElementById('order-modal').classList.remove('hidden'); }
        function closeOrderModal() { document.getElementById('order-modal').classList.add('hidden'); }
        
        function selectOrder(id, number) {
            document.getElementById('selected-order-id').value = id;
            document.getElementById('preview-order-number').innerText = number;
            document.getElementById('order-preview').classList.remove('hidden');
            closeOrderModal();
        }

        function clearOrderSelection() {
            document.getElementById('selected-order-id').value = '';
            document.getElementById('order-preview').classList.add('hidden');
        }

        // NEW: Triggers upload dialog with dynamic accept types
        function triggerUpload(acceptType) {
            const input = document.getElementById('file-upload');
            input.setAttribute('accept', acceptType);
            input.click();
        }

        // NEW: Displays filename in the chat input box
        function previewFile() {
            const fileInput = document.getElementById('file-upload');
            if (fileInput.files.length > 0) {
                const fileName = fileInput.files[0].name;
                document.getElementById('message-input').placeholder = `Attached: ${fileName} - Add a caption...`;
                document.getElementById('message-input').focus();
            }
        }

        let mediaRecorder;
        let audioChunks = [];
        let recordInterval;
        let seconds = 0;

        async function startRecording() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorder = new MediaRecorder(stream);
                audioChunks = [];

                mediaRecorder.ondataavailable = e => { if (e.data.size > 0) audioChunks.push(e.data); };
                
                mediaRecorder.start();
                
                document.getElementById('recording-ui').classList.remove('hidden');
                document.getElementById('mic-btn').classList.add('recording-pulse', 'text-red-500', 'bg-red-50');
                
                seconds = 0;
                document.getElementById('record-time').innerText = "0:00";
                recordInterval = setInterval(() => {
                    seconds++;
                    let m = Math.floor(seconds / 60);
                    let s = seconds % 60;
                    document.getElementById('record-time').innerText = `${m}:${s < 10 ? '0' : ''}${s}`;
                }, 1000);

            } catch (err) {
                alert("Microphone access denied or not available.");
                console.error(err);
            }
        }

        function cancelRecording() {
            if(mediaRecorder && mediaRecorder.state === "recording") {
                mediaRecorder.stop();
                mediaRecorder.stream.getTracks().forEach(track => track.stop());
            }
            resetRecordingUI();
        }

        function stopAndSendRecording() {
            if(mediaRecorder && mediaRecorder.state === "recording") {
                mediaRecorder.onstop = async () => {
                    const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    sendAudioMessage(audioBlob);
                };
                mediaRecorder.stop();
                mediaRecorder.stream.getTracks().forEach(track => track.stop());
            }
            resetRecordingUI();
        }

        function resetRecordingUI() {
            clearInterval(recordInterval);
            document.getElementById('recording-ui').classList.add('hidden');
            document.getElementById('mic-btn').classList.remove('recording-pulse', 'text-red-500', 'bg-red-50');
        }

        async function sendAudioMessage(audioBlob) {
            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('receiver_id', document.getElementById('receiver-id').value);
            formData.append('attachment', audioBlob, 'voicenote.webm');
            formData.append('file_type', 'audio');
            
            if(document.getElementById('selected-order-id').value) {
                formData.append('order_id', document.getElementById('selected-order-id').value);
            }

            try {
                const sendBtn = document.querySelector('button[type="submit"]');
                const originalHtml = sendBtn.innerHTML;
                sendBtn.innerHTML = '<svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
                
                const response = await fetch('{{ route("messages.store") }}', {
                    method: 'POST',
                    body: formData
                });

                if(response.ok) {
                    window.location.reload(); 
                } else {
                    alert("Failed to send audio message.");
                    sendBtn.innerHTML = originalHtml;
                }
            } catch (error) {
                console.error('Error sending audio:', error);
            }
        }
    </script>
</x-app-layout>