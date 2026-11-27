@extends('layouts.admin')

@section('title', 'Inquiry #' . $inquiry->id)
@section('header_title', 'Contact Message Details')

@section('content')

<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-serif font-bold text-gray-900">Message from {{ $inquiry->name }}</h2>
        <a href="{{ route('admin.inquiries.contact') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to Inquiries</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm space-y-6 text-xs">
        <div class="grid grid-cols-2 gap-4 pb-4 border-b border-gray-100">
            <div>
                <span class="text-gray-400 block text-[10px] uppercase font-bold">Sender Name</span>
                <strong class="text-gray-900 text-sm font-semibold">{{ $inquiry->name }}</strong>
            </div>
            <div>
                <span class="text-gray-400 block text-[10px] uppercase font-bold">Inquiry Category</span>
                <span class="text-primary-800 font-semibold">{{ $inquiry->inquiry_category }}</span>
            </div>
            <div>
                <span class="text-gray-400 block text-[10px] uppercase font-bold">Email Address</span>
                <a href="mailto:{{ $inquiry->email }}" class="text-primary-700 hover:underline">{{ $inquiry->email }}</a>
            </div>
            <div>
                <span class="text-gray-400 block text-[10px] uppercase font-bold">Telephone</span>
                <span>{{ $inquiry->telephone ?? 'Not provided' }}</span>
            </div>
        </div>

        <div>
            <span class="text-gray-400 block text-[10px] uppercase font-bold mb-1">Subject</span>
            <strong class="text-primary-950 font-serif text-base block">{{ $inquiry->subject }}</strong>
        </div>

        <div>
            <span class="text-gray-400 block text-[10px] uppercase font-bold mb-1">Full Message</span>
            <div class="p-5 bg-surface rounded-xl border border-surface-border text-gray-800 leading-relaxed text-xs sm:text-sm whitespace-pre-line">
                {{ $inquiry->message }}
            </div>
        </div>

        <form action="{{ route('admin.inquiries.contact.update', $inquiry) }}" method="POST" class="pt-4 border-t border-gray-100 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Update Status</label>
                <select name="status" class="w-full sm:w-64 px-3 py-2 rounded-lg border border-gray-300 text-xs">
                    <option value="unread" {{ $inquiry->status === 'unread' ? 'selected' : '' }}>Unread</option>
                    <option value="read" {{ $inquiry->status === 'read' ? 'selected' : '' }}>Read</option>
                    <option value="replied" {{ $inquiry->status === 'replied' ? 'selected' : '' }}>Replied</option>
                    <option value="archived" {{ $inquiry->status === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Administrative Reply Notes</label>
                <textarea name="admin_response" rows="3"
                          class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs"
                          placeholder="Record response date, secretariat dispatch notes or follow-up actions...">{{ old('admin_response', $inquiry->admin_response) }}</textarea>
            </div>

            <div>
                <button type="submit" class="btn-primary-blue !py-2 !px-6 text-xs font-bold uppercase tracking-wider">
                    Update Inquiry Record
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

