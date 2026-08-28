<?php
require_once __DIR__ . '/../includes/session.php';
requireLogin();
include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/sidebar.php';

$current_user_id = $_SESSION['user_id'];
?>

<style>
    .chat-empty-state { animation: fadeInUp 0.25s ease; }
    @keyframes fadeInUp { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
    @media (max-width: 767px) {
        .chat-wrapper.chat-active .chat-user-list { display: none !important; }
        .chat-wrapper:not(.chat-active) .chat-area { display: none !important; }
    }
    .user-item.active { background: rgba(56, 189, 248, 0.1); border-left: 3px solid #0ea5e9; }
    .unread-badge { min-width: 20px; height: 20px; font-size: 11px; }
    .typing-dot { animation: typingBounce 1.4s infinite ease-in-out; }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typingBounce { 0%,80%,100% { transform:scale(0); } 40% { transform:scale(1); } }
</style>

<div class="chat-wrapper flex flex-col md:flex-row overflow-hidden" style="height: calc(100vh - 110px);">
    <!-- User List -->
    <div class="chat-user-list glass-card w-full md:w-[320px] flex flex-col border-r border-white/60">
        <div class="px-4 py-3 border-b border-slate-200/60 bg-white/60">
            <h3 class="text-base font-semibold text-slate-900 mb-2">Messages</h3>
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="userSearch" placeholder="Search conversations..." class="w-full rounded-xl border border-slate-200 bg-white/80 pl-9 pr-3 py-2 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-100 transition">
            </div>
        </div>
        <div class="overflow-y-auto flex-1" id="userList">
            <div class="p-4 text-center text-slate-500 text-sm">Loading users...</div>
        </div>
    </div>

    <!-- Chat Area -->
    <div class="chat-area glass-card flex-1 flex flex-col">
        <div class="px-4 py-3 border-b border-slate-200/60 bg-white/60 flex items-center gap-3" id="chatHeader">
            <button id="chatBackBtn" class="md:hidden rounded-xl p-2 text-slate-500 hover:bg-slate-100 transition">
                <i class="fa-solid fa-arrow-left"></i>
            </button>
            <h3 class="text-base font-semibold text-slate-900">Select a conversation</h3>
        </div>

        <div class="flex-1 overflow-y-auto p-4" id="chatMessages">
            <div class="flex h-full items-center justify-center text-slate-400 text-center">
                <div class="chat-empty-state">
                    <i class="fa-regular fa-comments text-5xl mb-3 block"></i>
                    <p class="text-sm font-medium">Pick a conversation to start messaging</p>
                </div>
            </div>
        </div>

        <!-- Typing indicator -->
        <div class="hidden px-4 py-1 text-xs text-slate-400" id="typingIndicator">
            <span class="inline-flex gap-1 mr-1">
                <span class="typing-dot inline-block w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                <span class="typing-dot inline-block w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                <span class="typing-dot inline-block w-1.5 h-1.5 rounded-full bg-slate-400"></span>
            </span>
            <span id="typingName">Someone</span> is typing...
        </div>

        <div class="hidden px-4 py-3 border-t border-slate-200/60 bg-white/60" id="chatInputArea">
            <form id="sendMessageForm" class="flex gap-2 items-center">
                <input type="hidden" id="activeReceiverId" name="receiver_id">
                <input type="text" id="messageContent" name="content" autocomplete="off" placeholder="Type your message..." class="flex-1 rounded-2xl border border-slate-200 bg-white/80 px-4 py-2.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100 transition">
                <button type="submit" class="rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 px-5 py-2.5 text-white shadow-lg shadow-sky-500/25 transition hover:brightness-110 active:scale-95">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    const currentUserId = <?= (int) $current_user_id ?>;
    let activeReceiverId = null;
    let pollInterval = null;
    let allUsers = [];

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }

    function formatTime(sentAt) {
        const d = new Date(sentAt);
        const now = new Date();
        const diffMs = now - d;
        const diffMin = Math.floor(diffMs / 60000);
        const diffHr = Math.floor(diffMs / 3600000);
        if (diffMin < 1) return 'Just now';
        if (diffMin < 60) return diffMin + 'm ago';
        if (diffHr < 24) return diffHr + 'h ago';
        return d.toLocaleDateString([], { month: 'short', day: 'numeric' }) + ' ' + d.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
    }

    function truncate(str, len) {
        if (!str) return '';
        return str.length > len ? str.substring(0, len) + '...' : str;
    }

    function showSessionExpiredAlert() {
        if ($('#sessionExpiredAlert').length === 0) {
            $('body').prepend('<div id="sessionExpiredAlert" class="fixed top-4 left-1/2 -translate-x-1/2 z-[9999] bg-red-50 text-red-800 border border-red-200 shadow-xl px-4 py-3 rounded-2xl text-sm max-w-[92vw]">Your session expired. Please sign in again.</div>');
        }
        $('#chatMessages').html('<div class="flex h-full items-center justify-center text-slate-400 text-center"><div class="chat-empty-state"><i class="fa-regular fa-circle-xmark text-5xl mb-3 block"></i><p class="text-sm">Session expired</p></div></div>');
        $('#chatInputArea').addClass('hidden');
        $('#chatHeader').html('<h3 class="text-base font-semibold text-slate-900">Session expired</h3>');
        if (pollInterval) { clearInterval(pollInterval); pollInterval = null; }
    }

    function handleAjaxAuthFailure(xhr) {
        if (xhr && (xhr.status === 401 || (xhr.responseJSON && xhr.responseJSON.session_expired))) {
            showSessionExpiredAlert();
            return true;
        }
        return false;
    }

    function renderUserList(users) {
        let html = '';
        if (users.length === 0) {
            html = '<div class="p-4 text-center text-slate-500 text-sm">No conversations found.</div>';
        } else {
            users.forEach(function(user) {
                const name = escapeHtml(user.first_name + ' ' + user.last_name);
                const role = escapeHtml(user.role);
                const lastMsg = user.last_message ? truncate(escapeHtml(user.last_message), 35) : '<span class="text-slate-400 italic">No messages yet</span>';
                const timeStr = user.last_message_time ? formatTime(user.last_message_time) : '';
                const prefix = user.last_message_from_me ? '<span class="text-slate-500">You: </span>' : '';
                const unreadBadge = user.unread_count > 0
                    ? '<span class="unread-badge inline-flex items-center justify-center rounded-full bg-sky-500 text-white px-1.5 py-0.5 font-bold">' + user.unread_count + '</span>'
                    : '';
                const activeClass = (user.id == activeReceiverId) ? ' active' : '';

                html += '<div class="user-item cursor-pointer px-4 py-3 border-b border-slate-100 transition hover:bg-sky-50/50' + activeClass + '" data-id="' + user.id + '" data-name="' + name + '">'
                    + '<div class="flex items-center gap-3">'
                    + '<div class="relative flex-shrink-0">'
                    + '<img src="https://ui-avatars.com/api/?name=' + encodeURIComponent(user.first_name) + '+' + encodeURIComponent(user.last_name) + '&background=random&size=40" class="h-10 w-10 rounded-full shadow-sm" alt="">'
                    + '<span class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-white bg-emerald-400" title="Online"></span>'
                    + '</div>'
                    + '<div class="flex-1 min-w-0">'
                    + '<div class="flex items-center justify-between">'
                    + '<h4 class="text-sm font-semibold text-slate-900 truncate">' + name + '</h4>'
                    + '<span class="text-[0.65rem] text-slate-400 flex-shrink-0 ml-2">' + timeStr + '</span>'
                    + '</div>'
                    + '<div class="flex items-center justify-between mt-0.5">'
                    + '<p class="text-xs text-slate-500 truncate">' + prefix + lastMsg + '</p>'
                    + unreadBadge
                    + '</div>'
                    + '</div>'
                    + '</div>'
                    + '</div>';
            });
        }
        $('#userList').html(html);
    }

    function loadUsers() {
        $.ajax({
            url: '/internship-portal/controllers/ChatController.php?action=get_users',
            type: 'GET',
            dataType: 'json',
            success: function(users) {
                if (!Array.isArray(users)) return;
                allUsers = users;
                renderUserList(users);
            },
            error: function(xhr) {
                if (!handleAjaxAuthFailure(xhr)) {
                    $('#userList').html('<div class="p-4 text-center text-red-400 text-sm">Failed to load users.</div>');
                }
            }
        });
    }

    loadUsers();

    // Search filter
    $('#userSearch').on('input', function() {
        const q = $(this).val().toLowerCase();
        const filtered = allUsers.filter(function(u) {
            return (u.first_name + ' ' + u.last_name).toLowerCase().includes(q)
                || u.role.toLowerCase().includes(q);
        });
        renderUserList(filtered);
    });

    // Select User
    $(document).on('click', '.user-item', function() {
        $('.user-item').removeClass('active');
        $(this).addClass('active');

        $('.chat-wrapper').addClass('chat-active');

        activeReceiverId = $(this).data('id');
        let name = $(this).data('name');

        $('#activeReceiverId').val(activeReceiverId);
        $('#chatHeader').html(
            '<button id="chatBackBtn" class="md:hidden rounded-xl p-2 text-slate-500 hover:bg-slate-100 transition"><i class="fa-solid fa-arrow-left"></i></button>'
            + '<div class="flex items-center gap-3">'
            + '<img src="https://ui-avatars.com/api/?name=' + encodeURIComponent(name) + '&background=random&size=36" class="h-9 w-9 rounded-full shadow-sm" alt="">'
            + '<div><h3 class="text-sm font-semibold text-slate-900">' + escapeHtml(name) + '</h3>'
            + '<span class="text-xs text-emerald-500 font-medium">Online</span></div>'
            + '</div>'
        );

        $('#chatBackBtn').on('click', function() {
            $('.chat-wrapper').removeClass('chat-active');
        });

        $('#chatInputArea').removeClass('hidden');
        $('#messageContent').focus();

        // Clear unread badge for this user immediately
        const idx = allUsers.findIndex(function(u) { return u.id == activeReceiverId; });
        if (idx !== -1) allUsers[idx].unread_count = 0;
        renderUserList(allUsers.filter(function(u) {
            const q = $('#userSearch').val().toLowerCase();
            return q === '' || (u.first_name + ' ' + u.last_name).toLowerCase().includes(q);
        }));
        $('.user-item[data-id="' + activeReceiverId + '"]').addClass('active');

        fetchMessages();

        if (pollInterval) clearInterval(pollInterval);
        pollInterval = setInterval(fetchMessages, 4000);
    });

    // Fetch Messages
    function fetchMessages() {
        if (!activeReceiverId) return;

        $.ajax({
            url: '/internship-portal/controllers/ChatController.php?action=fetch_messages&receiver_id=' + activeReceiverId,
            type: 'GET',
            dataType: 'json',
            success: function(messages) {
                if (!Array.isArray(messages)) return;

                let html = '';
                messages.forEach(function(msg) {
                    const isMine = (msg.sender_id == currentUserId);
                    const time = formatTime(msg.sent_at);
                    const safeContent = escapeHtml(msg.content);

                    if (isMine) {
                        const readCheck = msg.is_read
                            ? '<i class="fa-solid fa-check-double text-white/70 ml-1"></i>'
                            : '<i class="fa-solid fa-check text-white/50 ml-1"></i>';
                        html += '<div class="mb-3 flex justify-end">'
                            + '<div class="max-w-[80%] sm:max-w-[70%] rounded-2xl rounded-br-md bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2.5 text-white shadow-sm">'
                            + '<p class="text-sm break-words">' + safeContent + '</p>'
                            + '<span class="block text-right text-[0.65rem] text-white/70 mt-1">' + time + readCheck + '</span>'
                            + '</div></div>';
                    } else {
                        html += '<div class="mb-3 flex justify-start">'
                            + '<div class="max-w-[80%] sm:max-w-[70%] rounded-2xl rounded-bl-md bg-white/90 border border-slate-100 px-4 py-2.5 text-slate-900 shadow-sm">'
                            + '<p class="text-sm break-words">' + safeContent + '</p>'
                            + '<span class="block text-[0.65rem] text-slate-400 mt-1">' + time + '</span>'
                            + '</div></div>';
                    }
                });

                if (html === '') {
                    html = '<div class="mt-8 text-center text-slate-400 text-sm"><i class="fa-regular fa-hand-pointer text-2xl mb-2 block"></i>Say hello!</div>';
                }

                let chatBox = $('#chatMessages');
                let isAtBottom = chatBox[0].scrollHeight - chatBox[0].clientHeight <= chatBox[0].scrollTop + 50;
                chatBox.html(html);
                if (isAtBottom) chatBox.scrollTop(chatBox[0].scrollHeight);
            },
            error: function(xhr) {
                handleAjaxAuthFailure(xhr);
            }
        });
    }

    // Send Message
    $('#sendMessageForm').on('submit', function(e) {
        e.preventDefault();

        let content = $('#messageContent').val().trim();
        if (!content || !activeReceiverId) return;

        let sendBtn = $(this).find('button[type="submit"]');
        sendBtn.prop('disabled', true);

        // Optimistic UI
        const time = 'Just now';
        const safeContent = escapeHtml(content);
        const optimisticId = 'opt-' + Date.now();
        $('#chatMessages').append(
            '<div class="mb-3 flex justify-end" id="' + optimisticId + '">'
            + '<div class="max-w-[80%] sm:max-w-[70%] rounded-2xl rounded-br-md bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2.5 text-white shadow-sm opacity-50">'
            + '<p class="text-sm break-words">' + safeContent + '</p>'
            + '<span class="block text-right text-[0.65rem] text-white/70 mt-1">' + time + ' <i class="fa-solid fa-spinner fa-spin ml-1"></i></span>'
            + '</div></div>'
        );
        let chatBox = $('#chatMessages');
        chatBox.scrollTop(chatBox[0].scrollHeight);
        $('#messageContent').val('').focus();

        $.ajax({
            url: '/internship-portal/controllers/ChatController.php?action=send_message',
            type: 'POST',
            data: {
                receiver_id: activeReceiverId,
                content: content
            },
            dataType: 'json',
            success: function(response) {
                sendBtn.prop('disabled', false);
                if (response && response.session_expired) {
                    showSessionExpiredAlert();
                    return;
                }
                if (response.success) {
                    fetchMessages();
                } else {
                    $('#' + optimisticId).remove();
                    showToast('Failed to send: ' + (response.message || 'Unknown error'), 'error');
                }
            },
            error: function(xhr) {
                sendBtn.prop('disabled', false);
                $('#' + optimisticId).remove();
                if (!handleAjaxAuthFailure(xhr)) {
                    showToast('Failed to send message.', 'error');
                }
            }
        });
    });

    function showToast(msg, type) {
        const colors = type === 'error' ? 'bg-red-50 text-red-800 border-red-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200';
        const toast = $('<div class="fixed bottom-4 right-4 z-[9999] border shadow-xl px-4 py-3 rounded-2xl text-sm max-w-[80vw] ' + colors + '">' + escapeHtml(msg) + '</div>');
        $('body').append(toast);
        setTimeout(function() { toast.fadeOut(300, function() { toast.remove(); }); }, 3000);
    }

    // Periodic refresh of user list (for unread badges)
    setInterval(function() {
        if (document.visibilityState === 'visible') {
            $.ajax({
                url: '/internship-portal/controllers/ChatController.php?action=get_users',
                type: 'GET',
                dataType: 'json',
                success: function(users) {
                    if (!Array.isArray(users)) return;
                    allUsers = users;
                    const q = $('#userSearch').val().toLowerCase();
                    const filtered = q ? users.filter(function(u) {
                        return (u.first_name + ' ' + u.last_name).toLowerCase().includes(q);
                    }) : users;
                    renderUserList(filtered);
                    if (activeReceiverId) {
                        $('.user-item[data-id="' + activeReceiverId + '"]').addClass('active');
                    }
                }
            });
        }
    }, 10000);

    // Enter to send
    $('#messageContent').on('keypress', function(e) {
        if (e.which === 13 && !e.shiftKey) {
            e.preventDefault();
            $('#sendMessageForm').submit();
        }
    });
});
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>
