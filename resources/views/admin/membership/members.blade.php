@extends('layouts.admin')

@section('title', 'Approved Members Directory')
@section('header_title', 'Official Member Registry')

@section('content')

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Official Member Registry</h2>
            <p class="text-xs text-gray-500">Directory of approved members with assigned Assembly membership credentials.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.membership.index') }}" class="btn-secondary !text-xs font-semibold">
                &larr; View Applications
            </a>
        </div>
    </div>

    {{-- Search Bar --}}
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
        <form action="{{ route('admin.membership.members') }}" method="GET" class="w-full sm:w-80">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search member ID, name, email..."
                   class="w-full px-3 py-1.5 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-primary-500">
        </form>
    </div>

    {{-- Members Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4">Member ID</th>
                        <th class="py-3.5 px-4">Full Name</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">Contact</th>
                        <th class="py-3.5 px-4">Country</th>
                        <th class="py-3.5 px-4">Joined Date</th>
                        <th class="py-3.5 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($members as $m)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-3.5 px-4 font-mono font-bold text-primary-850">{{ $m->membership_no }}</td>
                        <td class="py-3.5 px-4 font-semibold text-gray-900">{{ $m->full_name }}</td>
                        <td class="py-3.5 px-4 text-gray-700">{{ $m->category ? $m->category->name : 'N/A' }}</td>
                        <td class="py-3.5 px-4 text-gray-600">
                            <span>{{ $m->email }}</span>
                            @if($m->telephone)
                                <span class="block text-[11px] text-gray-400">{{ $m->telephone }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-gray-700">{{ $m->country }}</td>
                        <td class="py-3.5 px-4 text-gray-500 text-[11px]">{{ $m->joined_date ? $m->joined_date->format('M d, Y') : '' }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-green-100 text-green-800 border border-green-200">
                                {{ $m->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-400">No approved members recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $members->links() }}
        </div>
    </div>

</div>

@endsection

