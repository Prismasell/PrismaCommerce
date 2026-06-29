<x-filament-panels::page>
    <div class="fi-ta overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <table class="w-full text-start text-sm">
            <thead class="bg-gray-50 dark:bg-white/5">
                <tr>
                    <th class="px-4 py-3 text-start font-semibold">Theme</th>
                    <th class="px-4 py-3 text-start font-semibold">Version</th>
                    <th class="px-4 py-3 text-start font-semibold">Status</th>
                    <th class="px-4 py-3 text-start font-semibold">Trust</th>
                    <th class="px-4 py-3 text-start font-semibold">Supports</th>
                    <th class="px-4 py-3 text-end font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                @forelse ($themes as $theme)
                    <tr>
                        <td class="px-4 py-3">
                            <span class="font-medium">{{ $theme['name'] }}</span>
                            <span class="block text-xs text-gray-500">{{ $theme['slug'] }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $theme['version'] }}</td>
                        <td class="px-4 py-3">{{ $theme['status'] }}</td>
                        <td class="px-4 py-3">{{ $theme['trust'] }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $theme['supports'] }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                @if ($theme['active'])
                                    <x-filament::badge color="success">Active</x-filament::badge>
                                @elseif ($theme['activatable'])
                                    <x-filament::button size="xs" wire:click="activate('{{ $theme['slug'] }}')">
                                        Activate
                                    </x-filament::button>
                                    <x-filament::button size="xs" color="gray" wire:click="preview('{{ $theme['slug'] }}')">
                                        Preview
                                    </x-filament::button>
                                @else
                                    <span class="text-xs text-gray-400">disabled</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                            No themes installed. Add one under the <code>themes/</code> directory.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
