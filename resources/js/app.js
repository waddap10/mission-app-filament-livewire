import './bootstrap';
import '../css/app.css';

// Wait for page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, checking Echo...');
    console.log('Echo available:', !!window.Echo);
    
    if (window.Echo) {
        const userId = document.querySelector('meta[name="user-id"]')?.content;
        console.log('User ID from meta:', userId);
        
        if (userId) {
            console.log(`Subscribing to channel: users.${userId}`);
            
            window.Echo.private(`users.${userId}`)
                .notification((notification) => {
                    console.log('🔔 Notification received:', notification);
                    
                    // Trigger Filament's notification system to refresh
                    window.dispatchEvent(new CustomEvent('database-notifications-updated'));
                });
        } else {
            console.log('No user ID found - user not authenticated?');
        }
    } else {
        console.log('Echo not available!');
    }
});