<style>
    /* Fix for flex container scrolling */
    #conversation-detail {
        display: flex;
        flex-direction: column;
        min-height: 0;
    }
    #messages-container {
        flex: 1;
        overflow-y: auto;
        min-height: 0;
    }
</style>

<!-- Header -->
<div class="page-header">
    <div>
        <h1 class="page-title">Mensagens dos Sócios</h1>
        <p class="page-subtitle">Gerencie as conversas e responda rapidamente aos sócios.</p>
    </div>
</div>

<div class="admin-card">
    <div class="flex flex-col md:flex-row" style="height: calc(100vh - 200px); min-height: 500px;">
        <!-- Conversations List -->
        <div id="conversations-list" class="w-full md:w-1/3 border-r border-gray-200 flex flex-col bg-gray-50">
            <div class="p-4 border-b border-gray-200 bg-white">
                <h3 class="font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-comments mr-2 text-primary-600"></i>Conversas
                </h3>
            </div>
            <div id="messages-list" class="flex-1 overflow-y-auto p-4 space-y-3">
                <div class="empty-state py-12">
                    <div class="empty-state-icon">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                    <p class="text-sm text-gray-500">Carregando mensagens...</p>
                </div>
            </div>
        </div>

        <!-- Conversation Content -->
        <div id="conversation-content" class="hidden md:flex w-full md:w-2/3 flex-col overflow-hidden">
            <div id="empty-state" class="flex-1 flex flex-col items-center justify-center text-gray-400">
                <i class="fas fa-envelope-open-text text-6xl mb-4 opacity-20"></i>
                <p>Selecione uma conversa para ver as mensagens</p>
            </div>
            <div id="conversation-detail" class="hidden flex-1 flex flex-col h-full overflow-hidden"></div>
        </div>
    </div>
</div>

<script>
let currentConversationId = null;
let adminId = null;

document.addEventListener('DOMContentLoaded', function() {
    loadConversations();
});

function loadConversations() {
    const listContainer = document.getElementById('messages-list');
    
    fetch('<?= url("admin/messages/list") ?>')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                adminId = data.adminId;
                renderConversationsList(data.messages);
            } else {
                listContainer.innerHTML = '<p class="text-center text-red-500 py-4">' + data.message + '</p>';
            }
        })
        .catch(err => {
            listContainer.innerHTML = '<p class="text-center text-red-500 py-4">Erro ao carregar mensagens</p>';
        });
}

