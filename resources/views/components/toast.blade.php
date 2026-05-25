<!-- Toast Notification Component -->
<div x-data="toastComponent()" class="fixed top-4 left-4 right-4 z-50 space-y-3 pointer-events-none sm:left-auto sm:right-4 flex flex-col items-center sm:items-end px-4">
    <template x-for="(toast, index) in toasts" :key="index">
        <div 
            x-show="toast.show"
            x-transition
            :class="toast.class"
            class="glass-card border p-4 rounded-xl flex items-start gap-3 pointer-events-auto shadow-glow-red max-w-sm w-full sm:w-auto">
            
            <!-- Icon -->
            <div class="flex-shrink-0 pt-0.5">
                <template x-if="toast.type === 'success'">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </template>
                <template x-if="toast.type === 'error'">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </template>
                <template x-if="toast.type === 'warning'">
                    <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v2m0-2h2m-2 0h-2m9-15a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </template>
                <template x-if="toast.type === 'info'">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </template>
                <template x-if="toast.type === 'loading'">
                    <svg class="w-5 h-5 text-blue-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </template>
            </div>

            <!-- Content -->
            <div class="flex-1">
                <h3 class="font-semibold" :class="toast.textClass" x-text="toast.title"></h3>
                <p class="text-sm text-white/70 mt-0.5" x-show="toast.message" x-text="toast.message"></p>
            </div>

            <!-- Close Button -->
            <button 
                @click="removeToast(index)" 
                class="flex-shrink-0 text-white/50 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </template>
</div>

<script>
function toastComponent() {
    return {
        toasts: [],
        
        add(type = 'info', title = 'Notification', message = '', duration = 4000) {
            const toast = {
                type,
                title,
                message,
                show: true,
                class: this.getToastClass(type),
                textClass: this.getTextClass(type)
            };

            this.toasts.push(toast);

            if (type !== 'loading' && duration > 0) {
                setTimeout(() => {
                    this.removeToast(this.toasts.length - 1);
                }, duration);
            }

            return toast;
        },

        removeToast(index) {
            this.toasts.splice(index, 1);
        },

        success(title, message = '', duration = 4000) {
            return this.add('success', title, message, duration);
        },

        error(title, message = '', duration = 4000) {
            return this.add('error', title, message, duration);
        },

        warning(title, message = '', duration = 4000) {
            return this.add('warning', title, message, duration);
        },

        info(title, message = '', duration = 4000) {
            return this.add('info', title, message, duration);
        },

        loading(title, message = '') {
            return this.add('loading', title, message, 0);
        },

        getToastClass(type) {
            const classes = {
                success: 'bg-green-500/10 border-green-500/30',
                error: 'bg-red-500/10 border-red-500/30',
                warning: 'bg-yellow-500/10 border-yellow-500/30',
                info: 'bg-blue-500/10 border-blue-500/30',
                loading: 'bg-blue-500/10 border-blue-500/30'
            };
            return classes[type] || classes.info;
        },

        getTextClass(type) {
            const classes = {
                success: 'text-green-400',
                error: 'text-red-400',
                warning: 'text-yellow-400',
                info: 'text-blue-400',
                loading: 'text-blue-400'
            };
            return classes[type] || classes.info;
        }
    };
}

// Global toast function
window.showToast = function(type = 'info', title = '', message = '', duration = 4000) {
    // Will be called from any component
    const event = new CustomEvent('show-toast', {
        detail: { type, title, message, duration }
    });
    window.dispatchEvent(event);
};
</script>
