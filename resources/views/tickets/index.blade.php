<x-app-layout>
    <div class="p-6 bg-white border-b border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                    </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($tickets as $ticket)
                    <tr>
                        {{-- Kolom STATUS --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            
                            @php
                                // 1. Tentukan class CSS Tailwind berdasarkan status
                                $badgeColor = '';
                                switch ($ticket->status) {
                                    case 'Pending':
                                        $badgeColor = 'bg-red-500 text-white'; // Merah
                                        break;
                                    case 'In Progress':
                                        $badgeColor = 'bg-yellow-400 text-gray-800'; // Kuning
                                        break;
                                    case 'Resolved':
                                        $badgeColor = 'bg-green-500 text-white'; // Hijau
                                        break;
                                    default:
                                        $badgeColor = 'bg-gray-300 text-gray-800'; // Default
                                }
                            @endphp
                            
                            {{-- 2. Tampilkan Badge dengan styling Tailwind --}}
                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium {{ $badgeColor }}">
                                {{ $ticket->status }}
                            </span>

                        </td>
                        
                        </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>