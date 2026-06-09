<div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
    <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ $title }}</h3>
        <span class="text-xs text-gray-400">{{ count($rows) }} {{ Str::plural('row', count($rows)) }}</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                <tr>
                    @foreach($headers as $header)
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($rows as $row)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                    @foreach($row as $cell)
                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{!! $cell !!}</td>
                    @endforeach
                </tr>
                @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="px-4 py-12 text-center text-sm text-gray-400 dark:text-gray-500">
                        {{ $empty }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
