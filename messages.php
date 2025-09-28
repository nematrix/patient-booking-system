<?php
session_start();
include("db.php");

// Only admin or doctor can access
if(!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin','doctor'])) {
    header("Location: login.php");
    exit();
}

$current_role = $_SESSION['role'];
$current_id = $_SESSION['id'];

// Fetch users to chat with
if($current_role == 'admin') {
    $users = $conn->query("SELECT id, name, 'doctor' AS role, is_online FROM doctors");
} else {
    $users = $conn->query("SELECT id, name, 'admin' AS role, is_online FROM users WHERE role='admin'");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { margin:0; font-family: 'Helvetica Neue', Arial, sans-serif; background:#e5ddd5; display:flex; height:100vh; }
/* Sidebar */
.sidebar { width:300px; background:#25d366; color:white; padding:20px; overflow-y:auto; display:flex; flex-direction:column; }
.sidebar h3 { text-align:center; margin-bottom:20px; font-size:22px; }
.sidebar ul { list-style:none; padding:0; margin:0; flex:1; }
.sidebar ul li { padding:12px; border-radius:12px; margin-bottom:10px; cursor:pointer; position:relative; display:flex; align-items:center; transition:0.3s; }
.sidebar ul li.active { background:#128c7e; }
.status { width:10px; height:10px; border-radius:50%; margin-right:10px; }
.status.online { background:#00ff00; }
.status.offline { background:#ccc; }
.badge { background:red; color:white; font-size:12px; border-radius:50%; padding:2px 6px; position:absolute; right:10px; top:10px; display:none; }

/* Chat Area */
.chat-container { flex:1; display:flex; flex-direction:column; background:#f0f0f0; }
.chat-header { padding:15px; background:#075e54; color:white; font-weight:bold; font-size:18px; display:flex; justify-content:space-between; align-items:center; }
.chat-messages { flex:1; padding:15px; overflow-y:auto; display:flex; flex-direction:column; }
.message { max-width:70%; padding:10px 15px; margin-bottom:10px; border-radius:20px; position:relative; word-wrap:break-word; }
.message.admin { align-self:flex-end; background:#dcf8c6; color:#000; }
.message.doctor { align-self:flex-start; background:white; color:#000; }
.message .timestamp { display:block; font-size:11px; color:#999; margin-top:5px; text-align:right; }
.chat-input { display:flex; padding:10px; background:#eee; border-top:1px solid #ccc; align-items:center; }
.chat-input input[type=text] { flex:1; padding:10px 15px; border-radius:25px; border:none; outline:none; font-size:15px; }
.chat-input button { background:#25d366; border:none; color:white; padding:10px 20px; border-radius:25px; margin-left:10px; cursor:pointer; font-weight:bold; }
.chat-input button:hover { background:#128c7e; }
.chat-input #emoji-btn, #attach-btn { background:#128c7e; margin-left:5px; }

/* Emoji panel */
#emoji-panel { display:none; position:absolute; bottom:70px; left:20px; background:white; border:1px solid #ccc; padding:10px; border-radius:10px; max-width:300px; max-height:200px; overflow-y:auto; }

/* Video Call Modal */
#video-call-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:1000; justify-content:center; align-items:center; flex-direction:column; }
#video-call-modal video { width:300px; border:2px solid #fff; border-radius:10px; margin:10px; }

/* Scrollbar */
.chat-messages::-webkit-scrollbar { width:6px; }
.chat-messages::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.2); border-radius:3px; }

/* Responsive */
@media(max-width:768px){ .sidebar{ width:100px; padding:10px; } .sidebar h3{ display:none; } }
</style>
<script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-database-compat.js"></script>
</head>
<body>

<div class="sidebar">
<h3>Chats</h3>
<ul id="users-list">
<?php while($u = $users->fetch_assoc()){ ?>
<li data-id="<?php echo $u['id']; ?>" data-role="<?php echo $u['role']; ?>">
<span class="status <?php echo ($u['is_online']) ? 'online':'offline'; ?>"></span>
<?php echo $u['name'].' ('.$u['role'].')'; ?>
<span class="badge" id="badge_<?php echo $u['id']; ?>"></span>
</li>
<?php } ?>
<li data-id="group" data-role="group" style="background:#128c7e;">
<span class="status online"></span> Group Chat
<span class="badge" id="badge_group"></span>
</li>
</ul>
</div>

<div class="chat-container">
<div class="chat-header" id="chat-header">
Select a user to start chat
<button id="video-call-btn">📹 Video Call</button>
</div>

<div class="chat-messages" id="chat-messages"></div>

<div class="chat-input">
<button id="emoji-btn">😊</button>
<input type="text" id="chat-input" placeholder="Type a message..." disabled>
<button id="attach-btn"><i class="fa fa-paperclip"></i></button>
<input type="file" id="file-input" style="display:none;">
<button id="send-btn" disabled><i class="fa fa-paper-plane"></i> Send</button>
</div>

<div id="emoji-panel">
<span class="emoji">😀</span> <span class="emoji">😂</span> <span class="emoji">😍</span> <span class="emoji">😭</span> <span class="emoji">👍</span> <span class="emoji">🙏</span> <span class="emoji">🎉</span>
</div>

<div id="video-call-modal">
<video id="localVideo" autoplay muted></video>
<video id="remoteVideo" autoplay></video>
<button id="end-call-btn">End Call</button>
</div>

<audio id="msg-sound" src="notification.mp3" preload="auto"></audio>

<script>
let selectedUserId = null;
let selectedUserRole = null;
let lastMsgCount = 0;
const users = document.querySelectorAll('#users-list li');
const chatHeader = document.getElementById('chat-header');
const chatMessages = document.getElementById('chat-messages');
const chatInput = document.getElementById('chat-input');
const sendBtn = document.getElementById('send-btn');
const emojiBtn = document.getElementById('emoji-btn');
const emojiPanel = document.getElementById('emoji-panel');
const attachBtn = document.getElementById('attach-btn');
const fileInput = document.getElementById('file-input');
const msgSound = document.getElementById('msg-sound');

const videoBtn = document.getElementById('video-call-btn');
const callModal = document.getElementById('video-call-modal');
const localVideo = document.getElementById('localVideo');
const remoteVideo = document.getElementById('remoteVideo');
const endCallBtn = document.getElementById('end-call-btn');

let localStream, peerConnection;
const config = { iceServers:[{ urls:'stun:stun.l.google.com:19302' }] };

// Firebase init
const firebaseConfig = {
  // Your Firebase config here
};
firebase.initializeApp(firebaseConfig);
const db = firebase.database();

users.forEach(user=>{
    user.addEventListener('click',()=>{
        users.forEach(u=>u.classList.remove('active'));
        user.classList.add('active');
        selectedUserId = user.dataset.id;
        selectedUserRole = user.dataset.role;
        chatHeader.innerText = (selectedUserRole=='group') ? 'Group Chat' : user.innerText;
        chatInput.disabled = false;
        sendBtn.disabled = false;
        fetchMessages();
    });
});

// Emoji picker
emojiBtn.addEventListener('click',()=>{ emojiPanel.style.display = (emojiPanel.style.display=='none') ? 'block':'none'; });
document.querySelectorAll('.emoji').forEach(e=>{ e.addEventListener('click',()=>{ chatInput.value += e.innerText; chatInput.focus(); }); });

// File attach
attachBtn.addEventListener('click', ()=> fileInput.click());
fileInput.addEventListener('change', ()=>{
    const file = fileInput.files[0];
    if(!file) return;
    let formData = new FormData();
    formData.append('receiver_id', selectedUserId);
    formData.append('receiver_role', selectedUserRole);
    formData.append('file', file);
    fetch('send_file.php',{ method:'POST', body:formData }).then(()=>{ fileInput.value=''; fetchMessages(); });
});

// Send message
sendBtn.addEventListener('click',()=>{
    let msg = chatInput.value.trim();
    if(msg=='') return;
    let formData = new FormData();
    formData.append('receiver_id', selectedUserId);
    formData.append('receiver_role', selectedUserRole);
    formData.append('message', msg);
    fetch('send_message.php',{ method:'POST', body:formData }).then(()=>{ chatInput.value=''; fetchMessages(); });
});

// Fetch messages
function fetchMessages(){
    if(!selectedUserId) return;
    let params = new URLSearchParams();
    params.append('receiver_id', selectedUserId);
    params.append('receiver_role', selectedUserRole);
    fetch('fetch_messages.php?'+params.toString())
    .then(res=>res.json())
    .then(data=>{
        chatMessages.innerHTML='';
        data.forEach(msg=>{
            let div = document.createElement('div');
            div.classList.add('message', msg.sender_role);
            let content = msg.message.startsWith("[file]") ? `<a href='uploads/${msg.message.replace("[file]","")}' target='_blank'>📎 File</a>` : msg.message;
            div.innerHTML = `<strong>${msg.sender_name}</strong>: ${content} <span class="timestamp">${msg.timestamp}</span>`;
            chatMessages.appendChild(div);
        });
        chatMessages.scrollTop = chatMessages.scrollHeight;
        if(data.length>lastMsgCount && lastMsgCount>0) msgSound.play();
        lastMsgCount = data.length;
    });
}

// Video call
videoBtn.addEventListener('click', async () => {
    if(!selectedUserId) { alert("Select a user first"); return; }
    callModal.style.display='flex';
    localStream = await navigator.mediaDevices.getUserMedia({video:true,audio:true});
    localVideo.srcObject = localStream;

    peerConnection = new RTCPeerConnection(config);
    localStream.getTracks().forEach(track => peerConnection.addTrack(track, localStream));
    peerConnection.ontrack = e => remoteVideo.srcObject = e.streams[0];
    peerConnection.onicecandidate = e => { if(e.candidate) sendSignaling({type:'candidate', candidate:e.candidate}); };

    if(selectedUserRole=='group'){ startGroupCall(); } else { startPrivateCall(); }
});

endCallBtn.addEventListener('click',()=>{
    peerConnection.close();
    callModal.style.display='none';
});

const callRef = db.ref('calls/' + (selectedUserRole=='group' ? 'group' : selectedUserId));
function sendSignaling(data){ callRef.push({sender_id:<?php echo $current_id; ?>, ...data}); }
callRef.on('child_added', async snapshot=>{
    const data = snapshot.val();
    if(data.sender_id==<?php echo $current_id; ?>) return;
    if(data.type==='offer'){ await peerConnection.setRemoteDescription(new RTCSessionDescription(data.offer)); const answer=await peerConnection.createAnswer(); await peerConnection.setLocalDescription(answer); sendSignaling({type:'answer', answer}); }
    else if(data.type==='answer'){ await peerConnection.setRemoteDescription(new RTCSessionDescription(data.answer)); }
    else if(data.type==='candidate'){ await peerConnection.addIceCandidate(new RTCIceCandidate(data.candidate)); }
});

async function startPrivateCall(){ const offer=await peerConnection.createOffer(); await peerConnection.setLocalDescription(offer); sendSignaling({type:'offer', offer}); }
async function startGroupCall(){ const offer=await peerConnection.createOffer({offerToReceiveVideo:true, offerToReceiveAudio:true}); await peerConnection.setLocalDescription(offer); sendSignaling({type:'offer', offer}); }

// Auto refresh messages every 2s
setInterval(fetchMessages, 2000);
</script>
</body>
</html>
