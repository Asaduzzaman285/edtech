@extends('layouts.user-modern')

@section('title', 'Join Live Class - Enrollment Dashboard')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
                <h1 class="h2">Live Class: {{ $class->title }}</h1>
                <a href="{{ route('enrollment.dashboard.classes.index', $dashboard->login_link) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Classes
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card fade-in">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Live Session</h5>
                    <span id="session-status" class="badge bg-success">Live</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="video-container border rounded p-2 mb-3">
                                <h6>Your Video</h6>
                                <video id="localVideo" autoplay muted playsinline style="width: 100%; height: 300px; background-color: #000;"></video>
                            </div>
                            
                            <div class="video-container border rounded p-2">
                                <h6>Instructor & Participants</h6>
                                <div id="remoteVideos" class="d-flex flex-wrap">
                                    <div class="text-muted">Connecting to session...</div>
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
                                    </div>
                                    
                                    <div class="mt-3">
                                        <h6>Participants</h6>
                                        <ul id="participantsList" class="list-unstyled">
                                            <li>You</li>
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
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/webrtc.js') }}"></script>
<script>
// Initialize WebRTC
document.addEventListener('DOMContentLoaded', async function() {
    // Create WebRTC manager
    const webrtc = new WebRTCManager({
        sessionId: '{{ $session->session_id }}',
        userId: 'user-{{ $dashboard->id }}',
        role: 'participant',
        onRemoteStream: function(stream, socketId) {
            addRemoteVideo(stream, socketId);
        },
        onParticipantJoined: function(socketId) {
            addParticipant(socketId);
        },
        onParticipantLeft: function(socketId) {
            removeRemoteVideo(socketId);
            removeParticipant(socketId);
        }
    });
    
    // DOM elements
    const localVideo = document.getElementById('localVideo');
    const remoteVideosContainer = document.getElementById('remoteVideos');
    const toggleAudioBtn = document.getElementById('toggleAudio');
    const toggleVideoBtn = document.getElementById('toggleVideo');
    const participantsList = document.getElementById('participantsList');
    
    // Initialize WebRTC
    const initResult = await webrtc.init();
    if (initResult.success) {
        localVideo.srcObject = webrtc.getLocalStream();
        // Join the session
        webrtc.joinAsParticipant();
    } else {
        alert('Could not access camera or microphone. Please check permissions.');
    }
    
    // Setup event listeners
    setupEventListeners(webrtc);
    
    // Add participant to list
    function addParticipant(socketId) {
        const li = document.createElement('li');
        li.textContent = socketId === 'host' ? 'Instructor' : `Participant ${socketId}`;
        li.id = `participant-${socketId}`;
        participantsList.appendChild(li);
    }
    
    // Remove participant from list
    function removeParticipant(socketId) {
        const li = document.getElementById(`participant-${socketId}`);
        if (li) {
            li.remove();
        }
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
        addParticipant(socketId);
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
        removeParticipant(socketId);
        
        // Add placeholder if no participants
        if (remoteVideosContainer.children.length === 0) {
            remoteVideosContainer.innerHTML = '<div class="text-muted">Connecting to session...</div>';
        }
    }
    
    // Setup event listeners
    function setupEventListeners(webrtc) {
        // Toggle audio
        toggleAudioBtn.addEventListener('click', function() {
            const isMuted = webrtc.toggleAudio();
            this.innerHTML = `<i class="fas fa-${isMuted ? 'microphone-slash' : 'microphone'}"></i> ${isMuted ? 'Unmute' : 'Mute'} Audio`;
        });
        
        // Toggle video
        toggleVideoBtn.addEventListener('click', function() {
            const isMuted = webrtc.toggleVideo();
            this.innerHTML = `<i class="fas fa-${isMuted ? 'video-slash' : 'video'}"></i> ${isMuted ? 'Start' : 'Stop'} Video`;
        });
    }
    
    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        webrtc.cleanup();
    });
});
</script>
@endsection