// AI Voice Announcement System
class AIVoiceAnnouncer {
    constructor() {
        this.synth = window.speechSynthesis;
        this.voice = null;
        this.settings = {
            enabled: true,
            volume: 1.0,
            rate: 1.0,
            pitch: 1.0,
            language: 'en-US',
            autoAnnounce: true
        };
        this.currentUtterance = null;
        this.isSpeaking = false;
        this.notificationQueue = [];
        this.isProcessingQueue = false;
        
        this.loadSettings();
        this.initVoices();
    }
    
    // Initialize available voices
    initVoices() {
        if (this.synth.onvoiceschanged !== undefined) {
            this.synth.onvoiceschanged = () => this.loadVoices();
        }
        this.loadVoices();
    }
    
    loadVoices() {
        const voices = this.synth.getVoices();
        // Try to find an English voice
        this.voice = voices.find(v => v.lang === this.settings.language) || 
                    voices.find(v => v.lang.startsWith('en')) || 
                    voices[0];
    }
    
    // Load settings from API
    async loadSettings() {
        try {
            const result = await apiCall('notification_settings');
            if (result.success && result.data) {
                this.settings = {
                    enabled: result.data.voice_enabled === 1 || result.data.voice_enabled === true,
                    volume: parseFloat(result.data.voice_volume) || 1.0,
                    rate: parseFloat(result.data.voice_rate) || 1.0,
                    pitch: parseFloat(result.data.voice_pitch) || 1.0,
                    language: result.data.voice_language || 'en-US',
                    autoAnnounce: result.data.auto_announce === 1 || result.data.auto_announce === true
                };
            }
        } catch (error) {
            console.error('Error loading voice settings:', error);
        }
    }
    
    // Save settings to API
    async saveSettings() {
        try {
            const data = {
                user_id: 1,
                voice_enabled: this.settings.enabled,
                voice_volume: this.settings.volume,
                voice_rate: this.settings.rate,
                voice_pitch: this.settings.pitch,
                voice_language: this.settings.language,
                auto_announce: this.settings.autoAnnounce
            };
            await apiCall('notification_settings', 'PUT', data);
        } catch (error) {
            console.error('Error saving voice settings:', error);
        }
    }
    
    // Speak text
    speak(text, priority = 'medium') {
        if (!this.settings.enabled || !this.synth) {
            return;
        }
        
        // Add to queue based on priority
        this.notificationQueue.push({ text, priority });
        this.processQueue();
    }
    
    // Process notification queue
    processQueue() {
        if (this.isProcessingQueue || this.notificationQueue.length === 0) {
            return;
        }
        
        this.isProcessingQueue = true;
        
        // Sort by priority (critical > high > medium > low)
        const priorityOrder = { critical: 0, high: 1, medium: 2, low: 3 };
        this.notificationQueue.sort((a, b) => priorityOrder[a.priority] - priorityOrder[b.priority]);
        
        const next = this.notificationQueue.shift();
        this.speakNow(next.text, () => {
            this.isProcessingQueue = false;
            this.processQueue();
        });
    }
    
    // Actually speak the text
    speakNow(text, callback) {
        if (this.isSpeaking) {
            this.synth.cancel();
        }
        
        this.currentUtterance = new SpeechSynthesisUtterance(text);
        this.currentUtterance.voice = this.voice;
        this.currentUtterance.volume = this.settings.volume;
        this.currentUtterance.rate = this.settings.rate;
        this.currentUtterance.pitch = this.settings.pitch;
        this.currentUtterance.lang = this.settings.language;
        
        this.currentUtterance.onstart = () => {
            this.isSpeaking = true;
        };
        
        this.currentUtterance.onend = () => {
            this.isSpeaking = false;
            if (callback) callback();
        };
        
        this.currentUtterance.onerror = () => {
            this.isSpeaking = false;
            if (callback) callback();
        };
        
        this.synth.speak(this.currentUtterance);
    }
    
    // Stop speaking
    stop() {
        if (this.synth) {
            this.synth.cancel();
            this.isSpeaking = false;
            this.notificationQueue = [];
            this.isProcessingQueue = false;
        }
    }
    
    // Test voice
    testVoice() {
        this.speak('Hello! This is a test of the inventory management system voice announcement.');
    }
    
    // Update settings
    updateSettings(newSettings) {
        const normalizedSettings = {
            enabled: newSettings.enabled ?? newSettings.voice_enabled ?? this.settings.enabled,
            volume: newSettings.volume ?? newSettings.voice_volume ?? this.settings.volume,
            rate: newSettings.rate ?? newSettings.voice_rate ?? this.settings.rate,
            pitch: newSettings.pitch ?? newSettings.voice_pitch ?? this.settings.pitch,
            language: newSettings.language ?? newSettings.voice_language ?? this.settings.language,
            autoAnnounce: newSettings.autoAnnounce ?? newSettings.auto_announce ?? this.settings.autoAnnounce
        };

        this.settings = { ...this.settings, ...normalizedSettings };
        this.saveSettings();
        this.loadVoices();
    }
    
    // Get available voices
    getAvailableVoices() {
        return this.synth.getVoices();
    }
    
    // Check if speaking
    getIsSpeaking() {
        return this.isSpeaking;
    }
}

// Global instance
const aiVoice = new AIVoiceAnnouncer();

// Auto-announce notifications
async function checkAndAnnounceNotifications() {
    try {
        const result = await apiCall('notifications', 'GET', null, null, 'unread=true');
        if (result.success && result.data) {
            const settings = await apiCall('notification_settings');
            if (settings.success && settings.data && settings.data.auto_announce) {
                result.data.forEach(notification => {
                    if (!notification.voice_announced && notification.announcement_text) {
                        // Check if this notification type should be announced
                        let shouldAnnounce = true;
                        if (notification.notification_type === 'stock_low' && !settings.data.notify_stock_low) {
                            shouldAnnounce = false;
                        } else if (notification.notification_type === 'stock_out' && !settings.data.notify_stock_out) {
                            shouldAnnounce = false;
                        } else if (notification.notification_type === 'stock_restocked' && !settings.data.notify_stock_restocked) {
                            shouldAnnounce = false;
                        } else if (notification.notification_type === 'po_created' && !settings.data.notify_po_created) {
                            shouldAnnounce = false;
                        } else if (notification.notification_type === 'po_received' && !settings.data.notify_po_received) {
                            shouldAnnounce = false;
                        } else if (notification.notification_type === 'warehouse_alert' && !settings.data.notify_warehouse_alert) {
                            shouldAnnounce = false;
                        }
                        
                        if (shouldAnnounce) {
                            aiVoice.speak(notification.announcement_text, notification.priority);
                            // Mark as announced
                            apiCall('notifications', 'PUT', { id: notification.id, voice_announced: true });
                        }
                    }
                });
            }
        }
    } catch (error) {
        console.error('Error checking notifications:', error);
    }
}

// Check for new notifications every 30 seconds
setInterval(checkAndAnnounceNotifications, 30000);

// Initial check
setTimeout(checkAndAnnounceNotifications, 5000);