function renderConversationsList(messages) {
    const listContainer = document.getElementById('messages-list');
    
    if (!messages || messages.length === 0) {
        listContainer.innerHTML = `
            <div class="empty-state py-12">
                <div class="empty-state-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <p class="text-sm text-gray-500">Nenhuma mensagem recebida ainda.</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    messages.forEach(msg => {
        const isUnread = msg.unread_count > 0;
        const date = new Date(msg.created_at);
        const dateStr = date.toLocaleDateString('pt-BR', {day: '2-digit', month: '2-digit'});
        const subject = msg.subject || 'Mensagem';
        const snippet = (msg.body || '').replace(/<[^>]*>/g, '').substring(0, 80);
        
        // Different styling for unread messages
        const borderClass = isUnread ? 'border-red-300 border-l-4 border-l-red-500' : 'border-gray-100';
        const bgClass = isUnread ? 'bg-red-50/50' : 'bg-white';
        const nameClass = isUnread ? 'font-bold' : 'font-semibold';
        
        html += `
            <div onclick="openConversation(${msg.conversation_id || msg.id})" class="group cursor-pointer">
                <div class="${bgClass} border ${borderClass} rounded-xl px-4 py-3 shadow-sm transition-all duration-200 group-hover:border-red-200 group-hover:shadow-md">
                    <div class="flex justify-between items-start gap-3">
                        <div class="flex items-start gap-2">
                            ${isUnread ? '<span class="w-2 h-2 rounded-full bg-red-500 mt-1.5 flex-shrink-0 animate-pulse"></span>' : ''}
                            <div>
                                <span class="text-sm ${nameClass} text-gray-900 block">${msg.member_name}</span>
                                <p class="text-xs text-gray-500 truncate">${subject}</p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-400 whitespace-nowrap">${dateStr}</span>
                    </div>
                    <p class="text-xs text-gray-600 mt-1 line-clamp-2 ${isUnread ? '' : 'pl-4'}">${snippet}${snippet.length >= 80 ? '…' : ''}</p>
                    ${isUnread ? `<span class="badge badge-danger mt-2 inline-flex items-center gap-1"><i class="fas fa-envelope text-xs"></i>${msg.unread_count} nova(s)</span>` : '<span class="text-xs text-gray-400 mt-2 inline-flex items-center gap-1"><i class="fas fa-check-double text-xs text-green-500"></i>Lida</span>'}
                </div>
            </div>
        `;
    });
    
    listContainer.innerHTML = html;
}

function openConversation(conversationId) {
    currentConversationId = conversationId;
    const contentArea = document.getElementById('conversation-content');
    const emptyState = document.getElementById('empty-state');
    const detailContent = document.getElementById('conversation-detail');
    
    // On mobile, hide list
    if (window.innerWidth < 768) {
        document.getElementById('conversations-list').classList.add('hidden');
        contentArea.classList.remove('hidden');
        contentArea.classList.add('flex');
    }
    
    emptyState.classList.add('hidden');
    detailContent.classList.remove('hidden');
    detailContent.classList.add('flex');
    detailContent.innerHTML = '<div class="flex-1 flex items-center justify-center"><i class="fas fa-spinner fa-spin text-2xl text-gray-400"></i></div>';
    
    fetch('<?= url("admin/messages/conversation") ?>/' + conversationId)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                renderConversation(data.messages, data.memberName);
            }
        });
}

function renderConversation(messages, memberName) {
    const detailContent = document.getElementById('conversation-detail');
    const subject = messages[0]?.subject || 'Conversa';
    
    let messagesHtml = '';
    messages.forEach(msg => {
        const isAdmin = msg.sender_id == adminId;
        const date = new Date(msg.created_at);
        const dateStr = date.toLocaleDateString('pt-BR') + ' ' + date.toLocaleTimeString('pt-BR', {hour: '2-digit', minute: '2-digit'});
        
        // Check for attachment (might be 'attachment' or 'attachment_path')
        const attachmentUrl = msg.attachment || msg.attachment_path;
        let attachmentHtml = '';
        if (attachmentUrl) {
            const ext = attachmentUrl.split('.').pop().toLowerCase();
            const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
            // Build proper URL - add public/ prefix if path is relative and doesn't start with it
            let fullUrl = attachmentUrl;
            if (!attachmentUrl.startsWith('http') && !attachmentUrl.startsWith('/')) {
                fullUrl = '<?= BASE_URL ?>/public/' + attachmentUrl;
            } else if (attachmentUrl.startsWith('/')) {
                fullUrl = '<?= BASE_URL ?>' + attachmentUrl;
            } else if (!attachmentUrl.startsWith('http')) {
                fullUrl = '<?= BASE_URL ?>/' + attachmentUrl;
            }
            if (isImage) {
                attachmentHtml = `<a href="${fullUrl}" target="_blank" class="block mt-2"><img src="${fullUrl}" class="max-w-[200px] rounded-lg border" alt="Anexo"></a>`;
            } else {
                attachmentHtml = `<a href="${fullUrl}" target="_blank" download class="flex items-center mt-2 text-xs ${isAdmin ? 'text-red-200' : 'text-red-600'} hover:underline"><i class="fas fa-paperclip mr-1"></i>Baixar Anexo</a>`;
            }
        }
        
        messagesHtml += `
            <div class="flex ${isAdmin ? 'justify-end' : 'justify-start'} mb-3">
                <div class="max-w-[80%] ${isAdmin ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-800'} rounded-2xl px-4 py-3 shadow-sm">
                    <p class="text-xs ${isAdmin ? 'text-red-200' : 'text-gray-500'} mb-1">${msg.sender_name} • ${dateStr}</p>
                    <p class="text-sm whitespace-pre-wrap">${msg.body}</p>
                    ${attachmentHtml}
                </div>
            </div>
        `;
    });
    
    detailContent.innerHTML = `
        <div class="p-4 border-b border-gray-200 flex items-center justify-between flex-shrink-0 bg-gray-50">
            <div class="flex items-center gap-3">
                <button onclick="backToList()" class="md:hidden action-btn action-btn-view" title="Voltar">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <div>
                    <h4 class="text-sm font-semibold text-gray-900">${memberName}</h4>
                    <p class="text-xs text-gray-500">${subject.replace(/^(Re: )+/, '')}</p>
                </div>
            </div>
        </div>
        <div id="messages-container" class="flex-1 overflow-y-auto p-4 bg-white space-y-3" style="min-height: 0;">
            ${messagesHtml}
        </div>
        <div class="p-4 border-t border-gray-200 flex-shrink-0 bg-gray-50">
            <form onsubmit="sendReply(event)" class="space-y-2">
                <div class="flex gap-2 items-center">
                    <input type="text" id="reply-input" placeholder="Digite sua resposta..." 
                           class="form-input flex-1">
                    <label class="action-btn action-btn-view" title="Anexar arquivo">
                        <i class="fas fa-paperclip"></i>
                        <input type="file" id="reply-attachment" class="hidden" accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip">
                    </label>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        <span class="hidden sm:inline">Enviar</span>
                    </button>
                </div>
                <div id="attachment-preview" class="hidden text-xs text-gray-500 pl-1"></div>
            </form>
        </div>
    `;
    
    // Attachment preview
    document.getElementById('reply-attachment').addEventListener('change', function() {
        const preview = document.getElementById('attachment-preview');
        if (this.files[0]) {
            preview.innerHTML = '<i class="fas fa-paperclip mr-1"></i>' + this.files[0].name;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    });
    
    // Scroll to bottom
    const messagesContainer = document.getElementById('messages-container');
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function sendReply(event) {
    event.preventDefault();
    const input = document.getElementById('reply-input');
    const attachmentInput = document.getElementById('reply-attachment');
    const message = input.value.trim();
    
    if (!message || !currentConversationId) return;
    
    input.disabled = true;
    
    const formData = new FormData();
    formData.append('message', message);
    
    if (attachmentInput && attachmentInput.files[0]) {
        formData.append('attachment', attachmentInput.files[0]);
    }
    
    fetch('<?= url("admin/messages/reply") ?>/' + currentConversationId, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            if (attachmentInput) attachmentInput.value = '';
            document.getElementById('attachment-preview').classList.add('hidden');
            
            // Add new message to conversation
            const messagesContainer = document.getElementById('messages-container');
            const msg = data.message;
            const date = new Date(msg.created_at);
            const dateStr = date.toLocaleDateString('pt-BR') + ' ' + date.toLocaleTimeString('pt-BR', {hour: '2-digit', minute: '2-digit'});
            
            const attachmentUrl = msg.attachment || msg.attachment_path;
            let attachmentHtml = '';
            if (attachmentUrl) {
                const ext = attachmentUrl.split('.').pop().toLowerCase();
                const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
                let fullUrl = attachmentUrl;
                if (!attachmentUrl.startsWith('http') && !attachmentUrl.startsWith('/')) {
                    fullUrl = '<?= BASE_URL ?>/public/' + attachmentUrl;
                } else if (attachmentUrl.startsWith('/')) {
                    fullUrl = '<?= BASE_URL ?>' + attachmentUrl;
                } else if (!attachmentUrl.startsWith('http')) {
                    fullUrl = '<?= BASE_URL ?>/' + attachmentUrl;
                }
                if (isImage) {
                    attachmentHtml = `<a href="${fullUrl}" target="_blank" class="block mt-2"><img src="${fullUrl}" class="max-w-[200px] rounded-lg border" alt="Anexo"></a>`;
                } else {
                    attachmentHtml = `<a href="${fullUrl}" target="_blank" download class="flex items-center mt-2 text-xs text-red-200 hover:underline"><i class="fas fa-paperclip mr-1"></i>Baixar Anexo</a>`;
                }
            }
            
            messagesContainer.innerHTML += `
                <div class="flex justify-end mb-3">
                    <div class="max-w-[80%] bg-red-600 text-white rounded-2xl px-4 py-3 shadow-sm">
                        <p class="text-xs text-red-200 mb-1">${msg.sender_name} • ${dateStr}</p>
                        <p class="text-sm whitespace-pre-wrap">${msg.body}</p>
                        ${attachmentHtml}
                    </div>
                </div>
            `;
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
            loadConversations(); // Refresh list
        } else {
            alert(data.message);
        }
        input.disabled = false;
    })
    .catch(() => {
        alert('Erro ao enviar mensagem');
        input.disabled = false;
    });
}

function backToList() {
    document.getElementById('conversations-list').classList.remove('hidden');
    document.getElementById('conversation-content').classList.add('hidden');
    document.getElementById('conversation-detail').classList.add('hidden');
    document.getElementById('empty-state').classList.remove('hidden');
}

// ===== Auto-open message from notification link =====
(function checkOpenMessageFromUrl() {
    const urlParams = new URLSearchParams(window.location.search);
    const openMessageId = urlParams.get('openMessage');
    
    if (openMessageId) {
        // Wait for conversations to load, then open the specific one
        setTimeout(() => {
            loadConversation(openMessageId);
        }, 800);
        
        // Clean URL to remove the parameter
        if (window.history.replaceState) {
            const cleanUrl = window.location.pathname;
            window.history.replaceState({}, document.title, cleanUrl);
        }
    }
})();
</script>
