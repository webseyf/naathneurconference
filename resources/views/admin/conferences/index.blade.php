@extends('layouts.admin')

@section('title', 'Conferences Management')
@section('header_title', 'General Conferences & Assemblies')

@section('content')

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Assembly Conferences</h2>
            <p class="text-xs text-gray-500">Manage convening dates, locations, themes and registration statuses.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.conferences.delegates') }}" class="btn-secondary !text-xs font-semibold">
                View All Delegates
            </a>
            <a href="{{ route('admin.conferences.create') }}" class="btn-primary-blue !text-xs font-bold uppercase tracking-wider">
                + New Conference
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4">Title & Edition</th>
                        <th class="py-3.5 px-4">Convening Dates</th>
                        <th class="py-3.5 px-4">Location</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Delegates</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($conferences as $c)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-4 px-4">
                            <strong class="font-serif font-bold text-sm text-primary-950 block">{{ $c->title }}</strong>
                            <span class="text-gray-500 text-[11px]">{{ $c->edition ?? 'Standard Edition' }}</span>
                        </td>
                        <td class="py-4 px-4 font-semibold text-gray-800">
                            {{ $c->start_date->format('M d, Y') }}
                            @if($c->end_date)
                                &ndash; {{ $c->end_date->format('M d, Y') }}
                            @endif
                        </td>
                        <td class="py-4 px-4 text-gray-700">
                            {{ $c->location }}
                            @if($c->venue)
                                <span class="block text-[11px] text-gray-400">{{ $c->venue }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $c->status === 'upcoming' ? 'bg-green-100 text-green-800 border border-green-200' : ($c->status === 'completed' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ $c->status }}
                            </span>
                            @if($c->registration_open)
                                <span class="block text-[10px] text-green-600 font-semibold mt-0.5">● Registration Open</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <a href="{{ route('admin.conferences.delegates.conference', $c) }}" class="font-bold text-primary-700 hover:underline">
                                {{ $c->registrations_count }} Delegates
                            </a>
                        </td>
                        <td class="py-4 px-4 text-right space-x-2">
                            <a href="{{ route('admin.conferences.edit', $c) }}" class="inline-flex items-center px-2.5 py-1 rounded bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold text-[11px]">
                                Edit
                            </a>
                            <form action="{{ route('admin.conferences.destroy', $c) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to remove this conference record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-[11px]">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-400">No conference records registered yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $conferences->links() }}
        </div>
    </div>

</div>

@endsection

