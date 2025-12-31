@extends('layouts.admin')

@section('title', 'WebRTC Class Session - Admin Panel')

@section('page-title', 'WebRTC Class Session')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Live Class: {{ $class->title }}</h5>
                <div>
                    <span id="session-status" class="badge bg-{{ $session->status == 'active' ? 'success' : ($session->status == 'ended' ? 'secondary' : 'warning') }}">
                        {{ ucfirst($session->status) }}
                    </span>
                    <button id="toggle-session" class="btn btn-{{ $session->status == 'active' ? 'danger' : 'success' }} ms-2">
                        {{ $session->status == 'active' ? 'End Class' : 'Start Class' }}
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="video-container border rounded p-2 mb-3">
                            <h6>Local Video (You)</h6>
                            <video id="localVideo" autoplay muted playsinline style="width: 100%; height: 300px; background-color: #000;"></video>
                        </div>
                        
                        <div class="video-container border rounded p-2">
                            <h6>Remote Videos</h6>
                            <div id="remoteVideos" class="d-flex flex-wrap">
                                <div class="text-muted">No participants connected yet</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Controls</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button id="toggleAudio" class="btn btn-outline-primary">
                                        <i class="fas fa-microphone"></i> Mute Audio
                                    </button>
                                    <button id="toggleVideo" class="btn btn-outline-primary">
                                        <i class="fas fa-video"></i> Stop Video
                                    </button>
                                    <button id="shareScreen" class="btn btn-outline-secondary">
                                        <i class="fas fa-desktop"></i> Share Screen
                                    </button>
                                </div>
                                
                                <div class="mt-3">
                                    <h6>Participants</h6>
                                    <ul id="participantsList" class="list-unstyled">
                                        <li>You (Host)</li>
                                        <!-- Participants will be added here dynamically -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// WebRTC variables
let localStream = null;
let remoteStreams = {};
let peerConnections = {};
let ws = null;
let isAudioMuted = false;
let isVideoMuted = false;

// DOM elements
const localVideo = document.getElementById('localVideo');
const remoteVideosContainer = document.getElementById('remoteVideos');
const toggleSessionBtn = document.getElementById('toggle-session');
const toggleAudioBtn = document.getElementById('toggleAudio');
const toggleVideoBtn = document.getElementById('toggleVideo');
const shareScreenBtn = document.getElementById('shareScreen');
const sessionStatus = document.getElementById('session-status');
const participantsList = document.getElementById('participantsList');

// Configuration
const configuration = {
    iceServers: [
        { urls: 'stun:stun.l.google.com:19302' },
        { urls: 'stun:stun1.l.google.com:19302' }
    ]
};

// Session ID from Laravel
const sessionId = '{{ $session->session_id }}';
const courseId = '{{ $course->id }}';
const classId = '{{ $class->id }}';

// Initialize when page loads
document.addEventListener('DOMContentLoaded', async function() {
    try {
        // Get local media stream
        localStream = await navigator.mediaDevices.getUserMedia({ 
            video: true, 
            audio: true 
        });
        localVideo.srcObject = localStream;
        
        // Setup WebSocket connection
        setupWebSocket();
        
        // Setup event listeners
        setupEventListeners();
    } catch (error) {
        console.error('Error accessing media devices:', error);
        alert('Could not access camera or microphone. Please check permissions.');
    }
});

// Setup WebSocket connection
function setupWebSocket() {
    // In a real implementation, you would connect to a WebSocket server
    // For now, we'll simulate the functionality
    console.log('Setting up WebSocket connection for session:', sessionId);
    
    // Simulate connection
    setTimeout(() => {
        console.log('Connected to signaling server');
    }, 1000);
}

// Setup event listeners
function setupEventListeners() {
    // Toggle session (start/end class)
    toggleSessionBtn.addEventListener('click', toggleSession);
    
    // Toggle audio
    toggleAudioBtn.addEventListener('click', toggleAudio);
    
    // Toggle video
    toggleVideoBtn.addEventListener('click', toggleVideo);
    
    // Share screen
    shareScreenBtn.addEventListener('click', shareScreen);
}

