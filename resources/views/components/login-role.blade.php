<div class="fixed bottom-6 right-[4.5rem] z-50" id="userInfo">
    <div class="flex items-center gap-2 bg-white/90 backdrop-blur-md rounded-2xl shadow-xl p-1 border border-white/20">
        <div class="flex items-center gap-2">
            <div
                class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-md">
                <i class="fas fa-user-astronaut text-white text-sm"></i>
            </div>
            <div class="hidden md:flex flex-col">
                @auth
                    <span class="text-gray-800 font-semibold text-xs leading-tight">Selamat Datang,</span>
                    <span class="text-gray-600 font-medium text-sm leading-tight">
                        {{ explode(' ', Auth::user()->name)[0] }}
                    </span>
                @else
                    <span class="text-gray-800 font-semibold text-xs leading-tight">Selamat Datang,</span>
                    <span class="text-gray-600 font-medium text-sm leading-tight">Tamu</span>
                @endauth
            </div>
        </div>

        <div class="w-px h-8 bg-gray-200 mx-1"></div>

        <button id="logoutBtn"
            class="group relative bg-red-500 hover:bg-red-600 text-white w-9 h-9 rounded-xl transition-all duration-300 hover:shadow-lg flex items-center justify-center"
            title="Logout">
            <i class="fas fa-sign-out-alt text-sm group-hover:rotate-12 transition-transform"></i>
            <span
                class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Keluar
            </span>
        </button>
    </div>
</div>
