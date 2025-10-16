<script>
document.addEventListener('DOMContentLoaded', function() {
    if (window.Echo && document.querySelector('meta[name="user-id"]')) {
        const userId = document.querySelector('meta[name="user-id"]').content;
        
        window.Echo.private(`users.${userId}`)
            .notification((notification) => {
                console.log('🔔 Notification received!', notification);
                
                // Method 1: Reload the entire page (most reliable but not elegant)
                // location.reload();
                
                // Method 2: Find and refresh all Livewire components
                setTimeout(() => {
                    if (window.Livewire) {
                        // Refresh all components on the page
                        window.Livewire.components.components.forEach(component => {
                            try {
                                component.$wire.$refresh();
                            } catch (e) {
                                console.log('Could not refresh component', e);
                            }
                        });
                    }
                }, 1000);
                
                // Method 3: Trigger Alpine event
                window.dispatchEvent(new CustomEvent('database-notifications-updated'));
            });
    }
});
</script>