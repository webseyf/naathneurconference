@extends('layouts.admin')

@section('title', 'Leadership Management')
@section('header_title', 'Assembly Leadership Officeholders')

@section('content')

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Leadership Profiles</h2>
            <p class="text-xs text-gray-500">Manage executive profiles, biographies, photos, and order of appearance.</p>
        </div>
        <a href="{{ route('admin.leadership.create') }}" class="btn-primary-blue !text-xs font-bold uppercase tracking-wider">
            + New Leader Profile
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Order</th>
                        <th class="py-3 px-4">Leader Profile</th>
                        <th class="py-3 px-4">Position</th>
                        <th class="py-3 px-4">Office Category</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($leaders as $leader)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-4 px-4 font-mono font-bold text-gray-400">{{ $leader->display_order }}</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-primary-900 text-gold-300 font-serif font-bold text-sm flex items-center justify-center shrink-0 overflow-hidden border border-gold-400">
                                    @if($leader->photo_path)
                                        <img src="{{ str_starts_with($leader->photo_path, 'images/') ? asset($leader->photo_path) : asset('storage/' . $leader->photo_path) }}" alt="{{ $leader->name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ substr($leader->name, 0, 1) }}
                                    @endif
                                </div>
                                <div>
                                    <strong class="font-serif font-bold text-sm text-primary-950 block">{{ $leader->name }}</strong>
                                    <span class="text-gray-400 text-[11px]">{{ $leader->public_email ?? 'No public email' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 font-semibold text-gray-800">{{ $leader->position }}</td>
                        <td class="py-4 px-4 text-gray-600 capitalize">{{ $leader->office_category }}</td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $leader->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                {{ $leader->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right space-x-2">
                            <a href="{{ route('admin.leadership.edit', $leader) }}" class="inline-flex items-center px-2.5 py-1 rounded bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold text-[11px]">
                                Edit
                            </a>
                            <form action="{{ route('admin.leadership.destroy', $leader) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to remove this profile?');">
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
                        <td colspan="6" class="py-8 text-center text-gray-400">No leadership profiles registered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

