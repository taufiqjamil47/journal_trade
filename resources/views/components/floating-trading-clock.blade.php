@props([
    'sessions' => [],
])

<div id="tradingClock"
    class="hidden lg:block fixed bottom-0 left-1/2 -translate-x-1/2 z-50 bg-white/90 dark:bg-gray-800/90 backdrop-blur-md rounded-t-2xl shadow-xl border border-white/20 dark:border-gray-700/50 px-4 py-1 transition-all duration-300">

    <!-- Header -->
    <div class="flex items-center justify-between gap-6">
        <div class="flex items-center gap-2">
            <div id="marketStatusDot" class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></div>
            <span id="marketStatusText" class="text-xs font-medium text-gray-600 dark:text-gray-400">Market Open</span>
        </div>
        <!-- Digital Clock -->
        <div class="text-center mb-1" id="clockDisplay">
            <span id="digitalTime"
                class="text-2xl font-mono font-bold text-gray-900 dark:text-white tracking-wider">00:00:00</span>
            <span id="ampmIndicator" class="text-xs font-medium text-gray-500 dark:text-gray-400 ml-1">AM</span>
            <div class="text-xs text-gray-400 dark:text-gray-500 mt-0.5" id="currentDate">{{ date('l, d M Y') }}</div>
        </div>
        <button id="toggleClock" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors">
            <i class="fas fa-chevron-down text-xs" id="clockToggleIcon"></i>
        </button>
    </div>

    <!-- Session Status -->
    <div id="sessionStatusContainer" class="space-y-1.5 max-h-40 overflow-y-auto scrollbar-thin">
        <!-- Session items akan di-render oleh JavaScript -->
    </div>
</div>