// Toggle session (start/end class)
async function toggleSession() {
    const newStatus = '{{ $session->status }}' === 'active' ? 'ended' : 'active';
    
    try {
        // Get CSRF token safely
        const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
        if (!csrfTokenMeta) {
            throw new Error('CSRF token not found');
        }
        
        const response = await fetch(`/admin/course/${courseId}/classes/${classId}/session-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfTokenMeta.getAttribute('content')
            },
            body: JSON.stringify({
                status: newStatus
            })
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            // Update UI
            sessionStatus.textContent = data.status.charAt(0).toUpperCase() + data.status.slice(1);
            sessionStatus.className = 'badge bg-' + (data.status === 'active' ? 'success' : (data.status === 'ended' ? 'secondary' : 'warning'));
            toggleSessionBtn.textContent = data.status === 'active' ? 'End Class' : 'Start Class';
            toggleSessionBtn.className = 'btn btn-' + (data.status === 'active' ? 'danger' : 'success') + ' ms-2';
            
            if (data.status === 'active') {
                // Start streaming
                console.log('Class started');
            } else {
                // Stop streaming
                console.log('Class ended');
            }
        }
    } catch (error) {
        console.error('Error updating session status:', error);
        alert('Failed to update session status: ' + error.message);
    }
}

// Toggle audio mute/unmute
function toggleAudio() {
    if (!localStream) return;
    
    isAudioMuted = !isAudioMuted;
    localStream.getAudioTracks().forEach(track => {
        track.enabled = !isAudioMuted;
    });
    
    toggleAudioBtn.innerHTML = `<i class="fas fa-${isAudioMuted ? 'microphone-slash' : 'microphone'}"></i> ${isAudioMuted ? 'Unmute' : 'Mute'} Audio`;
}

// Toggle video on/off
function toggleVideo() {
    if (!localStream) return;
    
    isVideoMuted = !isVideoMuted;
    localStream.getVideoTracks().forEach(track => {
        track.enabled = !isVideoMuted;
    });
    
    toggleVideoBtn.innerHTML = `<i class="fas fa-${isVideoMuted ? 'video-slash' : 'video'}"></i> ${isVideoMuted ? 'Start' : 'Stop'} Video`;
}

// Share screen
async function shareScreen() {
    try {
        const screenStream = await navigator.mediaDevices.getDisplayMedia({ 
            video: true 
        });
        
        // Replace video track in local stream
        const videoTrack = screenStream.getVideoTracks()[0];
        const sender = Object.values(peerConnections)[0]?.getSenders().find(s => s.track?.kind === 'video');
        if (sender) {
            sender.replaceTrack(videoTrack);
        }
        
        // When screen sharing stops
        videoTrack.onended = () => {
            // Restore camera feed
            const localVideoTrack = localStream.getVideoTracks()[0];
            if (sender) {
                sender.replaceTrack(localVideoTrack);
            }
        };
        
        shareScreenBtn.innerHTML = '<i class="fas fa-stop"></i> Stop Sharing';
    } catch (error) {
        console.error('Error sharing screen:', error);
        alert('Could not share screen');
    }
}

// Create peer connection
function createPeerConnection(socketId) {
    const pc = new RTCPeerConnection(configuration);
    
    // Add local stream to peer connection
    if (localStream) {
        localStream.getTracks().forEach(track => {
            pc.addTrack(track, localStream);
        });
    }
    
    // Handle ICE candidates
    pc.onicecandidate = event => {
        if (event.candidate) {
            // Send candidate to peer via signaling server
            console.log('Sending ICE candidate');
        }
    };
    
    // Handle remote stream
    pc.ontrack = event => {
        console.log('Received remote stream');
        addRemoteVideo(event.streams[0], socketId);
    };
    
    // Handle connection state changes
    pc.onconnectionstatechange = () => {
        console.log('Connection state:', pc.connectionState);
        if (pc.connectionState === 'disconnected' || pc.connectionState === 'failed') {
            removeRemoteVideo(socketId);
        }
    };
    
    return pc;
}

// Add remote video to UI
function addRemoteVideo(stream, socketId) {
    // Remove placeholder if it exists
    if (remoteVideosContainer.querySelector('.text-muted')) {
        remoteVideosContainer.innerHTML = '';
    }
    
    // Create video element
    const videoContainer = document.createElement('div');
    videoContainer.className = 'me-2 mb-2';
    videoContainer.style.width = '200px';
    
    const video = document.createElement('video');
    video.autoplay = true;
    video.playsinline = true;
    video.style.width = '100%';
    video.style.height = '150px';
    video.style.backgroundColor = '#000';
    
    video.srcObject = stream;
    
    videoContainer.appendChild(video);
    remoteVideosContainer.appendChild(videoContainer);
    
    // Add to participants list
    const li = document.createElement('li');
    li.textContent = `Participant ${socketId}`;
    li.id = `participant-${socketId}`;
    participantsList.appendChild(li);
}

// Remove remote video from UI
function removeRemoteVideo(socketId) {
    // Remove video element
    const videoContainers = remoteVideosContainer.querySelectorAll('div');
    videoContainers.forEach(container => {
        const video = container.querySelector('video');
        if (video && video.srcObject) {
            // We would need a way to identify which stream belongs to which socket
            // This is simplified for demonstration
            container.remove();
        }
    });
    
    // Remove from participants list
    const li = document.getElementById(`participant-${socketId}`);
    if (li) {
        li.remove();
    }
    
    // Add placeholder if no participants
    if (remoteVideosContainer.children.length === 0) {
        remoteVideosContainer.innerHTML = '<div class="text-muted">No participants connected yet</div>';
    }
}

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
    // Close all peer connections
    Object.values(peerConnections).forEach(pc => {
        pc.close();
    });
    
    // Stop local stream
    if (localStream) {
        localStream.getTracks().forEach(track => track.stop());
    }
});
</script>
@endsection