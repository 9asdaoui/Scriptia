@extends('layouts.admin')

@section('title', 'Activity Logs')

@section('content')
<div class="space-y-6">
    <!-- Header with Glassmorphism -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
        <div class="glass-card p-6 rounded-2xl bg-white/70 backdrop-blur-lg border border-white/20 shadow-xl" data-aos="fade-right">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">Activity Logs</h1>
            <p class="text-gray-600 mt-2">Monitor system activities and user actions</p>
        </div>
        <div class="flex space-x-3" data-aos="fade-left">
            <a href="{{ route('admin.logs.analytics') }}" 
               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                <i class="fas fa-chart-line mr-2"></i>
                Analytics
            </a>
            <button type="button" onclick="clearOldLogs()" 
                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                <i class="fas fa-trash-alt mr-2"></i>
                Clear Old Logs
            </button>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="glass-card p-6 rounded-2xl bg-white/70 backdrop-blur-lg border border-white/20 shadow-xl" data-aos="fade-up">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Filter Logs</h2>
        <form method="GET" action="{{ route('admin.logs.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Activity Type</label>
                <select name="type" id="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white/80 backdrop-blur-sm">
                    <option value="">All Types</option>
                    @foreach($activityTypes as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="severity" class="block text-sm font-medium text-gray-700 mb-2">Severity</label>
                <select name="severity" id="severity" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white/80 backdrop-blur-sm">
                    <option value="">All Levels</option>
                    @foreach($severityLevels as $level)
                        <option value="{{ $level }}" {{ request('severity') == $level ? 'selected' : '' }}>{{ ucfirst($level) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2">Date From</label>
                <input type="date" name="date_from" id="date_from" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white/80 backdrop-blur-sm" 
                       value="{{ request('date_from') }}">
            </div>
            <div>
                <label for="date_to" class="block text-sm font-medium text-gray-700 mb-2">Date To</label>
                <input type="date" name="date_to" id="date_to" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white/80 backdrop-blur-sm" 
                       value="{{ request('date_to') }}">
            </div>
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" name="search" id="search" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white/80 backdrop-blur-sm" 
                       placeholder="Search description or user..." value="{{ request('search') }}">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-medium rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fas fa-search mr-2"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6" data-aos="fade-up" data-aos-delay="200">
        <div class="glass-card p-6 rounded-2xl bg-gradient-to-br from-blue-500/20 to-indigo-600/20 backdrop-blur-lg border border-white/20 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h5 class="text-sm font-medium text-gray-600">Total Logs</h5>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_logs']) }}</h3>
                </div>
                <div class="p-3 bg-blue-500/20 rounded-xl">
                    <i class="fas fa-list-ul text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>
        <div class="glass-card p-6 rounded-2xl bg-gradient-to-br from-green-500/20 to-emerald-600/20 backdrop-blur-lg border border-white/20 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h5 class="text-sm font-medium text-gray-600">Today's Activities</h5>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['today_logs']) }}</h3>
                </div>
                <div class="p-3 bg-green-500/20 rounded-xl">
                    <i class="fas fa-calendar-day text-2xl text-green-600"></i>
                </div>
            </div>
        </div>
        <div class="glass-card p-6 rounded-2xl bg-gradient-to-br from-amber-500/20 to-yellow-600/20 backdrop-blur-lg border border-white/20 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h5 class="text-sm font-medium text-gray-600">Failed Logins</h5>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['failed_logins']) }}</h3>
                </div>
                <div class="p-3 bg-amber-500/20 rounded-xl">
                    <i class="fas fa-exclamation-triangle text-2xl text-amber-600"></i>
                </div>
            </div>
        </div>
        <div class="glass-card p-6 rounded-2xl bg-gradient-to-br from-purple-500/20 to-violet-600/20 backdrop-blur-lg border border-white/20 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h5 class="text-sm font-medium text-gray-600">Downloads Today</h5>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['recent_downloads']) }}</h3>
                </div>
                <div class="p-3 bg-purple-500/20 rounded-xl">
                    <i class="fas fa-download text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>
        <div class="glass-card p-6 rounded-2xl bg-gradient-to-br from-red-500/20 to-pink-600/20 backdrop-blur-lg border border-white/20 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h5 class="text-sm font-medium text-gray-600">Payment Failures</h5>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['payment_failures']) }}</h3>
                </div>
                <div class="p-3 bg-red-500/20 rounded-xl">
                    <i class="fas fa-times-circle text-2xl text-red-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="glass-card rounded-2xl bg-white/70 backdrop-blur-lg border border-white/20 shadow-xl overflow-hidden" data-aos="fade-up" data-aos-delay="400">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-semibold text-gray-800">Activity Logs</h3>
            <p class="text-gray-600 mt-1">{{ $logs->total() }} total logs found</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date/Time</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Severity</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">IP Address</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white/50 backdrop-blur-sm divide-y divide-gray-200">
                    @forelse($logs as $log)
                    <tr class="hover:bg-white/80 transition-all duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $log->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="text-sm text-gray-500">{{ $log->created_at->format('M d, Y') }}</div>
                            <div class="text-sm font-medium text-gray-900">{{ $log->created_at->format('H:i:s') }}</div>
                            <div class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if($log->user)
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xs font-semibold mr-3">
                                        {{ substr($log->user->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $log->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $log->user->email }}</div>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gray-500 rounded-full flex items-center justify-center text-white text-xs font-semibold mr-3">
                                        <i class="fas fa-cog"></i>
                                    </div>
                                    <div class="text-sm text-gray-500">System</div>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $typeColors = [
                                    'login' => 'from-green-500 to-emerald-600',
                                    'logout' => 'from-gray-500 to-slate-600',
                                    'download' => 'from-blue-500 to-indigo-600',
                                    'payment' => 'from-yellow-500 to-orange-600',
                                    'order' => 'from-teal-500 to-cyan-600',
                                    'email' => 'from-purple-500 to-violet-600',
                                    'admin_action' => 'from-orange-500 to-red-600',
                                    'security' => 'from-red-500 to-pink-600'
                                ];
                                $color = $typeColors[$log->activity_type] ?? 'from-gray-500 to-slate-600';
                            @endphp
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold text-white bg-gradient-to-r {{ $color }}">
                                {{ ucfirst(str_replace('_', ' ', $log->activity_type)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $severityConfig = [
                                    'info' => ['color' => 'from-blue-500 to-indigo-600', 'icon' => 'fas fa-info-circle'],
                                    'warning' => ['color' => 'from-yellow-500 to-orange-600', 'icon' => 'fas fa-exclamation-triangle'],
                                    'error' => ['color' => 'from-red-500 to-pink-600', 'icon' => 'fas fa-times-circle'],
                                    'critical' => ['color' => 'from-purple-500 to-violet-600', 'icon' => 'fas fa-skull-crossbones']
                                ];
                                $config = $severityConfig[$log->severity] ?? $severityConfig['info'];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold text-white bg-gradient-to-r {{ $config['color'] }}">
                                <i class="{{ $config['icon'] }} mr-1"></i>
                                {{ ucfirst($log->severity) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="max-w-xs truncate">
                                {{ Str::limit($log->description, 60) }}
                                @if(strlen($log->description) > 60)
                                    <button onclick="showLogDetails({{ $log->id }})" class="text-indigo-600 hover:text-indigo-800 ml-1">
                                        ...more
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="font-mono bg-gray-100 px-2 py-1 rounded text-xs">{{ $log->ip_address }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button type="button" 
                                    onclick="showLogDetails({{ $log->id }})"
                                    class="inline-flex items-center px-3 py-1 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white text-xs font-medium rounded-lg shadow-sm hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200">
                                <i class="fas fa-eye mr-1"></i>
                                View
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-1">No logs found</h3>
                                <p class="text-gray-500">No activity logs match your current filter criteria.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 bg-gray-50/80 backdrop-blur-sm border-t border-gray-200">
            {{ $logs->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<!-- Log Details Modal -->
<div id="logDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeLogModal()"></div>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white/90 backdrop-blur-lg rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full border border-white/20">
            <div class="bg-gradient-to-r from-indigo-500/10 to-purple-600/10 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900" id="modal-title">Log Details</h3>
                    <button type="button" onclick="closeLogModal()" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="px-6 py-6" id="logDetailsContent">
                <!-- Log details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function showLogDetails(logId) {
    fetch(`/admin/logs/${logId}`)
        .then(response => response.json())
        .then(data => {
            const severityColors = {
                'info': 'from-blue-500 to-indigo-600',
                'warning': 'from-yellow-500 to-orange-600',
                'error': 'from-red-500 to-pink-600',
                'critical': 'from-purple-500 to-violet-600'
            };
            
            const typeColors = {
                'login': 'from-green-500 to-emerald-600',
                'logout': 'from-gray-500 to-slate-600',
                'download': 'from-blue-500 to-indigo-600',
                'payment': 'from-yellow-500 to-orange-600',
                'order': 'from-teal-500 to-cyan-600',
                'email': 'from-purple-500 to-violet-600',
                'admin_action': 'from-orange-500 to-red-600',
                'security': 'from-red-500 to-pink-600'
            };
            
            document.getElementById('logDetailsContent').innerHTML = `
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="space-y-6">
                        <div class="glass-card p-4 rounded-xl bg-white/50 backdrop-blur-sm border border-white/20">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h4>
                            <dl class="space-y-3">
                                <div class="flex justify-between">
                                    <dt class="text-sm font-medium text-gray-600">ID:</dt>
                                    <dd class="text-sm text-gray-900">#${data.id}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm font-medium text-gray-600">User:</dt>
                                    <dd class="text-sm text-gray-900">${data.user ? data.user.name + ' (' + data.user.email + ')' : 'System'}</dd>
                                </div>
                                <div class="flex justify-between items-center">
                                    <dt class="text-sm font-medium text-gray-600">Activity Type:</dt>
                                    <dd><span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold text-white bg-gradient-to-r ${typeColors[data.activity_type] || 'from-gray-500 to-slate-600'}">${data.activity_type.replace('_', ' ')}</span></dd>
                                </div>
                                <div class="flex justify-between items-center">
                                    <dt class="text-sm font-medium text-gray-600">Severity:</dt>
                                    <dd><span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold text-white bg-gradient-to-r ${severityColors[data.severity]}">${data.severity}</span></dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm font-medium text-gray-600">IP Address:</dt>
                                    <dd class="text-sm text-gray-900 font-mono bg-gray-100 px-2 py-1 rounded">${data.ip_address}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm font-medium text-gray-600">Date/Time:</dt>
                                    <dd class="text-sm text-gray-900">${new Date(data.created_at).toLocaleString()}</dd>
                                </div>
                            </dl>
                        </div>
                        
                        <div class="glass-card p-4 rounded-xl bg-white/50 backdrop-blur-sm border border-white/20">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">User Agent</h4>
                            <p class="text-sm text-gray-700 bg-gray-100 p-3 rounded-lg font-mono text-xs break-all">${data.user_agent || 'N/A'}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="glass-card p-4 rounded-xl bg-white/50 backdrop-blur-sm border border-white/20">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Description</h4>
                            <p class="text-sm text-gray-700 bg-gray-100 p-4 rounded-lg">${data.description}</p>
                        </div>
                        
                        <div class="glass-card p-4 rounded-xl bg-white/50 backdrop-blur-sm border border-white/20">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Metadata</h4>
                            <pre class="text-xs text-gray-700 bg-gray-100 p-4 rounded-lg max-h-64 overflow-y-auto font-mono">${JSON.stringify(data.metadata || {}, null, 2)}</pre>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('logDetailsModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error loading log details:', error);
            alert('Error loading log details');
        });
}

function closeLogModal() {
    document.getElementById('logDetailsModal').classList.add('hidden');
}

function clearOldLogs() {
    const days = prompt('Enter the number of days (logs older than this will be cleared):', '30');
    if (days && confirm(`Are you sure you want to clear logs older than ${days} days? This action cannot be undone.`)) {
        fetch('/admin/logs/clear', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                older_than_days: parseInt(days)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success || response.ok) {
                alert(`Old logs have been cleared successfully.`);
                location.reload();
            } else {
                alert('Error clearing logs');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error clearing logs');
        });
    }
}

// Close modal when pressing Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLogModal();
    }
});
</script>
@endsection