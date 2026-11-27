@extends('layouts.admin')

@section('title', 'Programmes Management')
@section('header_title', 'Assembly Focus Areas & Programmes')

@section('content')

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Programmes & Initiatives</h2>
            <p class="text-xs text-gray-500">Manage thematic focus areas, strategic objectives, and community action pillars.</p>
        </div>
        <a href="{{ route('admin.programmes.create') }}" class="btn-primary-blue !text-xs font-bold uppercase tracking-wider">
            + New Programme
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Order</th>
                        <th class="py-3 px-4">Title & Slug</th>
                        <th class="py-3 px-4">Focus Area</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($programmes as $prog)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-4 px-4 font-mono font-bold text-gray-400">{{ $prog->display_order }}</td>
                        <td class="py-4 px-4">
                            <strong class="font-serif font-bold text-sm text-primary-950 block">{{ $prog->title }}</strong>
                            <span class="text-gray-400 font-mono text-[11px]">/programmes/{{ $prog->slug }}</span>
                        </td>
                        <td class="py-4 px-4 text-gray-700 font-medium">{{ $prog->focus_area }}</td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $prog->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $prog->status }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right space-x-2">
                            <a href="{{ route('admin.programmes.edit', $prog) }}" class="inline-flex items-center px-2.5 py-1 rounded bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold text-[11px]">
                                Edit
                            </a>
                            <form action="{{ route('admin.programmes.destroy', $prog) }}" method="POST" class="inline" onsubmit="return confirm('Delete this programme?');">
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
                        <td colspan="5" class="py-8 text-center text-gray-400">No programmes recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

