<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Manage Companies</h2>
        <button wire:click="openCreateForm"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-sm">
            + New Company
        </button>
    </div>

    @if($showForm)
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">{{ $editingId ? 'Edit Company' : 'Create Company' }}</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Company Name</label>
                    <input type="text" wire:model="name" class="mt-1 w-full rounded-lg border-slate-300">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email Address</label>
                    <input type="email" wire:model="email" class="mt-1 w-full rounded-lg border-slate-300">
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="flex gap-3">
                    <button wire:click="save"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Save</button>
                    <button wire:click="cancel"
                        class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-4 py-2 rounded-lg">Cancel</button>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">API Key</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($companies as $company)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-800">{{ $company->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $company->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-slate-600">
                            <div class="flex items-center gap-2">
                                <span>{{ substr($company->api_key, 0, 8) }}…{{ substr($company->api_key, -8) }}</span>
                                <button wire:click="regenerateApiKey({{ $company->id }})"
                                    class="text-indigo-600 hover:text-indigo-800 text-xs underline">Regenerate</button>
                            </div>
                            @if(session()->has('new_api_key_' . $company->id))
                                <div class="mt-1 text-green-600 text-xs">New key: {{ session('new_api_key_' . $company->id) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <button wire:click="edit({{ $company->id }})"
                                class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                            <button wire:click="delete({{ $company->id }})"
                                onclick="confirm('Delete company?') || event.stopImmediatePropagation()"
                                class="text-red-600 hover:text-red-900">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">No companies yet. Click "New Company"
                            to add one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>