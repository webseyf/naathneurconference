@extends('layouts.admin')

@section('title', 'Administrative Activity Logs')
@section('header_title', 'System Audit Trail & Security Logs')

@section('content')

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Audit Trail Activity Logs</h2>
            <p class="text-xs text-gray-500">Immutable record of administrative logins, content edits, and system actions.</p>
        </div>
        <form action="{{ route('admin.activity-logs.index') }}" method="GET" class="w-full sm:w-72">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search action, description, IP..."
                   class="w-full px-3 py-1.5 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-primary-500">
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Timestamp</th>
                        <th class="py-3 px-4">Action</th>
                        <th class="py-3 px-4">Event Description</th>
                        <th class="py-3 px-4">Administrator</th>
                        <th class="py-3 px-4">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-3.5 px-4 text-gray-400 font-mono text-[11px] whitespace-nowrap">
                            {{ $log->created_at->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="py-3.5 px-4 font-mono font-bold text-primary-850 uppercase text-[10px]">
                            {{ $log->action }}
                        </td>
                        <td class="py-3.5 px-4 text-gray-800 font-medium">
                            {{ $log->description }}
                        </td>
                        <td class="py-3.5 px-4 text-gray-700">
                            <strong>{{ $log->user ? $log->user->name : 'System / Guest' }}</strong>
                            @if($log->user)
                                <span class="text-[10px] text-gray-400 block">{{ $log->user->role }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-gray-500 font-mono text-[11px]">
                            {{ $log->ip_address ?? '127.0.0.1' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400">No activity logs recorded.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
    </div>

</div>

@endsection

