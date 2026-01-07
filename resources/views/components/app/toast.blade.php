@props([
    'position' => 'bottom-right',
])

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle session flash messages
        @if (session('success'))
            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    type: 'success',
                    message: @json(session('success')),
                }
            }));
        @endif

        @if (session('error'))
            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    type: 'error',
                    message: @json(session('error')),
                }
            }));
        @endif

        @if (session('info'))
            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    type: 'info',
                    message: @json(session('info')),
                }
            }));
        @endif

        @if (session('warning'))
            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    type: 'warning',
                    message: @json(session('warning')),
                }
            }));
        @endif

        // Handle toast session data
        @if (session('toast'))
            window.dispatchEvent(new CustomEvent('notify', {
                detail: @json(session('toast'))
            }));
        @endif
    });
</script>
@endpush

@php
    // Menentukan posisi toast berdasarkan prop yang diterima
    $positions = [
        'top-right' => 'top-4 right-4',
        'top-left' => 'top-4 left-4',
        'bottom-right' => 'bottom-4 right-4',
        'bottom-left' => 'bottom-4 left-4',
    ];

    $positionClasses = $positions[$position] ?? $positions['top-right'];
@endphp

<div
    x-data="{
        notifications: [],
        add(e) {
            this.notifications.push({
                id: Date.now(),
                type: e.detail.type,
                message: e.detail.message,
                duration: e.detail.duration || 3000
            });
        },
        remove(notification) {
            this.notifications = this.notifications.filter(i => i.id !== notification.id);
        }
    }"
    @notify.window="add($event)"
    class="fixed z-50 {{ $positionClasses }} w-full md:max-w-sm"
    role="status"
    aria-live="polite"
>
    <template x-for="notification in notifications" :key="notification.id">
        <div
            x-data="{
                show: false,
                init() {
                    this.$nextTick(() => this.show = true);
                    setTimeout(() => this.transitionOut(), notification.duration);
                },
                transitionOut() {
                    this.show = false;
                    setTimeout(() => this.remove(notification), 300);
                }
            }"
            x-show="show"
            x-transition:enter="transform ease-out duration-300 transition"
            x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4"
            x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="bg-white border border-gray-100 rounded-lg shadow-lg overflow-hidden mt-3"
        >
            <div class="p-4">
                <div class="flex items-start">
                    <template x-if="notification.type === 'success'">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </template>
                    <template x-if="notification.type === 'error'">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </div>
                    </template>
                    <template x-if="notification.type === 'info'">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                        </div>
                    </template>
                    <template x-if="notification.type === 'warning'">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </div>
                    </template>
                    <div class="ml-3 w-0 flex-1">
                        <p 
                            x-text="notification.message"
                            class="text-sm font-medium text-gray-900"
                        ></p>
                    </div>
                    <div class="ml-4 flex flex-shrink-0">
                        <button
                            @click="transitionOut()"
                            type="button"
                            class="inline-flex rounded-md text-gray-400 hover:text-gray-500 focus:outline-none"
                        >
                            <span class="sr-only">Close</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
