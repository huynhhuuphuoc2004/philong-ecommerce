@extends('layouts.admin')

@section('header', 'Danh sách liên hệ')

@section('content')
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="text-[11px] text-gray-400 font-bold border-b border-gray-100">
                    <th class="pb-4 px-4 uppercase tracking-wider">Khách hàng</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Liên hệ</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Số điện thoại</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Ngày gửi</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-center">Trạng thái</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-right">Hành động</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($contacts as $contact)
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors group {{ $contact->status === 'unread' ? 'bg-emerald-50/20' : '' }}">
                    <td class="py-4 px-4">
                        <div class="font-bold {{ $contact->status === 'unread' ? 'text-gray-900' : 'text-gray-700' }}">{{ $contact->name }}</div>
                    </td>
                    <td class="py-4 px-4 text-gray-500">
                        <div>{{ $contact->email }}</div>
                    </td>
                    <td class="py-4 px-4 font-medium {{ $contact->status === 'unread' ? 'text-gray-900' : 'text-gray-600' }} max-w-xs truncate">
                        {{ $contact->phone }}
                    </td>
                    <td class="py-4 px-4 text-gray-500">
                        {{ $contact->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="py-4 px-4 text-center">
                        @if($contact->status === 'unread')
                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-md bg-red-50 text-red-600">Chưa đọc</span>
                        @elseif($contact->status === 'read')
                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-md bg-blue-50 text-blue-600">Đã đọc</span>
                        @else
                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-md bg-emerald-50 text-emerald-600">Đã trả lời</span>
                        @endif
                    </td>
                    <td class="py-4 px-4 text-right space-x-3">
                        <div x-data="{ showContactModal: false }" class="inline-block text-left">
                            <button type="button" @click.prevent="showContactModal = true" class="text-brand hover:text-brand-light font-medium cursor-pointer">Xem</button>
                            
                            <!-- Contact Modal Background -->
                            <div x-show="showContactModal" 
                                 style="display: none; z-index: 100;"
                                 class="fixed inset-0 overflow-y-auto" 
                                 aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                 
                                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                    
                                    <div x-show="showContactModal" 
                                         x-transition:enter="ease-out duration-300" 
                                         x-transition:enter-start="opacity-0" 
                                         x-transition:enter-end="opacity-100" 
                                         x-transition:leave="ease-in duration-200" 
                                         x-transition:leave-start="opacity-100" 
                                         x-transition:leave-end="opacity-0" 
                                         class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" 
                                         @click="showContactModal = false" aria-hidden="true"></div>
                        
                                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                        
                                    <!-- Contact Modal Panel -->
                                    <div x-show="showContactModal" 
                                         x-transition:enter="ease-out duration-300" 
                                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                                         x-transition:leave="ease-in duration-200" 
                                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                         class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                                        
                                        <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-100 flex justify-between items-center">
                                            <h3 class="text-xl font-bold text-gray-900" id="modal-title">Chi tiết liên hệ</h3>
                                            <button type="button" @click="showContactModal = false" class="text-gray-400 hover:text-gray-500 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                        
                                        <div class="px-6 py-5">
                                            <div class="flex justify-between items-start mb-6 pb-6 border-b border-gray-100">
                                                <div class="space-y-1.5">
                                                    <p class="text-base text-gray-700">Từ: <span class="font-bold text-gray-900">{{ $contact->name }}</span> &lt;{{ $contact->email }}&gt;</p>
                                                    <p class="text-sm text-gray-500">SĐT: <span class="font-bold text-gray-700">{{ $contact->phone ?: 'Không có' }}</span></p>
                                                    <p class="text-xs text-gray-400 pt-1">Gửi lúc: {{ $contact->created_at->format('d/m/Y H:i:s') }}</p>
                                                </div>
                                                
                                                <div class="flex flex-col items-end gap-2">
                                                    @if($contact->status === 'unread')
                                                        <span class="px-3 py-1.5 text-xs font-bold rounded-lg bg-red-50 text-red-600">Chưa đọc</span>
                                                    @elseif($contact->status === 'read')
                                                        <span class="px-3 py-1.5 text-xs font-bold rounded-lg bg-blue-50 text-blue-600">Đã đọc</span>
                                                    @else
                                                        <span class="px-3 py-1.5 text-xs font-bold rounded-lg bg-emerald-50 text-emerald-600">Đã trả lời</span>
                                                    @endif
                                        
                                                    <form action="{{ route('admin.contacts.updateStatus', $contact) }}" method="POST" class="mt-2">
                                                        @csrf @method('PATCH')
                                                        <div class="flex items-center gap-2">
                                                            <select name="status" class="border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-brand">
                                                                <option value="unread" {{ $contact->status == 'unread' ? 'selected' : '' }}>Chưa đọc</option>
                                                                <option value="read" {{ $contact->status == 'read' ? 'selected' : '' }}>Đã đọc</option>
                                                                <option value="replied" {{ $contact->status == 'replied' ? 'selected' : '' }}>Đã trả lời</option>
                                                            </select>
                                                            <button type="submit" class="bg-gray-800 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-gray-900 transition-colors cursor-pointer">
                                                                Cập nhật
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        
                                            <div class="prose max-w-none text-gray-700 text-sm bg-gray-50/50 p-6 rounded-xl border border-gray-100 min-h-[150px] whitespace-pre-wrap">
                                                {{ $contact->message }}
                                            </div>
                                        
                                            <div class="mt-8 flex gap-3 pt-6 pb-2 border-t border-gray-100">
                                                <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ urlencode($contact->email) }}&su={{ urlencode('Phản hồi từ Philong') }}" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 bg-brand hover:bg-[#d94a1d] text-white font-medium rounded-xl shadow-sm transition-colors text-sm flex items-center gap-2 cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                                    Trả lời qua Gmail
                                                </a>
                                                <button type="button" @click="showContactModal = false" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors text-gray-700">
                                                    Đóng
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="inline"
                              onsubmit="return confirm('Xác nhận xoá tin nhắn này?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-600 cursor-pointer font-medium">Xoá</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-sm text-gray-500">Chưa có tin nhắn liên hệ nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $contacts->links() }}</div>
</div>
@endsection
