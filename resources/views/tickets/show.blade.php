<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Laporan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-2xl font-bold mb-4">{{ $ticket->title }}</h3>

                    <div class="mb-6 flex items-center space-x-4 text-sm text-gray-600">
                        <p>
                            **Kategori:** {{ $ticket->category->name }}
                        </p>
                        <p>
                            **Lokasi:** {{ $ticket->location }}
                        </p>
                        <p>
                            **Status:** <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium 
                                @if($ticket->status_color == 'warning') bg-yellow-100 text-yellow-800
                                @elseif($ticket->status_color == 'primary') bg-blue-100 text-blue-800
                                @elseif($ticket->status_color == 'success') bg-green-100 text-green-800
                                @elseif($ticket->status_color == 'danger') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $ticket->status }}
                            </span>
                        </p>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-lg font-semibold mb-2">Detail Keluhan</h4>
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $ticket->details }}</p>
                    </div>

                    @if ($ticket->photo_path)
                        <div class="mb-6">
                            <h4 class="text-lg font-semibold mb-2">Bukti Foto</h4>
                            <img src="{{ asset('storage/' . $ticket->photo_path) }}" alt="Bukti Foto Laporan" class="max-w-lg rounded-lg shadow-md mt-2">
                        </div>
                    @endif

                    <hr class="my-6">

<div class="mt-8">
    <h4 class="text-xl font-bold mb-4">Diskusi / Tanggapan</h4>
    
    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
        <h5 class="text-lg font-semibold mb-3">Tulis Tanggapan</h5>
        
        <form action="{{ route('comments.store', $ticket) }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <textarea name="content" id="content" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Tulis tanggapan Anda di sini..."></textarea>
            </div>
            
            <div>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Kirim Tanggapan
                </button>
            </div>
        </form>
    </div>
    
    <div class="mt-4 space-y-4">
        @forelse ($ticket->comments as $comment)
            <div class="p-4 bg-white border rounded-lg shadow-sm">
                <div class="flex justify-between items-center text-sm">
                    <span class="font-bold @if($comment->user->is_admin ?? false) text-red-600 @else text-gray-800 @endif">
                        {{ $comment->user->name ?? 'Pengguna Tidak Dikenal' }}
                        @if($comment->user->is_admin ?? false) (Admin) @endif
                    </span>
                    <span class="text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                </div>
                <p class="mt-2 text-gray-700 whitespace-pre-wrap">{{ $comment->content }}</p>
            </div>
        @empty
            <p class="text-gray-500 italic">Belum ada tanggapan untuk laporan ini.</p>
        @endforelse
    </div>

</div>
</x-app-layout>