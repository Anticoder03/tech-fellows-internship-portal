<?php
require_once __DIR__ . '/../includes/session.php';
requireLogin();
include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/sidebar.php';

$current_user_id = $_SESSION['user_id'];
?>

<div style="display: flex; height: calc(100vh - 110px); overflow: hidden; margin-top: 0;">
    <!-- User List -->
    <div class="neo-card" style="width: 30%; display: flex; flex-direction: column; margin: 0; border-radius: 0;">
        <div style="padding: 1rem; border-bottom: 1px solid var(--neo-bg-secondary); background-color: var(--neo-bg);">
            <h3 style="font-size: 1.1rem; font-weight: 600; color: var(--neo-text-primary); margin: 0;">Messages</h3>
        </div>
        <div style="overflow-y: auto; flex: 1;" id="userList">
            <!-- Users populated by JS -->
            <div style="padding: 1rem; text-align: center; color: var(--neo-text-secondary); font-size: 0.9rem;">Loading users...</div>
        </div>
    </div>

    <!-- Chat Area -->
    <div class="neo-card" style="width: 70%; display: flex; flex-direction: column; margin: 0; border-radius: 0;">
        <div style="padding: 1rem; border-bottom: 1px solid var(--neo-bg-secondary); background-color: var(--neo-bg); display: flex; align-items: center;" id="chatHeader">
            <h3 style="font-size: 1.1rem; font-weight: 600; color: var(--neo-text-primary); margin: 0;">Select a user to start chatting</h3>
        </div>
        
        <div style="flex: 1; overflow-y: auto; padding: 1rem; background-color: transparent;" id="chatMessages">
            <!-- Messages populated by JS -->
            <div style="display: flex; height: 100%; align-items: center; justify-content: center; color: var(--neo-text-secondary); text-align: center;">
                <div>
                    <i class="fa-regular fa-comments" style="font-size: 2.5rem; margin-bottom: 0.5rem; display: block;"></i>
                    <p style="margin: 0;">No messages selected</p>
                </div>
            </div>
        </div>
        
        <div style="padding: 1rem; border-top: 1px solid var(--neo-bg-secondary); background-color: var(--neo-bg); display: none;" id="chatInputArea">
            <form id="sendMessageForm" style="display: flex; gap: 0.5rem;">
                <input type="hidden" id="activeReceiverId" name="receiver_id">
                <input type="text" id="messageContent" name="content" autocomplete="off" placeholder="Type your message..." class="neo-pressed" style="flex: 1; margin: 0;">
                <button type="submit" class="neo-btn neo-btn-primary">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    const currentUserId = <?= $current_user_id ?>;
    let activeReceiverId = null;
    let pollInterval = null;

    // Load users
    function loadUsers() {
        $.ajax({
            url: '/internship-portal/controllers/ChatController.php?action=get_users',
            type: 'GET',
            dataType: 'json',
            success: function(users) {
                let html = '';
                if(users.length === 0) {
                    html = '<div style="padding: 1rem; text-align: center; color: var(--neo-text-secondary); font-size: 0.9rem;">No users available.</div>';
                } else {
                    users.forEach(function(user) {
                        html += `
                            <div class="user-item" style="display: flex; cursor: pointer; align-items: center; padding: 1rem; border-bottom: 1px solid var(--neo-bg-secondary); transition: all 0.2s ease; background-color: transparent;" data-id="${user.id}" data-name="${user.first_name} ${user.last_name}">
                                <img src="https://ui-avatars.com/api/?name=${user.first_name}+${user.last_name}&background=random" style="height: 40px; width: 40px; border-radius: 50%; box-shadow: var(--neo-shadow-sm); margin-right: 0.75rem;">
                                <div>
                                    <h4 style="font-size: 0.95rem; font-weight: 600; margin: 0; color: var(--neo-text-primary);">${user.first_name} ${user.last_name}</h4>
                                    <span style="font-size: 0.8rem; color: var(--neo-text-secondary); text-transform: capitalize;">${user.role}</span>
                                </div>
                            </div>
                        `;
                    });
                }
                $('#userList').html(html);
            }
        });
    }

    loadUsers();

    // Select User
    $(document).on('click', '.user-item', function() {
        $('.user-item').css('background-color', 'transparent');
        $(this).css('background-color', 'var(--neo-bg)');
        
        activeReceiverId = $(this).data('id');
        let name = $(this).data('name');
        
        $('#activeReceiverId').val(activeReceiverId);
        $('#chatHeader').html(`<h3 style="font-size: 1.1rem; font-weight: 600; color: var(--neo-text-primary); margin: 0;">${name}</h3>`);
        $('#chatInputArea').show();
        
        fetchMessages();
        
        // Start polling
        if(pollInterval) clearInterval(pollInterval);
        pollInterval = setInterval(fetchMessages, 3000);
    });

    // Fetch Messages
    function fetchMessages() {
        if(!activeReceiverId) return;
        
        $.ajax({
            url: '/internship-portal/controllers/ChatController.php?action=fetch_messages&receiver_id=' + activeReceiverId,
            type: 'GET',
            dataType: 'json',
            success: function(messages) {
                let html = '';
                messages.forEach(function(msg) {
                    let isMine = (msg.sender_id == currentUserId);
                    let time = new Date(msg.sent_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                    
                    if(isMine) {
                        html += `
                            <div style="margin-bottom: 1rem; display: flex; justify-content: flex-end;">
                                <div style="max-width: 70%; background-color: var(--neo-primary); color: white; border-radius: 14px; padding: 0.75rem 1rem; box-shadow: var(--neo-shadow-sm);">
                                    <p style="font-size: 0.95rem; margin: 0;">${msg.content}</p>
                                    <span style="display: block; text-align: right; font-size: 0.75rem; color: rgba(255,255,255,0.8); margin-top: 0.25rem;">${time}</span>
                                </div>
                            </div>
                        `;
                    } else {
                        html += `
                            <div style="margin-bottom: 1rem; display: flex; justify-content: flex-start;">
                                <div style="max-width: 70%; background-color: var(--neo-bg); color: var(--neo-text-primary); border-radius: 14px; padding: 0.75rem 1rem; box-shadow: var(--neo-inset);">
                                    <p style="font-size: 0.95rem; margin: 0;">${msg.content}</p>
                                    <span style="display: block; font-size: 0.75rem; color: var(--neo-text-secondary); margin-top: 0.25rem;">${time}</span>
                                </div>
                            </div>
                        `;
                    }
                });
                
                if(html === '') {
                    html = '<div style="margin-top: 2rem; text-align: center; color: var(--neo-text-secondary);">No messages yet. Say hi!</div>';
                }
                
                let chatBox = $('#chatMessages');
                let isScrolledToBottom = chatBox[0].scrollHeight - chatBox[0].clientHeight <= chatBox[0].scrollTop + 1;
                
                chatBox.html(html);
                
                if(isScrolledToBottom || messages.length > 0) {
                        chatBox.scrollTop(chatBox[0].scrollHeight);
                }
            }
        });
    }

    // Send Message
    $('#sendMessageForm').on('submit', function(e) {
        e.preventDefault();
        
        let content = $('#messageContent').val().trim();
        if(!content) return;
        
        // Optimistic UI update
        let time = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        $('#chatMessages').append(`
            <div style="margin-bottom: 1rem; display: flex; justify-content: flex-end; opacity: 0.6;">
                <div style="max-width: 70%; background-color: var(--neo-primary); color: white; border-radius: 14px; padding: 0.75rem 1rem;">
                    <p style="font-size: 0.95rem; margin: 0;">${content}</p>
                    <span style="display: block; text-align: right; font-size: 0.75rem; color: rgba(255,255,255,0.8); margin-top: 0.25rem;">${time}</span>
                </div>
            </div>
        `);
        let chatBox = $('#chatMessages');
        chatBox.scrollTop(chatBox[0].scrollHeight);
        $('#messageContent').val('');

        $.ajax({
            url: '/internship-portal/controllers/ChatController.php?action=send_message',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    fetchMessages();
                }
            }
        });
    });
});
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>
