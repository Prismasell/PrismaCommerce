<x-filament-panels::page>
    <div class="fi-ta overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <table class="w-full text-start text-sm">
            <thead class="bg-gray-50 dark:bg-white/5">
                <tr>
                    <th class="px-4 py-3 text-start font-semibold">Plugin</th>
                    <th class="px-4 py-3 text-start font-semibold">Version</th>
                    <th class="px-4 py-3 text-start font-semibold">Status</th>
                    <th class="px-4 py-3 text-start font-semibold">Trust</th>
                    <th class="px-4 py-3 text-start font-semibold">Capabilities</th>
                    <th class="px-4 py-3 text-start font-semibold">Runtime state</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                @forelse ($plugins as $plugin)
                    <tr>
                        <td class="px-4 py-3">
                            <span class="font-medium">{{ $plugin['name'] }}</span>
                            <span class="block text-xs text-gray-500">{{ $plugin['slug'] }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $plugin['version'] }}</td>
                        <td class="px-4 py-3">{{ $plugin['status'] }}</td>
                        <td class="px-4 py-3">{{ $plugin['trust'] }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $plugin['capabilities'] }}</td>
                        <td class="px-4 py-3">
                            <x-filament::badge :color="$plugin['state'] === 'booted' ? 'success' : ($plugin['state'] === 'errored' ? 'danger' : 'gray')">
                                {{ $plugin['state'] }}
                            </x-filament::badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                            No plugins installed. Add one under the <code>plugins/</code> directory.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
