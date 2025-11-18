@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('audit.index') }}" class="text-[#be9a6c] hover:text-[#a68558] flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Audit Logs
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Audit Log Details</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-[#be9a6c] to-[#a68558] p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold mb-2">{{ ucfirst($auditLog->action) }} Action</h2>
                    <div class="flex items-center gap-4 text-[#e8dcc8]">
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">person</span>
                            {{ $auditLog->user->name ?? 'System' }}
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">schedule</span>
                            {{ $auditLog->created_at->format('M d, Y H:i:s') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Action Type</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">
                        @php
                            $actionColors = [
                                'create' => 'bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]',
                                'update' => 'bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#be9a6c]',
                                'delete' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
                                'login' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400',
                                'logout' => 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400',
                            ];
                            $colorClass = $actionColors[$auditLog->action] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400';
                        @endphp
                        <span class="px-3 py-1 text-sm rounded-full {{ $colorClass }}">
                            {{ ucfirst($auditLog->action) }}
                        </span>
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">User</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ $auditLog->user->name ?? 'System' }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Timestamp</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">
                        {{ $auditLog->created_at->format('F d, Y \a\t H:i:s') }}
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">IP Address</h3>
                    <p class="text-lg text-gray-800 dark:text-gray-100">{{ $auditLog->ip_address ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mb-6">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Description</h3>
                <p class="text-gray-800 dark:text-gray-100 whitespace-pre-line">{{ $auditLog->description }}</p>
            </div>

            @if($auditLog->old_values || $auditLog->new_values)
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Changes</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($auditLog->old_values)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Old Values</h4>
                        <div class="bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-800 rounded-lg p-4">
                            <pre class="text-sm text-gray-800 dark:text-gray-100 overflow-x-auto">{{ json_encode(json_decode($auditLog->old_values), JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </div>
                    @endif

                    @if($auditLog->new_values)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">New Values</h4>
                        <div class="bg-[#e6f4f4] dark:bg-green-900/10 border border-[#99d6d6] dark:border-[#256565] rounded-lg p-4">
                            <pre class="text-sm text-gray-800 dark:text-gray-100 overflow-x-auto">{{ json_encode(json_decode($auditLog->new_values), JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
