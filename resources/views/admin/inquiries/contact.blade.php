@extends('layouts.admin')

@section('title', 'Contact Inquiries')
@section('header_title', 'General Secretariat Inquiries Desk')

@section('content')

<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Contact Inquiries</h2>
            <p class="text-xs text-gray-500">Public messages submitted to the Secretariat desks.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.inquiries.partnerships') }}" class="btn-secondary !text-xs font-semibold">
                View Partnership Proposals &rarr;
            </a>
        </div>
    </div>

    {{-- Filter bar --}}
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center gap-2">
        <a href="{{ route('admin.inquiries.contact') }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ !request('status') ? 'bg-primary-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            All Messages
        </a>
        <a href="{{ route('admin.inquiries.contact', ['status' => 'unread']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'unread' ? 'bg-red-600 text-white' : 'bg-red-50 text-red-800 hover:bg-red-100' }}">
            Unread
        </a>
        <a href="{{ route('admin.inquiries.contact', ['status' => 'read']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'read' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-800 hover:bg-blue-100' }}">
            Read
        </a>
        <a href="{{ route('admin.inquiries.contact', ['status' => 'replied']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'replied' ? 'bg-green-600 text-white' : 'bg-green-50 text-green-800 hover:bg-green-100' }}">
            Replied
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Subject</th>
                        <th class="py-3 px-4">Sender & Email</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Received</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($inquiries as $inq)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-3.5 px-4">
                            <a href="{{ route('admin.inquiries.contact.show', $inq) }}" class="font-serif font-bold text-sm text-primary-950 hover:underline block">
                                {{ $inq->subject }}
                            </a>
                            <span class="text-gray-400 text-[11px] line-clamp-1">{{ Str::limit($inq->message, 80) }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-700">
                            <strong>{{ $inq->name }}</strong>
                            <span class="text-gray-400 text-[11px] block">{{ $inq->email }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-600">{{ $inq->inquiry_category }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $inq->status === 'unread' ? 'bg-red-100 text-red-800' : ($inq->status === 'replied' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $inq->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-400 text-[11px]">{{ $inq->created_at->diffForHumans() }}</td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('admin.inquiries.contact.show', $inq) }}" class="inline-flex items-center px-2.5 py-1 rounded bg-primary-50 text-primary-700 hover:bg-primary-100 font-semibold text-[11px] border border-primary-200">
                                View & Reply &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-400">No contact messages in this view.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $inquiries->links() }}
        </div>
    </div>

</div>

@endsection

