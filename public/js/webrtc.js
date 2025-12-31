// WebRTC utility functions for EdTech platform

class WebRTCManager {
    constructor(options = {}) {
        this.localStream = null;
        this.remoteStreams = {};
        this.peerConnections = {};
        this.configuration = {
            iceServers: [
                { urls: 'stun:stun.l.google.com:19302' },
                { urls: 'stun:stun1.l.google.com:19302' }
            ]
        };
        this.isAudioMuted = false;
        this.isVideoMuted = false;
        this.sessionId = options.sessionId || null;
        this.userId = options.userId || null;
        this.role = options.role || 'participant'; // 'host' or 'participant'
        this.ws = null;
        this.onRemoteStreamCallback = options.onRemoteStream || (() => {});
        this.onParticipantJoinedCallback = options.onParticipantJoined || (() => {});
        this.onParticipantLeftCallback = options.onParticipantLeft || (() => {});
    }

    // Initialize WebRTC
    async init() {
        try {
            this.localStream = await navigator.mediaDevices.getUserMedia({ 
                video: true, 
                audio: true 
            });
            return { success: true, stream: this.localStream };
        } catch (error) {
            console.error('Error accessing media devices:', error);
            return { success: false, error: error.message };
        }
    }

    // Get local stream
    getLocalStream() {
        return this.localStream;
    }

    // Toggle audio mute/unmute
    toggleAudio() {
        if (!this.localStream) return false;
        
        this.isAudioMuted = !this.isAudioMuted;
        this.localStream.getAudioTracks().forEach(track => {
            track.enabled = !this.isAudioMuted;
        });
        
        return this.isAudioMuted;
    }

    // Toggle video on/off
    toggleVideo() {
        if (!this.localStream) return false;
        
        this.isVideoMuted = !this.isVideoMuted;
        this.localStream.getVideoTracks().forEach(track => {
            track.enabled = !this.isVideoMuted;
        });
        
        return this.isVideoMuted;
    }

    // Share screen
    async shareScreen() {
        try {
            const screenStream = await navigator.mediaDevices.getDisplayMedia({ 
                video: true 
            });
            
            return { success: true, stream: screenStream };
        } catch (error) {
            console.error('Error sharing screen:', error);
            return { success: false, error: error.message };
        }
    }

    // Create peer connection
    createPeerConnection(socketId) {
        const pc = new RTCPeerConnection(this.configuration);
        
        // Add local stream to peer connection
        if (this.localStream) {
            this.localStream.getTracks().forEach(track => {
                pc.addTrack(track, this.localStream);
            });
        }
        
        // Handle ICE candidates
        pc.onicecandidate = event => {
            if (event.candidate) {
                this.sendSignal({
                    type: 'candidate',
                    candidate: event.candidate,
                    to: socketId
                });
            }
        };
        
        // Handle remote stream
        pc.ontrack = event => {
            console.log('Received remote stream from', socketId);
            this.remoteStreams[socketId] = event.streams[0];
            this.onRemoteStreamCallback(event.streams[0], socketId);
        };
        
        // Handle connection state changes
        pc.onconnectionstatechange = () => {
            console.log('Connection state with', socketId, ':', pc.connectionState);
            if (pc.connectionState === 'disconnected' || pc.connectionState === 'failed') {
                this.removePeerConnection(socketId);
            }
        };
        
        this.peerConnections[socketId] = pc;
        return pc;
    }

    // Remove peer connection
    removePeerConnection(socketId) {
        if (this.peerConnections[socketId]) {
            this.peerConnections[socketId].close();
            delete this.peerConnections[socketId];
        }
        
        if (this.remoteStreams[socketId]) {
            delete this.remoteStreams[socketId];
        }
        
        this.onParticipantLeftCallback(socketId);
    }

    // Send signal through WebSocket
    sendSignal(data) {
        if (this.ws && this.ws.readyState === WebSocket.OPEN) {
            data.sessionId = this.sessionId;
            data.from = this.userId;
            this.ws.send(JSON.stringify(data));
        }
    }

    // Handle incoming signals
    handleSignal(data) {
        const { type, from } = data;
        
        switch (type) {
            case 'offer':
                this.handleOffer(data);
                break;
            case 'answer':
                this.handleAnswer(data);
                break;
            case 'candidate':
                this.handleCandidate(data);
                break;
            case 'join':
                this.handleJoin(data);
                break;
            case 'leave':
                this.handleLeave(data);
                break;
        }
    }

    // Handle offer
    async handleOffer(data) {
        const { from, offer } = data;
        
        if (!this.peerConnections[from]) {
            this.createPeerConnection(from);
        }
        
        try {
            await this.peerConnections[from].setRemoteDescription(new RTCSessionDescription(offer));
            const answer = await this.peerConnections[from].createAnswer();
            await this.peerConnections[from].setLocalDescription(answer);
            
            this.sendSignal({
                type: 'answer',
                answer: answer,
                to: from
            });
        } catch (error) {
            console.error('Error handling offer:', error);
        }
    }

    // Handle answer
    async handleAnswer(data) {
        const { from, answer } = data;
        
        if (this.peerConnections[from]) {
            try {
                await this.peerConnections[from].setRemoteDescription(new RTCSessionDescription(answer));
            } catch (error) {
                console.error('Error handling answer:', error);
            }
        }
    }

    // Handle ICE candidate
    handleCandidate(data) {
        const { from, candidate } = data;
        
        if (this.peerConnections[from]) {
            try {
                this.peerConnections[from].addIceCandidate(new RTCIceCandidate(candidate));
            } catch (error) {
                console.error('Error adding ICE candidate:', error);
            }
        }
    }

    // Handle join
    handleJoin(data) {
        const { from } = data;
        
        console.log('Participant joined:', from);
        this.onParticipantJoinedCallback(from);
    }

    // Handle leave
    handleLeave(data) {
        const { from } = data;
        
        console.log('Participant left:', from);
        this.removePeerConnection(from);
    }

    // Start as host
    async startAsHost() {
        // In a real implementation, you would connect to a WebSocket server
        // and notify others that you're hosting a session
        console.log('Starting as host for session:', this.sessionId);
        
        // Simulate sending join notification
        setTimeout(() => {
            // This would normally come from the WebSocket server
            console.log('Host ready');
        }, 1000);
    }

    // Join as participant
    async joinAsParticipant() {
        // In a real implementation, you would connect to a WebSocket server
        // and notify the host that you're joining
        console.log('Joining session:', this.sessionId);
        
        // Simulate sending join notification
        setTimeout(() => {
            // This would normally come from the WebSocket server
            console.log('Joined session');
        }, 1000);
    }

    // Cleanup
    cleanup() {
        // Close all peer connections
        Object.keys(this.peerConnections).forEach(socketId => {
            this.peerConnections[socketId].close();
        });
        
        // Stop local stream
        if (this.localStream) {
            this.localStream.getTracks().forEach(track => track.stop());
        }
        
        // Close WebSocket connection
        if (this.ws) {
            this.ws.close();
        }
        
        this.peerConnections = {};
        this.remoteStreams = {};
        this.localStream = null;
    }
}

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = WebRTCManager;
} else {
    window.WebRTCManager = WebRTCManager;
}