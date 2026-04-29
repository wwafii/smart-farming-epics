<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-800 leading-tight">
            {{ __('Application Logs (Developer Only)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-black text-green-400 overflow-hidden shadow-sm sm:rounded-lg p-6 font-mono text-sm">
                <h3 class="text-lg font-bold mb-4 text-white border-b border-gray-700 pb-2">Last 100 Log Lines</h3>
                <pre class="whitespace-pre-wrap">{{ $logs ?: 'No logs found.' }}</pre>
            </div>
        </div>
    </div>
</x-app-layout>
