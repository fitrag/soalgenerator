<div class="space-y-8">
    <!-- Header -->
    <div class="space-y-2">
        <h1 class="text-3xl font-bold tracking-tight text-white">{{ __('Statistics') }}</h1>
        <p class="text-zinc-400">{{ __('Overview of system activity and performance.') }}</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Users -->
        <div class="p-6 rounded-2xl bg-zinc-900/30 border border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-zinc-400">{{ __('Total Users') }}</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $totalUsers }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Exams -->
        <div class="p-6 rounded-2xl bg-zinc-900/30 border border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-zinc-400">{{ __('Total Exams') }}</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $totalExams }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center text-purple-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Questions -->
        <div class="p-6 rounded-2xl bg-zinc-900/30 border border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-zinc-400">{{ __('Total Questions') }}</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $totalQuestions }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Exams -->
        <div class="space-y-4">
            <h2 class="text-lg font-semibold text-white">{{ __('Recent Exams') }}</h2>
            <div class="bg-zinc-900/30 border border-zinc-800 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-zinc-900/50 border-b border-zinc-800">
                            <tr>
                                <th class="px-6 py-4 font-medium text-zinc-300">{{ __('Topic') }}</th>
                                <th class="px-6 py-4 font-medium text-zinc-300">{{ __('User') }}</th>
                                <th class="px-6 py-4 font-medium text-zinc-300 text-right">{{ __('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800">
                            @forelse($recentExams as $exam)
                                <tr class="hover:bg-zinc-900/50 transition-colors">
                                    <td class="px-6 py-4 text-white">{{ $exam->topic }}</td>
                                    <td class="px-6 py-4 text-zinc-400">{{ $exam->user->name }}</td>
                                    <td class="px-6 py-4 text-zinc-500 text-right">{{ $exam->created_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-zinc-500">{{ __('No exams found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Topics -->
        <div class="space-y-4">
            <h2 class="text-lg font-semibold text-white">{{ __('Top Topics') }}</h2>
            <div class="bg-zinc-900/30 border border-zinc-800 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-zinc-900/50 border-b border-zinc-800">
                            <tr>
                                <th class="px-6 py-4 font-medium text-zinc-300">{{ __('Topic') }}</th>
                                <th class="px-6 py-4 font-medium text-zinc-300 text-right">{{ __('Exams Generated') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800">
                            @forelse($topTopics as $topic)
                                <tr class="hover:bg-zinc-900/50 transition-colors">
                                    <td class="px-6 py-4 text-white">{{ $topic->topic }}</td>
                                    <td class="px-6 py-4 text-zinc-400 text-right font-medium">{{ $topic->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-8 text-center text-zinc-500">{{ __('No topics found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