<style>
    #tradingClock {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    }

    #tradingClock:hover {
        box-shadow: 0 12px 48px rgba(0, 0, 0, 0.2);
    }

    .scrollbar-thin::-webkit-scrollbar {
        width: 3px;
    }

    .scrollbar-thin::-webkit-scrollbar-track {
        background: transparent;
    }

    .scrollbar-thin::-webkit-scrollbar-thumb {
        background: rgba(156, 163, 175, 0.3);
        border-radius: 10px;
    }

    .dark .scrollbar-thin::-webkit-scrollbar-thumb {
        background: rgba(75, 85, 99, 0.4);
    }

    .session-item {
        transition: all 0.2s ease;
        border-radius: 6px;
        padding: 4px 8px;
    }

    .session-item:hover {
        background: rgba(0, 0, 0, 0.05);
    }

    .dark .session-item:hover {
        background: rgba(255, 255, 255, 0.05);
    }

    /* Collapse animation */
    .clock-collapsed #sessionStatusContainer {
        max-height: 0 !important;
        opacity: 0;
        margin: 0;
        padding: 0;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .clock-collapsed #clockDisplay {
        margin-bottom: 0 !important;
    }

    .clock-collapsed #marketStatusText {
        font-size: 0.6rem;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sessions = @json($sessions);
        let clockInterval;
        let sessionCheckInterval;

        // DOM Elements
        const digitalTime = document.getElementById('digitalTime');
        const ampmIndicator = document.getElementById('ampmIndicator');
        const currentDate = document.getElementById('currentDate');
        const sessionContainer = document.getElementById('sessionStatusContainer');
        const marketStatusDot = document.getElementById('marketStatusDot');
        const marketStatusText = document.getElementById('marketStatusText');
        const toggleBtn = document.getElementById('toggleClock');
        const clockContainer = document.getElementById('tradingClock');
        const toggleIcon = document.getElementById('clockToggleIcon');

        // Toggle collapse
        let isCollapsed = localStorage.getItem('clockCollapsed') === 'true';
        if (isCollapsed) {
            clockContainer.classList.add('clock-collapsed');
            toggleIcon.className = 'fas fa-chevron-up text-xs';
        }

        toggleBtn.addEventListener('click', function() {
            isCollapsed = !isCollapsed;
            clockContainer.classList.toggle('clock-collapsed');
            toggleIcon.className = isCollapsed ? 'fas fa-chevron-up text-xs' :
                'fas fa-chevron-down text-xs';
            localStorage.setItem('clockCollapsed', isCollapsed);
        });

        // Update clock every second
        function updateClock() {
            const now = new Date();

            // Format time
            let hours = now.getHours();
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const ampm = hours >= 12 ? 'PM' : 'AM';

            // Convert to 12-hour format
            hours = hours % 12 || 12;
            const hoursStr = String(hours).padStart(2, '0');

            digitalTime.textContent = `${hoursStr}:${minutes}:${seconds}`;
            ampmIndicator.textContent = ampm;

            // Update date if changed
            const dateStr = now.toLocaleDateString('en-US', {
                weekday: 'long',
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
            if (currentDate.textContent !== dateStr) {
                currentDate.textContent = dateStr;
            }
        }

        // Check and update session status
        function updateSessions() {
            const now = new Date();
            const currentHour = now.getHours();
            const currentMinutes = now.getMinutes();
            const currentTimeMinutes = currentHour * 60 + currentMinutes;

            let activeSession = null;
            let nextSession = null;
            let sessionHTML = '';

            if (!sessions || sessions.length === 0) {
                sessionContainer.innerHTML = `
                    <div class="text-center text-xs text-gray-400 dark:text-gray-500 py-2">
                        <i class="fas fa-info-circle mr-1"></i> No sessions configured
                    </div>
                `;
                return;
            }

            // Sort sessions by start_hour
            const sortedSessions = [...sessions].sort((a, b) => a.start_hour - b.start_hour);

            // Determine current and next session
            for (let i = 0; i < sortedSessions.length; i++) {
                const session = sortedSessions[i];
                const startMinutes = session.start_hour * 60;
                const endMinutes = session.end_hour * 60;
                let isActive = false;

                // Handle overnight sessions (end_hour < start_hour)
                if (endMinutes < startMinutes) {
                    // Session spans overnight
                    if (currentTimeMinutes >= startMinutes || currentTimeMinutes < endMinutes) {
                        isActive = true;
                    }
                } else {
                    // Normal session
                    if (currentTimeMinutes >= startMinutes && currentTimeMinutes < endMinutes) {
                        isActive = true;
                    }
                }

                if (isActive) {
                    activeSession = session;
                    break;
                }
            }

            // Find next session if none active
            if (!activeSession) {
                for (let i = 0; i < sortedSessions.length; i++) {
                    const session = sortedSessions[i];
                    const startMinutes = session.start_hour * 60;
                    const endMinutes = session.end_hour * 60;

                    let nextStart = startMinutes;
                    if (nextStart <= currentTimeMinutes) {
                        if (endMinutes < startMinutes) {
                            // If session is overnight and we're past it, next is tomorrow
                            nextStart = startMinutes;
                        } else {
                            // If session is in the past, next is tomorrow
                            nextStart = startMinutes + 1440; // 24 hours
                        }
                    }

                    if (!nextSession || nextStart < nextSession.startMinutes) {
                        nextSession = {
                            session: session,
                            startMinutes: nextStart
                        };
                    }
                }
            }

            // Build session list HTML
            sortedSessions.forEach((session, index) => {
                const startMinutes = session.start_hour * 60;
                const endMinutes = session.end_hour * 60;
                const isActive = (activeSession && activeSession.id === session.id);
                const isOvernight = endMinutes < startMinutes;

                // Format time
                const startTime = formatTime(session.start_hour);
                let endTime = formatTime(session.end_hour);
                if (isOvernight) {
                    endTime = formatTime(session.end_hour) + ' (+1)';
                }

                // Progress bar for active session
                let progressBar = '';
                let progress = 0;
                if (isActive) {
                    let totalDuration = 0;
                    let elapsed = 0;

                    if (isOvernight) {
                        totalDuration = (24 - session.start_hour) + session.end_hour;
                        if (currentTimeMinutes >= startMinutes) {
                            elapsed = (currentTimeMinutes - startMinutes) / 60;
                        } else {
                            elapsed = (currentTimeMinutes + 1440 - startMinutes) / 60;
                        }
                    } else {
                        totalDuration = session.end_hour - session.start_hour;
                        elapsed = (currentTimeMinutes - startMinutes) / 60;
                    }

                    progress = Math.min(100, Math.max(0, (elapsed / totalDuration) * 100));

                    progressBar = `
                        <div class="w-full h-1 bg-gray-200 dark:bg-gray-700 rounded-full mt-1 overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-green-400 to-blue-500 rounded-full transition-all duration-1000" 
                                 style="width: ${progress}%"></div>
                        </div>
                    `;
                }

                sessionHTML += `
                    <div class="session-item flex items-center justify-between ${isActive ? 'bg-blue-50 dark:bg-blue-900/20' : ''}">
                        <div class="flex items-center gap-2 flex-1 min-w-0">
                            ${isActive ? '<i class="fas fa-play text-green-500 text-[10px]"></i>' : '<span class="w-2"></span>'}
                            <span class="text-xs font-medium truncate ${isActive ? 'text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300'}">
                                ${session.name}
                            </span>
                            <span class="text-[10px] text-gray-400 dark:text-gray-500 whitespace-nowrap">
                                ${startTime} - ${endTime}
                            </span>
                        </div>
                        ${isActive ? '<span class="text-[10px] font-medium text-green-600 dark:text-green-400 whitespace-nowrap">● Active</span>' : ''}
                    </div>
                    ${isActive ? progressBar : ''}
                `;
            });

            sessionContainer.innerHTML = sessionHTML;

            // Update market status
            if (activeSession) {
                marketStatusDot.className = 'w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse';
                marketStatusText.textContent = `Market Open - ${activeSession.name}`;
                marketStatusText.className = 'text-xs font-medium text-green-600 dark:text-green-400';
            } else {
                marketStatusDot.className = 'w-2.5 h-2.5 rounded-full bg-gray-400';
                marketStatusText.textContent = nextSession ? `Next: ${nextSession.session.name}` :
                    'Market Closed';
                marketStatusText.className = 'text-xs font-medium text-gray-500 dark:text-gray-400';
            }
        }

        // Helper function to format time
        function formatTime(hour) {
            const h = hour % 12 || 12;
            const ampm = hour >= 12 ? 'PM' : 'AM';
            return `${h}:00 ${ampm}`;
        }

        // Start the clock
        updateClock();
        updateSessions();

        clockInterval = setInterval(updateClock, 1000);
        sessionCheckInterval = setInterval(updateSessions, 10000); // Check every 10 seconds

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            clearInterval(clockInterval);
            clearInterval(sessionCheckInterval);
        });
    });
</script>
