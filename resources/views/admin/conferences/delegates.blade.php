@extends('layouts.admin')

@section('title', 'Conference Delegates & Attendance')
@section('header_title', 'Delegate Registrations & Attendance Registry')

@section('content')

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Conference Delegates</h2>
            <p class="text-xs text-gray-500">Review delegate registrations, credential statuses, and attendance records.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.conferences.delegates.export') }}" class="btn-secondary !text-xs font-semibold inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export Delegates CSV</span>
            </a>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.conferences.delegates') }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ !request('status') ? 'bg-primary-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All Delegates
            </a>
            <a href="{{ route('admin.conferences.delegates', ['status' => 'pending']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'pending' ? 'bg-yellow-500 text-white' : 'bg-yellow-50 text-yellow-800 hover:bg-yellow-100' }}">
                Pending
            </a>
            <a href="{{ route('admin.conferences.delegates', ['status' => 'approved']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'approved' ? 'bg-green-600 text-white' : 'bg-green-50 text-green-800 hover:bg-green-100' }}">
                Approved
            </a>
            <a href="{{ route('admin.conferences.delegates', ['status' => 'attended']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'attended' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-800 hover:bg-blue-100' }}">
                Attended
            </a>
        </div>

        <form action="{{ route('admin.conferences.delegates') }}" method="GET" class="w-full md:w-64">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, ref, email..."
                   class="w-full px-3 py-1.5 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-primary-500">
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Ref No</th>
                        <th class="py-3 px-4">Delegate Name</th>
                        <th class="py-3 px-4">Contact Info</th>
                        <th class="py-3 px-4">Country & Affiliation</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($delegates as $d)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-3.5 px-4 font-mono font-bold text-primary-850">{{ $d->reference_no }}</td>
                        <td class="py-3.5 px-4">
                            <strong class="text-gray-900 block font-semibold">{{ $d->full_name }}</strong>
                            <span class="text-gray-400 text-[11px]">{{ $d->created_at->format('M d, Y H:i') }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-700">
                            <span>{{ $d->email }}</span>
                            <span class="block text-gray-400 text-[11px]">{{ $d->telephone }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-700">
                            <strong>{{ $d->country }}</strong>
                            @if($d->organization)
                                <span class="block text-gray-500 text-[11px]">{{ $d->organization }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-gray-700">{{ $d->delegate_category }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $d->status === 'approved' ? 'bg-green-100 text-green-800' : ($d->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($d->status === 'attended' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                                {{ $d->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <form action="{{ route('admin.conferences.delegates.status', $d) }}" method="POST" class="inline-flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="text-[11px] py-1 px-2 rounded border border-gray-300 bg-white">
                                    <option value="pending" {{ $d->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $d->status === 'approved' ? 'selected' : '' }}>Approve</option>
                                    <option value="attended" {{ $d->status === 'attended' ? 'selected' : '' }}>Mark Attended</option>
                                    <option value="rejected" {{ $d->status === 'rejected' ? 'selected' : '' }}>Reject</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-400">No delegates registered under this filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $delegates->links() }}
        </div>
    </div>

</div>

@endsection

