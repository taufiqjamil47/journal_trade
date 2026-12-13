@extends('Layouts.index')
@section('title', __('trades.title'))
@section('content')
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <header class="mb-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-primary-600 dark:text-primary-400">
                        {{ __('trades.header_title') }}
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">{{ __('trades.header_subtitle') }}</p>
                </div>

                <!-- Navigation and Trader Info -->
                @include('components.navbar-selector')
            </div>
        </header>

        <!-- Success Alert -->
        @if (session('success'))
            <div
                class="bg-green-50 dark:bg-green-900/30 rounded-lg p-4 border border-green-200 dark:border-green-700/50 mb-6">
                <div class="flex items-center">
                    <div class="bg-green-100 dark:bg-green-500/20 p-2 rounded-lg mr-3">
                        <i class="fas fa-check-circle text-green-600 dark:text-green-400"></i>
                    </div>
                    <span class="text-green-800 dark:text-green-300 font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Quick Stats -->
        @if ($trades->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Win Rate Card -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="bg-green-100 dark:bg-green-500/20 p-3 rounded-lg mr-3">
                            <i class="fas fa-trophy text-green-600 dark:text-green-400 text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('trades.win_rate') }}</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $winrate }}%</p>
                        </div>
                    </div>
                </div>

                <!-- Total Trades Card -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="bg-blue-100 dark:bg-blue-500/20 p-3 rounded-lg mr-3">
                            <i class="fas fa-chart-line text-blue-600 dark:text-blue-400 text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('trades.total_trades') }}</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $trades->total() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Active Trades Card -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="bg-indigo-100 dark:bg-indigo-500/20 p-3 rounded-lg mr-3">
                            <i class="fas fa-coins text-indigo-600 dark:text-indigo-400 text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('trades.active_trades') }}</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">
                                {{ $trades->where('exit', null)->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Pending Trades Card -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="bg-amber-100 dark:bg-amber-500/20 p-3 rounded-lg mr-3">
                            <i class="fas fa-clock text-amber-600 dark:text-amber-400 text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('trades.pending_trades') }}</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">
                                {{ $trades->where('hasil', null)->where('exit', '==', null)->count() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- ===== BULK ACTION BAR ===== -->
        @if ($trades->count() > 0)
            <div id="bulkActionBar"
                class="hidden bg-gradient-to-r from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 rounded-xl border border-red-200 dark:border-red-700/50 p-4 mb-6 shadow-lg transition-all duration-300">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="text-red-600 dark:text-red-400">
                            <i class="fas fa-check-double text-lg"></i>
                        </span>
                        <span class="text-gray-700 dark:text-gray-300 font-medium">
                            {!! __('trades.selected_trades', ['count' => '<span id="selectedCount">0</span>']) !!}
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <button onclick="deselectAllTrades()"
                            class="px-4 py-2 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition-colors">
                            <i class="fas fa-times mr-2"></i>
                            {{ __('trades.deselect_all') }}
                        </button>
                        <button onclick="confirmBulkDelete()"
                            class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-colors shadow-md hover:shadow-lg">
                            <i class="fas fa-trash-alt mr-2"></i>
                            {{ __('trades.bulk_delete_btn') }}
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Table Container -->
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-lg mb-6">
            <!-- Table Header -->
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ __('trades.trade_list') }}</h2>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">
                            {{ __('trades.total_trades_count', ['count' => $trades->total()]) }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <!-- Sorting Dropdown -->
                        <div class="relative group flex-1 sm:flex-none min-w-[120px] z-40">
                            <button
                                class="w-full bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-gray-600 font-medium py-2 px-3 sm:px-4 rounded-lg flex items-center justify-center sm:justify-start text-sm sm:text-base">
                                <i class="fas fa-sort mr-1 sm:mr-2 text-gray-500 dark:text-gray-400"></i>
                                <span>{{ __('trades.sort') }}</span>
                                <i class="fas fa-chevron-down ml-1 sm:ml-2 text-xs text-gray-500 dark:text-gray-400"></i>
                            </button>
                            <!-- Dropdown -->
                            <div
                                class="absolute left-0 sm:left-auto sm:right-0 top-full mt-1 w-full sm:w-[12rem] bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-xl z-40 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                                <div class="py-2">
                                    <a href="{{ route('trades.index', ['sort_by' => 'date', 'order' => 'desc']) }}"
                                        class="block px-3 sm:px-4 py-2 sm:py-3 text-sm hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-300 flex items-center border-b border-gray-100 dark:border-gray-700">
                                        <i
                                            class="fas fa-calendar-alt mr-2 sm:mr-3 text-primary-500 w-4 sm:w-5 text-center"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-800 dark:text-gray-200">
                                                {{ __('trades.date') }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ __('trades.newest_first') }}</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('trades.index', ['sort_by' => 'date', 'order' => 'asc']) }}"
                                        class="block px-3 sm:px-4 py-2 sm:py-3 text-sm hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-300 flex items-center border-b border-gray-100 dark:border-gray-700">
                                        <i class="fas fa-calendar mr-2 sm:mr-3 text-primary-500 w-4 sm:w-5 text-center"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-800 dark:text-gray-200">
                                                {{ __('trades.date') }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ __('trades.oldest_first') }}</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('trades.index', ['sort_by' => 'id', 'order' => 'desc']) }}"
                                        class="block px-3 sm:px-4 py-2 sm:py-3 text-sm hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-300 flex items-center border-b border-gray-100 dark:border-gray-700">
                                        <i class="fas fa-hashtag mr-2 sm:mr-3 text-primary-500 w-4 sm:w-5 text-center"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-800 dark:text-gray-200">{{ __('trades.id') }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ __('trades.newest_first') }}</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('trades.index', ['sort_by' => 'id', 'order' => 'asc']) }}"
                                        class="block px-3 sm:px-4 py-2 sm:py-3 text-sm hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-300 flex items-center">
                                        <i class="fas fa-hashtag mr-2 sm:mr-3 text-primary-500 w-4 sm:w-5 text-center"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-800 dark:text-gray-200">{{ __('trades.id') }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ __('trades.oldest_first') }}</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Import/Export Group -->
                        <div class="relative group flex-1 sm:flex-none min-w-[120px] z-40">
                            <button
                                class="w-full bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-medium py-2 px-3 sm:px-4 rounded-lg flex items-center justify-center sm:justify-start text-sm sm:text-base transition-all shadow-md">
                                <i class="fas fa-exchange-alt mr-1 sm:mr-2"></i>
                                <span>{{ __('trades.data') }}</span>
                                <i class="fas fa-chevron-down ml-1 sm:ml-2 text-xs"></i>
                            </button>
                            <!-- Dropdown -->
                            <div
                                class="absolute left-0 sm:left-auto sm:right-0 top-full mt-1 w-full sm:w-80 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-xl z-40 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 overflow-y-auto max-h-[80vh]">
                                <div class="p-4 space-y-4">
                                    @if ($selectedAccount)
                                        <div
                                            class="bg-purple-50 dark:bg-purple-900/30 border border-purple-200 dark:border-purple-800 rounded-lg p-3">
                                            <p class="text-purple-800 dark:text-purple-300 text-sm flex items-center">
                                                <i class="fas fa-info-circle mr-2"></i>
                                                <span>Account :
                                                    <strong>{{ $selectedAccount->name }}</strong></span>
                                            </p>
                                        </div>
                                    @endif

                                    <!-- Import Section -->
                                    <div>
                                        <h4
                                            class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-3 flex items-center">
                                            <i class="fas fa-file-import mr-2 text-purple-500"></i>
                                            {{ __('trades.import_data') }}
                                        </h4>
                                        <form action="{{ route('trades.import.excel') }}" method="POST"
                                            enctype="multipart/form-data" class="space-y-3">
                                            @csrf
                                            <div>
                                                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                                                    class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 dark:file:bg-purple-900/30 dark:file:text-purple-300 dark:hover:file:bg-purple-900/50">
                                            </div>
                                            <button type="submit"
                                                class="w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-2.5 px-4 rounded-lg flex items-center justify-center text-sm">
                                                <i class="fas fa-upload mr-2"></i>
                                                {{ __('trades.upload_file') }}
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Export Section -->
                                    <div class="pt-2 border-t border-gray-200 dark:border-gray-700">
                                        <h4
                                            class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-3 flex items-center">
                                            <i class="fas fa-file-export mr-2 text-green-500"></i>
                                            {{ __('trades.export_data') }}
                                        </h4>
                                        <a href="{{ route('trades.export.excel') }}"
                                            class="block w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 px-4 rounded-lg flex items-center justify-center text-sm">
                                            <i class="fas fa-file-excel mr-2"></i>
                                            {{ __('trades.export_to_excel') }}
                                        </a>
                                    </div>

                                    <!-- PDF Reports Section -->
                                    <div class="pt-2 border-t border-gray-200 dark:border-gray-700">
                                        <h4
                                            class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-3 flex items-center">
                                            <i class="fas fa-file-pdf mr-2 text-red-500"></i>
                                            {{ __('trades.pdf_reports') }}
                                        </h4>
                                        <div class="grid grid-cols-2 gap-2">
                                            <a href="{{ route('trades.generate.pdf', ['type' => 'cover']) }}"
                                                class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-3 rounded-lg flex items-center justify-center text-sm">
                                                <i class="fas fa-file-alt mr-1"></i>
                                                {{ __('trades.cover_report') }}
                                            </a>
                                            <a href="{{ route('trades.generate.pdf', ['type' => 'complete']) }}"
                                                class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-3 rounded-lg flex items-center justify-center text-sm">
                                                <i class="fas fa-book mr-1"></i>
                                                {{ __('trades.complete_report') }}
                                            </a>
                                            <a href="{{ route('trades.preview.pdf') }}" target="_blank"
                                                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-3 rounded-lg flex items-center justify-center text-sm col-span-2">
                                                <i class="fas fa-eye mr-1"></i>
                                                {{ __('trades.preview_report') }}
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Date Range Report Section -->
                                    <div class="pt-2 border-t border-gray-200 dark:border-gray-700">
                                        <h4
                                            class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-3 flex items-center">
                                            <i class="fas fa-calendar-alt mr-2 text-green-500"></i>
                                            {{ __('trades.date_range_report') }}
                                        </h4>
                                        <form action="{{ route('trades.generate.pdf') }}" method="GET"
                                            class="space-y-3">
                                            <input type="hidden" name="type" value="range">
                                            <div>
                                                <label
                                                    class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('trades.start_date') }}</label>
                                                <input type="date" name="start_date" required
                                                    class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500">
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('trades.end_date') }}</label>
                                                <input type="date" name="end_date" required
                                                    class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500">
                                            </div>
                                            <button type="submit"
                                                class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 px-4 rounded-lg flex items-center justify-center text-sm">
                                                <i class="fas fa-file-pdf mr-2"></i>
                                                {{ __('trades.generate_report') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Management Actions -->
                        <div class="relative group flex-1 sm:flex-none min-w-[120px] z-20">
                            <button
                                class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white font-medium py-2 px-3 sm:px-4 rounded-lg flex items-center justify-center sm:justify-start text-sm sm:text-base transition-all shadow-md">
                                <i class="fas fa-tools mr-1 sm:mr-2"></i>
                                <span>{{ __('trades.manage') }}</span>
                                <i class="fas fa-chevron-down ml-1 sm:ml-2 text-xs"></i>
                            </button>
                            <!-- Dropdown -->
                            <div
                                class="absolute left-0 sm:left-auto sm:right-0 top-full mt-1 w-full sm:w-[14rem] bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-xl z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                                <div class="py-2">
                                    <a href="{{ route('trades.create') }}"
                                        class="block px-4 py-3 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/30 hover:text-blue-700 dark:hover:text-blue-300 flex items-center border-b border-gray-100 dark:border-gray-700">
                                        <i class="fas fa-plus-circle mr-3 text-blue-500 w-5 text-center"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-800 dark:text-gray-200">
                                                {{ __('trades.add_new_trade') }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ __('trades.create_new_entry') }}</div>
                                        </div>
                                    </a>
                                    <button onclick="quickClearAll()"
                                        class="w-full text-left px-4 py-3 text-sm hover:bg-red-50 dark:hover:bg-red-900/30 hover:text-red-700 dark:hover:text-red-300 flex items-center border-b border-gray-100 dark:border-gray-700">
                                        <i class="fas fa-trash-alt mr-3 text-red-500 w-5 text-center"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-800 dark:text-gray-200">
                                                {{ __('trades.clear_all_trades') }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ __('trades.remove_all_data') }}</div>
                                        </div>
                                    </button>
                                    <!-- Bulk Delete Option -->
                                    <button onclick="selectAllTrades()"
                                        class="w-full text-left px-4 py-3 text-sm hover:bg-purple-50 dark:hover:bg-purple-900/30 hover:text-purple-700 dark:hover:text-purple-300 flex items-center">
                                        <i class="fas fa-check-double mr-3 text-purple-500 w-5 text-center"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-800 dark:text-gray-200">
                                                {{ __('trades.select_all') }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ __('trades.bulk_delete') }}</div>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-max">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700">
                            <!-- ===== CHECKBOX HEADER ===== -->
                            <th class="py-4 px-4 text-left w-10">
                                <input type="checkbox" id="selectAllCheckbox" onclick="toggleAllCheckboxes(this)"
                                    class="w-4 h-4 rounded border-gray-300 dark:border-gray-600 text-primary-600 focus:ring-primary-500 dark:bg-gray-700 dark:checked:bg-primary-500 transition-colors">
                            </th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                #</th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                {{ __('trades.symbol') }}</th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                {{ __('trades.type') }}</th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                {{ __('trades.entry') }}</th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                SL</th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                TP</th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                {{ __('trades.timestamp') }}</th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                {{ __('trades.exit') }}</th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                P/L ($)</th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                {{ __('trades.result') }}</th>
                            <th
                                class="py-4 px-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                {{ __('trades.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($trades as $trade)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 trade-row"
                                data-trade-id="{{ $trade->id }}">
                                <!-- ===== CHECKBOX CELL ===== -->
                                <td class="py-4 px-4 w-10" onclick="event.stopPropagation()">
                                    <input type="checkbox"
                                        class="trade-checkbox w-4 h-4 rounded border-gray-300 dark:border-gray-600 text-primary-600 focus:ring-primary-500 dark:bg-gray-700 dark:checked:bg-primary-500 transition-colors"
                                        data-trade-id="{{ $trade->id }}" onchange="updateBulkActionBar()">
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full w-8 h-8 flex items-center justify-center text-sm font-medium">
                                        {{ ($trades->currentPage() - 1) * $trades->perPage() + $loop->iteration }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-medium text-sm text-gray-900 dark:text-white"
                                    onclick="window.location.href='{{ route('trades.show', $trade->id) }}?page={{ $trades->currentPage() }}'">
                                    {{ $trade->symbol->name }}
                                </td>
                                <td class="py-4 px-4"
                                    onclick="window.location.href='{{ route('trades.show', $trade->id) }}?page={{ $trades->currentPage() }}'">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $trade->type == 'buy' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-800' }}">
                                        {{ strtoupper($trade->type) }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-mono text-sm text-gray-900 dark:text-white"
                                    onclick="window.location.href='{{ route('trades.show', $trade->id) }}?page={{ $trades->currentPage() }}'">
                                    {{ format_price($trade->entry) }}</td>
                                <td class="py-4 px-4"
                                    onclick="window.location.href='{{ route('trades.show', $trade->id) }}?page={{ $trades->currentPage() }}'">
                                    <div class="font-mono text-sm text-red-600 dark:text-red-400">
                                        {{ format_price($trade->stop_loss) }}</div>
                                    <div class="text-xs text-red-500 dark:text-red-400/70">{{ $trade->sl_pips }} pips
                                    </div>
                                </td>
                                <td class="py-4 px-4"
                                    onclick="window.location.href='{{ route('trades.show', $trade->id) }}?page={{ $trades->currentPage() }}'">
                                    <div class="font-mono text-sm text-green-600 dark:text-green-400">
                                        {{ format_price($trade->take_profit) }}</div>
                                    <div class="text-xs text-green-500 dark:text-green-400/70">{{ $trade->tp_pips }} pips
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-sm text-gray-700 dark:text-gray-300 cursor-pointer"
                                    onclick="window.location.href='{{ route('trades.show', $trade->id) }}?page={{ $trades->currentPage() }}'">
                                    <div>{{ \Carbon\Carbon::parse($trade->timestamp)->format('d/m/Y H:i') }}</div>
                                    <div class="text-[10px] font-light text-gray-500 dark:text-gray-400 mt-0.5">
                                        {{ $trade->session }}
                                    </div>
                                </td>
                                <td class="py-4 px-4 font-mono"
                                    onclick="window.location.href='{{ route('trades.show', $trade->id) }}?page={{ $trades->currentPage() }}'">
                                    @if ($trade->exit)
                                        <div class="text-sm text-gray-900 dark:text-white">
                                            {{ format_price($trade->exit) }}</div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">{{ $trade->exit_pips }} pips
                                        </div>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-500 italic">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4"
                                    onclick="window.location.href='{{ route('trades.show', $trade->id) }}?page={{ $trades->currentPage() }}'">
                                    <span
                                        class="font-mono font-semibold px-2.5 py-1 rounded-lg text-sm pl-display {{ $trade->profit_loss >= 0 ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-800' }}"
                                        data-raw="{{ $trade->profit_loss ?? 0 }}">
                                        {{ $trade->profit_loss ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4"
                                    onclick="window.location.href='{{ route('trades.show', $trade->id) }}?page={{ $trades->currentPage() }}'">
                                    @if ($trade->hasil)
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $trade->hasil == 'win' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-800' }}">
                                            {{ strtoupper($trade->hasil) }}
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                            {{ __('trades.pending') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 w-[180px] min-w-[180px] max-w-[180px]">
                                    <div class="relative flex items-center h-10" onclick="event.stopPropagation()">
                                        <!-- Tombol utama dalam grid -->
                                        <div class="grid grid-cols-3 gap-2 w-full transition-transform duration-200">
                                            <a href="{{ route('trades.edit', ['id' => $trade->id, 'page' => request('page', 1)]) }}"
                                                class="bg-amber-100 hover:bg-amber-200 dark:bg-amber-900/30 dark:hover:bg-amber-900/50 text-amber-700 dark:text-amber-400 p-2 rounded-lg flex items-center justify-center"
                                                title="{{ __('trades.update_exit') }}">
                                                <i class="fas fa-edit text-sm"></i>
                                            </a>

                                            <a href="{{ route('trades.evaluate', ['id' => $trade->id, 'page' => request('page', 1)]) }}"
                                                class="bg-blue-100 hover:bg-blue-200 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-400 p-2 rounded-lg flex items-center justify-center"
                                                title="{{ __('trades.evaluate') }}">
                                                <i class="fas fa-chart-bar text-sm"></i>
                                            </a>

                                            <button
                                                onclick="confirmDeleteTrade(event, '{{ $trade->id }}', '{{ $trade->symbol->name }}', '{{ $trade->type }}')"
                                                class="bg-red-100 hover:bg-red-200 dark:bg-red-900/30 dark:hover:bg-red-900/50 text-red-700 dark:text-red-400 p-2 rounded-lg flex items-center justify-center"
                                                title="{{ __('trades.delete_trade') }}">
                                                <i class="fas fa-trash text-sm"></i>
                                            </button>
                                        </div>

                                        <!-- Tombol Duplicate -->
                                        <button onclick="duplicateTrade(event, {{ $trade->id }})"
                                            class="duplicate-btn absolute -left-8 top-1/2 -translate-y-1/2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-2 py-2 rounded-lg flex items-center justify-center transition-all duration-200 opacity-0 group-hover/row:opacity-100 group-hover/row:translate-x-0"
                                            title="{{ __('trades.duplicate_trade') }}">
                                            <i class="fas fa-copy text-sm mr-1"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="py-16 text-center">
                                    <div
                                        class="flex flex-col items-center justify-center text-gray-500 dark:text-gray-400 space-y-4">
                                        <div class="bg-gray-100 dark:bg-gray-700 rounded-full p-6">
                                            <i class="fas fa-chart-line text-4xl text-gray-400 dark:text-gray-500"></i>
                                        </div>
                                        <div class="space-y-2">
                                            <p class="text-lg font-medium text-gray-900 dark:text-white">
                                                {{ __('trades.no_trades_yet') }}</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                                {{ __('trades.start_by_adding_first_trade') }}</p>
                                        </div>
                                        <a href="{{ route('trades.create') }}"
                                            class="mt-4 bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-6 rounded-lg flex items-center shadow-md">
                                            <i class="fas fa-plus mr-2"></i>
                                            {{ __('trades.add_first_trade') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($trades->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $trades->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
        <div class="flex flex-col lg:flex-row gap-6 mb-6">
            <!-- Widget Forex Table (Kiri) -->
            <div
                class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 flex-1">
                <script type="module" src="https://widgets.tradingview-widget.com/w/en/tv-forex-table.js"></script>

                <tv-forex-table currencies="EUR,USD,GBP,AUD,JPY,CAD" theme="dark" transparent
                    style="width: auto; height: auto"></tv-forex-table>
            </div>

            <!-- Widget Advanced Chart (Kanan) -->
            <div
                class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 flex-1">
                <script type="module" src="https://widgets.tradingview-widget.com/w/en/tv-advanced-chart.js"></script>

                <tv-advanced-chart symbol="FOREXCOM:GBPUSD" allow-symbol-change hide-top-toolbar></tv-advanced-chart>
            </div>
        </div>
    </div>

    <!-- Translations for JavaScript -->
    <script>
        const translations = {
            clear_all_trades: "{{ __('trades.clear_all_trades') }}",
            clear_all_warning: "{{ __('trades.clear_all_warning') }}",
            cannot_be_undone: "{{ __('trades.cannot_be_undone') }}",
            will_be_deleted: "{{ __('trades.will_be_deleted') }}",
            trading_records: "{{ __('trades.trading_records') }}",
            all_performance_stats: "{{ __('trades.all_performance_stats') }}",
            all_rule_associations: "{{ __('trades.all_rule_associations') }}",
            complete_trading_history: "{{ __('trades.complete_trading_history') }}",
            to_confirm_type: "{{ __('trades.to_confirm_type') }}",
            please_type_confirmation: "{{ __('trades.please_type_confirmation') }}",
            clear_all_trades_btn: "{{ __('trades.clear_all_trades_btn') }}",
            cancel_btn: "{{ __('trades.cancel_btn') }}",
            cleaning_trades: "{{ __('trades.cleaning_trades') }}",
            deleting_records: "{{ __('trades.deleting_records') }}",
            please_dont_close: "{{ __('trades.please_dont_close') }}",
            success: "{{ __('trades.success') }}",
            all_trades_deleted: "{{ __('trades.all_trades_deleted') }}",
            page_will_reload: "{{ __('trades.page_will_reload') }}",
            reload_now: "{{ __('trades.reload_now') }}",
            no_data: "{{ __('trades.no_data') }}",
            no_trades_to_clear: "{{ __('trades.no_trades_to_clear') }}",
            connection_error: "{{ __('trades.connection_error') }}",
            please_check_connection: "{{ __('trades.please_check_connection') }}",

            bulk_delete: "{{ __('trades.bulk_delete') }}",
            bulk_delete_title: "{{ __('trades.bulk_delete_title') }}",
            bulk_delete_warning: "{{ __('trades.bulk_delete_warning') }}",
            bulk_delete_confirmation: "{{ __('trades.bulk_delete_confirmation') }}",
            bulk_delete_btn: "{{ __('trades.bulk_delete_btn') }}",
            bulk_delete_success: "{{ __('trades.bulk_delete_success') }}",
            select_trades: "{{ __('trades.select_trades') }}",
            select_at_least_one: "{{ __('trades.select_at_least_one') }}",
            selected_trades: "{{ __('trades.selected_trades') }}",
            select_all: "{{ __('trades.select_all') }}",
            deselect_all: "{{ __('trades.deselect_all') }}",
            no_trades_selected: "{{ __('trades.no_trades_selected') }}",
            please_select_trades: "{{ __('trades.please_select_trades') }}",
            bulk_delete_confirmation_text: "{{ __('trades.bulk_delete_confirmation_text') }}",
        };

        const deleteTranslations = {
            delete_trade: "{{ __('trades.delete_trade') }}",
            action_cannot_undone: "{{ __('trades.action_cannot_undone') }}",
            trade_to_be_deleted: "{{ __('trades.trade_to_be_deleted') }}",
            to_confirm_type_exact: "{{ __('trades.to_confirm_type_exact') }}",
            please_type_confirmation_exact: "{{ __('trades.please_type_confirmation_exact') }}",
            delete_trade_btn: "{{ __('trades.delete_trade_btn') }}",
            deleting_trade: "{{ __('trades.deleting_trade') }}",
            trade_deleted_success: "{{ __('trades.trade_deleted_success') }}",
            page_will_reload_shortly: "{{ __('trades.page_will_reload_shortly') }}",
            failed_delete_trade: "{{ __('trades.failed_delete_trade') }}",
            please_try_again: "{{ __('trades.please_try_again') }}"
        };
    </script>

    <!-- Dropdown Functionality -->
    <script>
        // Basic Dropdown functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Sort dropdown
            const sortDropdownButton = document.getElementById('sortDropdownButton');
            const sortDropdown = document.getElementById('sortDropdown');

            // Import dropdown
            const importDropdownButton = document.getElementById('importDropdownButton');
            const importDropdown = document.getElementById('importDropdown');

            // Toggle sort dropdown
            sortDropdownButton.addEventListener('click', function(e) {
                e.stopPropagation();
                sortDropdown.classList.toggle('hidden');
                importDropdown.classList.add('hidden');
            });

            // Toggle import dropdown
            importDropdownButton.addEventListener('click', function(e) {
                e.stopPropagation();
                importDropdown.classList.toggle('hidden');
                sortDropdown.classList.add('hidden');
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(event) {
                if (!sortDropdownButton.contains(event.target) && !sortDropdown.contains(event.target)) {
                    sortDropdown.classList.add('hidden');
                }

                if (!importDropdownButton.contains(event.target) && !importDropdown.contains(event
                        .target)) {
                    importDropdown.classList.add('hidden');
                }
            });

            // Prevent dropdown close when clicking inside
            [sortDropdown, importDropdown].forEach(dropdown => {
                dropdown.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            });
        });
    </script>

    <!-- Quick Clear All Trades Function -->
    <script>
        function quickClearAll() {
            // Get current trade count for selected account only
            const selectedAccountId = {{ session('selected_account_id') ?? 1 }};
            const tradeCount = {{ $trades->total() }};
            const selectedAccountName = "{{ $selectedAccount->name ?? 'Unknown' }}";

            if (tradeCount === 0) {
                Swal.fire({
                    icon: 'info',
                    title: translations.no_data,
                    text: translations.no_trades_to_clear,
                    confirmButtonColor: '#3085d6'
                });
                return;
            }

            Swal.fire({
                title: '🚨 ' + translations.clear_all_trades + '?',
                html: `
                        <div class="text-left text-sm">
                            <p class="text-red-400 mb-3 font-bold">${translations.cannot_be_undone}!</p>
                            <div class="bg-blue-900/20 p-3 rounded mb-4 border border-blue-700/30">
                                <p class="text-blue-300 text-xs"><i class="fas fa-info-circle mr-1"></i>Akun yang dipilih: <strong>${selectedAccountName}</strong></p>
                            </div>
                            <div class="bg-red-900/20 p-4 rounded-lg mb-4 border border-red-700/30">
                                <p class="font-bold mb-2 text-red-300">${translations.will_be_deleted}:</p>
                                <ul class="space-y-1 text-gray-300">
                                    <li class="flex items-center">
                                        <i class="fas fa-trash text-red-500 mr-2 text-xs"></i>
                                        <span><strong>${tradeCount}</strong> ${translations.trading_records} (akun ini saja)</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-chart-bar text-red-500 mr-2 text-xs"></i>
                                        <span>${translations.all_performance_stats}</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-link text-red-500 mr-2 text-xs"></i>
                                        <span>${translations.all_rule_associations}</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-history text-red-500 mr-2 text-xs"></i>
                                        <span>${translations.complete_trading_history}</span>
                                    </li>
                                </ul>
                            </div>
                            <p class="text-gray-300 mb-2">${translations.to_confirm_type}:</p>
                            <div class="bg-dark-800/50 p-3 rounded-lg mb-3">
                                <code class="text-red-400 font-mono font-bold">DELETE_ALL_TRADES</code>
                            </div>
                            <input type="text" 
                                id="quickConfirm" 
                                class="swal2-input w-full" 
                                placeholder="${translations.please_type_confirmation}..."
                                autocomplete="off">
                        </div>
                    `,
                icon: 'warning',
                iconColor: '#ef4444',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-broom mr-2"></i>' + translations.clear_all_trades_btn,
                cancelButtonText: '<i class="fas fa-times mr-2"></i>' + translations.cancel_btn,
                showLoaderOnConfirm: true,
                allowOutsideClick: () => !Swal.isLoading(),
                reverseButtons: true,
                customClass: {
                    popup: 'bg-gray-800 border border-red-700/30',
                    title: 'text-red-300',
                    htmlContainer: 'text-left',
                    confirmButton: 'hover:bg-red-700',
                    cancelButton: 'hover:bg-gray-700'
                },
                preConfirm: () => {
                    const confirmInput = document.getElementById('quickConfirm');
                    const typedValue = confirmInput.value.trim();

                    if (typedValue !== 'DELETE_ALL_TRADES') {
                        Swal.showValidationMessage(
                            `<div class="text-red-400 text-sm">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    ${translations.please_type_confirmation} <code class="bg-red-900/30 px-1 py-0.5 rounded">DELETE_ALL_TRADES</code>
                </div>`
                        );
                        return false;
                    }
                    return {
                        confirmation: typedValue
                    };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    // Show loading with custom message
                    Swal.fire({
                        title: translations.cleaning_trades + '...',
                        html: `
                <div class="text-center">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-red-500 mb-4"></div>
                    <p class="text-gray-400">${translations.deleting_records.replace(':count', tradeCount)}</p>
                    <p class="text-xs text-gray-500 mt-2">${translations.please_dont_close}</p>
                </div>
            `,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });

                    // Submit via AJAX
                    fetch('{{ route('trades.clear-all') }}', {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify(result.value)
                        })
                        .then(async response => {
                            const contentType = response.headers.get('content-type');
                            if (contentType && contentType.includes('application/json')) {
                                return response.json();
                            }

                            const text = await response.text();
                            throw new Error(`Server returned: ${text.substring(0, 100)}...`);
                        })
                        .then(data => {
                            if (data.success) {
                                // SUCCESS - Show success message
                                Swal.fire({
                                    icon: 'success',
                                    iconColor: '#10b981',
                                    title: translations.success + '!',
                                    html: `
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-green-500/20 rounded-full mb-4">
                                <i class="fas fa-check text-green-500 text-2xl"></i>
                            </div>
                            <p class="text-green-400 font-bold text-lg mb-2">${data.message}</p>
                            <p class="text-gray-400 text-sm">${translations.all_trades_deleted}</p>
                            <p class="text-gray-500 text-xs mt-2">${translations.page_will_reload}</p>
                        </div>
                    `,
                                    showConfirmButton: true,
                                    confirmButtonText: '<i class="fas fa-sync-alt mr-2"></i>' +
                                        translations.reload_now,
                                    confirmButtonColor: '#10b981',
                                    timer: 5000,
                                    timerProgressBar: true,
                                    willClose: () => {
                                        location.reload();
                                    }
                                }).then((reloadResult) => {
                                    if (reloadResult.isConfirmed) {
                                        location.reload();
                                    }
                                });
                            } else {
                                // SERVER RETURNED ERROR
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    html: `
                        <div class="text-left">
                            <p class="text-red-400 mb-3">${data.message}</p>
                            ${data.error ? `<p class="text-gray-500 text-xs mb-2">${data.error}</p>` : ''}
                            <p class="text-gray-400 text-sm mt-3">${translations.please_check_connection}</p>
                        </div>
                    `,
                                    confirmButtonColor: '#d33'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Clear All Error:', error);

                            Swal.fire({
                                icon: 'error',
                                title: translations.connection_error,
                                html: `
                    <div class="text-left">
                        <p class="text-red-400 mb-3">${translations.connection_error}</p>
                        <p class="text-gray-500 text-xs mb-2">${error.message}</p>
                        <p class="text-gray-400 text-sm mt-3">${translations.please_check_connection}</p>
                    </div>
                `,
                                confirmButtonColor: '#d33'
                            });
                        });
                }
            });
        }

        // Add real-time validation
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('input', function(e) {
                if (e.target.id === 'quickConfirm' && e.target.value.trim() === 'DELETE_ALL_TRADES') {
                    e.target.style.borderColor = '#10b981';
                    e.target.style.boxShadow = '0 0 0 1px rgba(16, 185, 129, 0.2)';
                } else if (e.target.id === 'quickConfirm') {
                    e.target.style.borderColor = '#ef4444';
                    e.target.style.boxShadow = '0 0 0 1px rgba(239, 68, 68, 0.2)';
                }
            });
        });
    </script>

    <!-- Dropdown Function -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const actionsDropdownButton = document.getElementById('actionsDropdownButton');
            const actionsDropdown = document.getElementById('actionsDropdown');

            if (actionsDropdownButton && actionsDropdown) {
                actionsDropdownButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    actionsDropdown.classList.toggle('hidden');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!actionsDropdown.contains(e.target) && !actionsDropdownButton.contains(e.target)) {
                        actionsDropdown.classList.add('hidden');
                    }
                });
            }
        });
    </script>

    <!-- Delete Trade Function -->
    <script>
        function confirmDeleteTrade(event, tradeId, symbol, type) {
            // Hentikan event bubbling
            event.stopPropagation();
            event.preventDefault();

            const tradeType = type === 'buy' ? 'BUY' : 'SELL';

            Swal.fire({
                title: deleteTranslations.delete_trade + '?',
                html: `
                    <div class="text-left text-sm">
                        <p class="text-red-400 mb-3 font-bold">${deleteTranslations.action_cannot_undone}!</p>
                        <div class="bg-red-900/20 p-4 rounded-lg mb-4 border border-red-700/30">
                            <p class="font-bold mb-2 text-red-300">${deleteTranslations.trade_to_be_deleted}:</p>
                            <ul class="space-y-2 text-gray-300">
                                <li class="flex items-center">
                                    <i class="fas fa-hashtag text-red-500 mr-2 text-xs"></i>
                                    <span>ID: <strong>${tradeId}</strong></span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-chart-simple text-red-500 mr-2 text-xs"></i>
                                    <span>Symbol: <strong>${symbol}</strong></span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-exchange-alt text-red-500 mr-2 text-xs"></i>
                                    <span>Type: <span class="font-bold ${type === 'buy' ? 'text-green-400' : 'text-red-400'}">${tradeType}</span></span>
                                </li>
                            </ul>
                        </div>
                        <p class="text-gray-300 mb-2">${deleteTranslations.to_confirm_type_exact}:</p>
                        <div class="bg-dark-800/50 p-3 rounded-lg mb-3">
                            <code class="text-red-400 font-mono font-bold">DELETE_TRADE_${tradeId}</code>
                        </div>
                        <input type="text" 
                            id="deleteConfirm_${tradeId}" 
                            class="swal2-input w-full" 
                            placeholder="${deleteTranslations.please_type_confirmation_exact}..."
                            autocomplete="off">
                    </div>
                `,
                icon: 'warning',
                iconColor: '#ef4444',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-trash mr-2"></i>' + deleteTranslations.delete_trade_btn,
                cancelButtonText: '<i class="fas fa-times mr-2"></i>' + translations.cancel_btn,
                showLoaderOnConfirm: true,
                allowOutsideClick: () => !Swal.isLoading(),
                reverseButtons: true,
                customClass: {
                    popup: 'bg-gray-800 border border-red-700/30',
                    title: 'text-red-300',
                    htmlContainer: 'text-left',
                    confirmButton: 'hover:bg-red-700',
                    cancelButton: 'hover:bg-gray-700'
                },
                preConfirm: () => {
                    const confirmInput = document.getElementById(`deleteConfirm_${tradeId}`);
                    const typedValue = confirmInput.value.trim();
                    const expectedText = `DELETE_TRADE_${tradeId}`;

                    if (typedValue !== expectedText) {
                        Swal.showValidationMessage(
                            `<div class="text-red-400 text-sm">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    ${deleteTranslations.please_type_confirmation_exact} <code class="bg-red-900/30 px-1 py-0.5 rounded">${expectedText}</code>
                </div>`
                        );
                        return false;
                    }
                    return {
                        trade_id: tradeId,
                        confirmation: typedValue
                    };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    // Show loading
                    Swal.fire({
                        title: deleteTranslations.deleting_trade + '...',
                        html: `
                <div class="text-center">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-red-500 mb-4"></div>
                    <p class="text-gray-400">${deleteTranslations.deleting_trade.replace(':symbol', symbol)}</p>
                </div>
            `,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });

                    // AJAX request to delete
                    fetch(`/trades/${tradeId}/delete`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify(result.value)
                        })
                        .then(async response => {
                            const contentType = response.headers.get('content-type');
                            if (contentType && contentType.includes('application/json')) {
                                return response.json();
                            }
                            return response.text();
                        })
                        .then(data => {
                            if (data && data.success) {
                                // SUCCESS
                                Swal.fire({
                                    icon: 'success',
                                    iconColor: '#10b981',
                                    title: deleteTranslations.success + '!',
                                    html: `
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-green-500/20 rounded-full mb-4">
                                <i class="fas fa-check text-green-500 text-2xl"></i>
                            </div>
                            <p class="text-green-400 font-bold text-lg mb-2">${deleteTranslations.trade_deleted_success}</p>
                            <p class="text-gray-400 text-sm">${deleteTranslations.page_will_reload_shortly}</p>
                        </div>
                    `,
                                    showConfirmButton: true,
                                    confirmButtonText: '<i class="fas fa-sync-alt mr-2"></i>' +
                                        translations.reload_now,
                                    confirmButtonColor: '#10b981',
                                    timer: 3000,
                                    timerProgressBar: true,
                                    willClose: () => {
                                        location.reload();
                                    }
                                }).then((reloadResult) => {
                                    if (reloadResult.isConfirmed) {
                                        location.reload();
                                    }
                                });
                            } else {
                                // ERROR
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    html: `
                        <div class="text-left">
                            <p class="text-red-400 mb-3">${data.message || deleteTranslations.failed_delete_trade}</p>
                            <p class="text-gray-400 text-sm mt-3">${deleteTranslations.please_try_again}</p>
                        </div>
                    `,
                                    confirmButtonColor: '#d33'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Delete Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: translations.connection_error,
                                html: `
                    <div class="text-left">
                        <p class="text-red-400 mb-3">${translations.connection_error}</p>
                        <p class="text-gray-400 text-sm mt-3">${translations.please_check_connection}</p>
                    </div>
                `,
                                confirmButtonColor: '#d33'
                            });
                        });
                }
            });
        }

        // Real-time validation for delete confirmation
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('input', function(e) {
                if (e.target.id && e.target.id.startsWith('deleteConfirm_')) {
                    const tradeId = e.target.id.replace('deleteConfirm_', '');
                    const expectedText = `DELETE_TRADE_${tradeId}`;

                    if (e.target.value.trim() === expectedText) {
                        e.target.style.borderColor = '#10b981';
                        e.target.style.boxShadow = '0 0 0 1px rgba(16, 185, 129, 0.2)';
                    } else {
                        e.target.style.borderColor = '#ef4444';
                        e.target.style.boxShadow = '0 0 0 1px rgba(239, 68, 68, 0.2)';
                    }
                }
            });
        });
    </script>

    <!-- BULK DELETE JAVASCRIPT -->
    <script>
        /**
         * Update Bulk Action Bar berdasarkan checkbox yang dipilih
         */
        function updateBulkActionBar() {
            const checkboxes = document.querySelectorAll('.trade-checkbox:checked');
            const count = checkboxes.length;
            const bar = document.getElementById('bulkActionBar');
            const selectedCount = document.getElementById('selectedCount');

            if (count > 0) {
                bar.classList.remove('hidden');
                selectedCount.textContent = count;
            } else {
                bar.classList.add('hidden');
            }

            // Update "Select All" checkbox state
            const allCheckboxes = document.querySelectorAll('.trade-checkbox');
            const checkedCheckboxes = document.querySelectorAll('.trade-checkbox:checked');
            const selectAll = document.getElementById('selectAllCheckbox');

            if (allCheckboxes.length === checkedCheckboxes.length && allCheckboxes.length > 0) {
                selectAll.checked = true;
                selectAll.indeterminate = false;
            } else if (checkedCheckboxes.length > 0) {
                selectAll.checked = false;
                selectAll.indeterminate = true;
            } else {
                selectAll.checked = false;
                selectAll.indeterminate = false;
            }
        }

        /**
         * Toggle all checkboxes
         */
        function toggleAllCheckboxes(selectAll) {
            const checkboxes = document.querySelectorAll('.trade-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = selectAll.checked;
            });
            updateBulkActionBar();
        }

        /**
         * Select all trades (triggered from dropdown)
         */
        function selectAllTrades() {
            const checkboxes = document.querySelectorAll('.trade-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = true;
            });
            updateBulkActionBar();

            // Scroll to top of table
            document.querySelector('.table-container')?.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        /**
         * Deselect all trades
         */
        function deselectAllTrades() {
            const checkboxes = document.querySelectorAll('.trade-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = false;
            });
            updateBulkActionBar();
        }

        /**
         * Confirm and execute bulk delete
         */
        function confirmBulkDelete() {
            const selectedCheckboxes = document.querySelectorAll('.trade-checkbox:checked');
            const selectedIds = Array.from(selectedCheckboxes).map(cb => parseInt(cb.dataset.tradeId));
            const count = selectedIds.length;

            if (count === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: translations.select_trades,
                    text: translations.select_at_least_one,
                    confirmButtonColor: '#3085d6'
                });
                return;
            }

            // Get selected trade info for display
            const selectedRows = document.querySelectorAll('.trade-checkbox:checked');
            let tradeDetails = '';
            selectedRows.forEach((cb, index) => {
                const row = cb.closest('tr');
                if (row) {
                    const symbol = row.querySelector('td:nth-child(3)')?.textContent?.trim() || 'Unknown';
                    const type = row.querySelector('td:nth-child(4) span')?.textContent?.trim() || '?';
                    tradeDetails += `
                        <div class="flex items-center gap-2 text-sm py-1 border-b border-gray-700/30">
                            <span class="text-gray-400 w-6 text-right">${index + 1}.</span>
                            <span class="font-medium text-gray-200">${symbol}</span>
                            <span class="text-xs ${type === 'BUY' ? 'text-green-400' : 'text-red-400'}">${type}</span>
                            <span class="text-gray-500 text-xs">(ID: ${cb.dataset.tradeId})</span>
                        </div>
                    `;
                }
            });

            const confirmationCode = `BULK_DELETE_${count}`;

            Swal.fire({
                title: '🚨 ' + translations.bulk_delete_title + '?',
                html: `
                    <div class="text-left text-sm">
                        <p class="text-red-400 mb-3 font-bold">⚠️ ${translations.bulk_delete_warning.replace(':count', count)}</p>
                        <div class="bg-red-900/20 p-4 rounded-lg mb-4 border border-red-700/30 max-h-40 overflow-y-auto">
                            ${tradeDetails}
                        </div>
                        <p class="text-gray-300 mb-3">${translations.bulk_delete_confirmation_text}</p>
                        <div class="bg-dark-800/50 p-3 rounded-lg mb-3">
                            <code class="text-red-400 font-mono font-bold text-lg">${confirmationCode}</code>
                        </div>
                        <p class="text-gray-400 text-xs">${translations.bulk_delete_confirmation.replace(':count', count)}</p>
                        <input type="text" 
                               id="bulkDeleteConfirmInput" 
                               class="swal2-input w-full mt-3" 
                               placeholder="${translations.please_type_confirmation}..."
                               autocomplete="off">
                    </div>
                `,
                icon: 'warning',
                iconColor: '#ef4444',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-trash-alt mr-2"></i>' + translations.bulk_delete_btn,
                cancelButtonText: '<i class="fas fa-times mr-2"></i>' + translations.cancel_btn,
                showLoaderOnConfirm: true,
                allowOutsideClick: () => !Swal.isLoading(),
                reverseButtons: true,
                customClass: {
                    popup: 'bg-gray-800 border border-red-700/30',
                    title: 'text-red-300',
                    htmlContainer: 'text-left',
                    confirmButton: 'hover:bg-red-700',
                    cancelButton: 'hover:bg-gray-700'
                },
                preConfirm: () => {
                    const input = document.getElementById('bulkDeleteConfirmInput');
                    const typed = input?.value?.trim() || '';

                    if (typed !== confirmationCode) {
                        Swal.showValidationMessage(
                            `<div class="text-red-400 text-sm">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                ${translations.please_type_confirmation} <code class="bg-red-900/30 px-1 py-0.5 rounded">${confirmationCode}</code>
                            </div>`
                        );
                        return false;
                    }

                    return {
                        ids: selectedIds,
                        confirmation: typed
                    };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    // Show loading
                    Swal.fire({
                        title: 'Menghapus ' + count + ' trade...',
                        html: `
                            <div class="text-center">
                                <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-red-500 mb-4"></div>
                                <p class="text-gray-400">Mohon tunggu, sedang menghapus ${count} trade...</p>
                            </div>
                        `,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });

                    // Execute bulk delete
                    fetch('{{ route('trades.bulk-delete') }}', {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify(result.value)
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    iconColor: '#10b981',
                                    title: '✅ Berhasil!',
                                    html: `
                                    <div class="text-center">
                                        <div class="inline-flex items-center justify-center w-16 h-16 bg-green-500/20 rounded-full mb-4">
                                            <i class="fas fa-check text-green-500 text-2xl"></i>
                                        </div>
                                        <p class="text-green-400 font-bold text-lg">${data.message}</p>
                                        <p class="text-gray-400 text-sm mt-2">Halaman akan di-reload...</p>
                                    </div>
                                `,
                                    showConfirmButton: false,
                                    timer: 2000,
                                    timerProgressBar: true,
                                    willClose: () => {
                                        location.reload();
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    html: `
                                    <div class="text-left">
                                        <p class="text-red-400">${data.message || 'Terjadi kesalahan'}</p>
                                    </div>
                                `,
                                    confirmButtonColor: '#d33'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Bulk Delete Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Koneksi Error',
                                html: `
                                <div class="text-left">
                                    <p class="text-red-400">Gagal terhubung ke server</p>
                                    <p class="text-gray-400 text-sm mt-2">${error.message}</p>
                                </div>
                            `,
                                confirmButtonColor: '#d33'
                            });
                        });
                }
            });
        }

        // Real-time validation for bulk delete confirmation input
        document.addEventListener('DOMContentLoaded', function() {
            // Add input validation styling
            document.addEventListener('input', function(e) {
                if (e.target.id === 'bulkDeleteConfirmInput') {
                    const count = document.querySelectorAll('.trade-checkbox:checked').length;
                    const expected = `BULK_DELETE_${count}`;

                    if (e.target.value.trim() === expected) {
                        e.target.style.borderColor = '#10b981';
                        e.target.style.boxShadow = '0 0 0 2px rgba(16, 185, 129, 0.3)';
                    } else {
                        e.target.style.borderColor = '#ef4444';
                        e.target.style.boxShadow = '0 0 0 2px rgba(239, 68, 68, 0.3)';
                    }
                }
            });

            // Initialize bulk action bar state
            updateBulkActionBar();
        });

        // Keyboard shortcut: Ctrl+A to select all (only when not in input/textarea)
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'a') {
                const activeElement = document.activeElement;
                if (activeElement && (activeElement.tagName === 'INPUT' || activeElement.tagName === 'TEXTAREA' ||
                        activeElement.tagName === 'SELECT')) {
                    return;
                }
                e.preventDefault();
                selectAllTrades();
            }
        });
    </script>

    <!-- Duplicate Trade Function -->
    <script>
        // Fungsi untuk duplicate trade
        function duplicateTrade(event, tradeId) {
            event.stopPropagation();
            event.preventDefault();

            Swal.fire({
                title: '{{ __('trades.duplicate_trade') }}?',
                text: '{{ __('trades.duplicate_confirmation') }}',
                icon: 'question',
                iconColor: '#8b5cf6',
                showCancelButton: true,
                confirmButtonColor: '#8b5cf6',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-copy mr-2"></i>{{ __('trades.duplicate') }}',
                cancelButtonText: '<i class="fas fa-times mr-2"></i>{{ __('trades.cancel_btn') }}',
                showLoaderOnConfirm: true,
                customClass: {
                    popup: 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-purple-700/30',
                    title: 'text-purple-300',
                },
                preConfirm: () => {
                    return fetch(`/trades/${tradeId}/duplicate`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                throw new Error(data.message || 'Gagal menduplikasi trade');
                            }
                            return data;
                        })
                        .catch(error => {
                            Swal.showValidationMessage(
                                `Error: ${error.message}`
                            );
                        });
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    const data = result.value;

                    Swal.fire({
                        icon: 'success',
                        iconColor: '#10b981',
                        title: '{{ __('trades.success') }}!',
                        html: `
                                <div class="text-center">
                                    <div class="inline-flex items-center justify-center w-16 h-16 bg-green-500/20 rounded-full mb-4">
                                        <i class="fas fa-copy text-green-500 text-2xl"></i>
                                    </div>
                                    <p class="text-green-400 font-bold text-lg mb-2">${data.message}</p>
                                    <p class="text-gray-400 text-sm mb-4">{{ __('trades.trade_duplicated_success') }}</p>
                                    <div class="flex justify-center space-x-3">
                                        <a href="${data.data.edit_url}" 
                                        class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">
                                            <i class="fas fa-edit mr-2"></i>
                                            {{ __('trades.edit_new_trade') }}
                                        </a>
                                        <button onclick="location.reload()" 
                                                class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg">
                                            <i class="fas fa-sync-alt mr-2"></i>
                                            {{ __('trades.refresh_page') }}
                                        </button>
                                    </div>
                                </div>
                            `,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });
                }
            });
        }

        // Perbarui event handling
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('tbody tr[onclick]');

            rows.forEach(row => {
                const duplicateBtn = row.querySelector('.duplicate-btn');
                const actionsContainer = row.querySelector('td .relative');

                if (duplicateBtn && actionsContainer) {
                    // Hover pada row
                    row.addEventListener('mouseenter', function() {
                        duplicateBtn.classList.remove('opacity-0', '-translate-x-2');
                        duplicateBtn.classList.add('opacity-100', 'translate-x-0');
                    });

                    row.addEventListener('mouseleave', function() {
                        duplicateBtn.classList.remove('opacity-100', 'translate-x-0');
                        duplicateBtn.classList.add('opacity-0', '-translate-x-2');
                    });

                    // Hover pada tombol duplicate
                    duplicateBtn.addEventListener('mouseenter', function(e) {
                        e.stopPropagation();
                    });

                    duplicateBtn.addEventListener('mouseleave', function(e) {
                        e.stopPropagation();
                        // Delay untuk cek apakah masih di row
                        setTimeout(() => {
                            if (!row.matches(':hover')) {
                                duplicateBtn.classList.remove('opacity-100',
                                    'translate-x-0');
                                duplicateBtn.classList.add('opacity-0', '-translate-x-2');
                            }
                        }, 100);
                    });
                }
            });
        });
    </script>

    <!-- Delete Trade Style -->
    <style>
        /* SweetAlert Custom Styles */
        .swal2-popup {
            background: #1f2937 !important;
            border: 1px solid rgba(239, 68, 68, 0.3) !important;
            border-radius: 0.75rem !important;
        }

        .swal2-title {
            color: #fca5a5 !important;
            font-weight: 600 !important;
        }

        .swal2-html-container {
            color: #d1d5db !important;
        }

        .swal2-input {
            background-color: rgba(31, 41, 55, 0.8) !important;
            border: 1px solid rgba(239, 68, 68, 0.4) !important;
            color: #f3f4f6 !important;
            border-radius: 0.5rem !important;
            padding: 0.75rem 1rem !important;
            margin: 0 !important;
        }

        .swal2-input:focus {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 1px rgba(239, 68, 68, 0.3) !important;
        }

        .swal2-confirm {
            background: #ef4444 !important;
            border: none !important;
            border-radius: 0.5rem !important;
            padding: 0.5rem 1.5rem !important;
            font-weight: 500 !important;
        }

        .swal2-cancel {
            background-color: #374151 !important;
            border: 1px solid #4b5563 !important;
            border-radius: 0.5rem !important;
            padding: 0.5rem 1.5rem !important;
            font-weight: 500 !important;
        }

        .swal2-validation-message {
            background: rgba(239, 68, 68, 0.1) !important;
            /* border: 1px solid rgba(239, 68, 68, 0.3) !important; */
            color: #fca5a5 !important;
            /* border-radius: 0.25rem !important; */
        }
    </style>

    <!-- Bulk Delete Style -->
    <style>
        /* ===== BULK DELETE STYLES ===== */

        /* Checkbox styling */
        .trade-checkbox,
        #selectAllCheckbox {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .trade-checkbox:hover,
        #selectAllCheckbox:hover {
            transform: scale(1.1);
        }

        .trade-checkbox:checked,
        #selectAllCheckbox:checked {
            background-color: #ef4444 !important;
            border-color: #ef4444 !important;
        }

        /* Bulk action bar animation */
        #bulkActionBar {
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Selected row highlight */
        .trade-checkbox:checked {
            accent-color: #ef4444;
        }

        /* Row highlight when checkbox checked */
        tr:has(.trade-checkbox:checked) {
            background-color: rgba(239, 68, 68, 0.05) !important;
        }

        .dark tr:has(.trade-checkbox:checked) {
            background-color: rgba(239, 68, 68, 0.1) !important;
        }

        /* SweetAlert custom styles */
        .swal2-popup {
            background: #1f2937 !important;
            border: 1px solid rgba(239, 68, 68, 0.3) !important;
            border-radius: 0.75rem !important;
        }

        .swal2-title {
            color: #fca5a5 !important;
            font-weight: 600 !important;
        }

        .swal2-html-container {
            color: #d1d5db !important;
        }

        .swal2-input {
            background-color: rgba(31, 41, 55, 0.8) !important;
            border: 1px solid rgba(239, 68, 68, 0.4) !important;
            color: #f3f4f6 !important;
            border-radius: 0.5rem !important;
            padding: 0.75rem 1rem !important;
            margin: 0 !important;
        }

        .swal2-input:focus {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.3) !important;
        }

        .swal2-confirm {
            background: #ef4444 !important;
            border: none !important;
            border-radius: 0.5rem !important;
            padding: 0.5rem 1.5rem !important;
            font-weight: 500 !important;
        }

        .swal2-cancel {
            background-color: #374151 !important;
            border: 1px solid #4b5563 !important;
            border-radius: 0.5rem !important;
            padding: 0.5rem 1.5rem !important;
            font-weight: 500 !important;
        }

        .swal2-validation-message {
            background: rgba(239, 68, 68, 0.1) !important;
            color: #fca5a5 !important;
        }
    </style>

    <!-- Format P/L Column with Abbreviation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function formatCurrencyAbbrev(value) {
                const num = Number(value) || 0;
                const abs = Math.abs(num);

                // Untuk nilai jutaan
                if (abs >= 1e6) return (num / 1e6).toFixed(1).replace(/\.0$/, '') + 'M';

                // Untuk nilai ribuan
                if (abs >= 1e3) return (num / 1e3).toFixed(1).replace(/\.0$/, '') + 'K';

                // Untuk nilai di bawah 1000 - tampilkan nilai asli (dengan 2 desimal jika perlu)
                return num.toFixed(2).replace(/\.00$/, '');
            }

            // Format all P/L display elements
            document.querySelectorAll('.pl-display').forEach(el => {
                const rawValue = parseFloat(el.dataset.raw);
                if (!isNaN(rawValue) && rawValue !== 0) {
                    const formatted = formatCurrencyAbbrev(rawValue);
                    el.textContent = '$' + formatted;
                }
            });
        });
    </script>

    <!-- Dropdown Style -->
    <style>
        .group:hover .group-hover\:rotate-180 {
            transform: rotate(180deg);
        }

        .relative>div {
            transition: all 0.2s ease-in-out;
            transform: translateY(-5px);
        }

        .group:hover>div {
            transform: translateY(0);
        }
    </style>

    <!-- Duplicate Trade Style -->
    <style>
        /* Container untuk kolom aksi */
        td:last-child {
            width: 150px;
            min-width: 150px;
            max-width: 150px;
        }

        td .relative {
            position: relative;
        }

        /* Grid untuk tombol utama */
        td .grid {
            position: relative;
            width: 100%;
            z-index: 1;
            background: transparent;
            transition: transform 0.1s ease;
        }

        /* Mencegah overflow pada row */
        tr {
            overflow: hidden;
        }

        /* ===== TOMBOL DUPLICATE ===== */

        /* Base style untuk tombol duplicate */
        .duplicate-btn {
            transition: all 0.1s cubic-bezier(0.4, 0, 0.2, 1) !important;
            will-change: opacity, transform;
            pointer-events: none;
            opacity: 0;
            /* Default tersembunyi */
        }

        /* Efek hover untuk tombol duplicate */
        .duplicate-btn:hover {
            background-color: rgba(139, 92, 246, 0.95) !important;
        }

        /* ===== HOVER EFFECTS ===== */

        /* Menampilkan tombol duplicate saat row di-hover */
        tr:hover .duplicate-btn {
            opacity: 1 !important;
            pointer-events: auto;
        }

        /* Menggeser tombol utama ke kanan saat duplicate muncul */
        tr:hover td .grid {
            transform: translateX(8px);
        }

        /* Reset posisi untuk row yang tidak di-hover */
        tr:not(:hover) td .grid {
            transform: translateX(0);
        }
    </style>
@endsection
