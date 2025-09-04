<x-app-layout>
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Anonymous Reports</h1>

        <div class="flex space-x-2">
            <a href="{{ route('dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                Dashboard
            </a>
            <a href="{{ route('reports.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                File Report
            </a>
        </div>
    </div>

    <ul class="mt-6 space-y-4">
        @forelse ($reports ?? [] as $report)
            <li class="p-4 rounded-lg shadow border-l-4
                @if($report->status === 'success') border-green-500 bg-green-50
                @else border-red-500 bg-red-50 @endif">
                
                <h2 class="text-lg font-semibold mb-1">{{ $report->title ?? 'Untitled Report' }}</h2>
                <p class="mb-2">{{ $report->description ?? 'No description provided.' }}</p>

                <span class="px-2 py-1 rounded text-white text-sm
                    @if($report->status === 'success') bg-green-500
                    @else bg-red-500 @endif">
                    {{ ucfirst($report->status ?? 'pending') }}
                </span>
            </li>
        @empty
            <p class="text-gray-500">No reports found.</p>
        @endforelse
    </ul>
</x-app-layout>
