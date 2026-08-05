<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.counselors.title')
    </x-slot>

    {!! view_render_event('admin.counselors.index.before') !!}

    <div class="flex flex-col gap-4">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="flex flex-col gap-2">
                {!! view_render_event('admin.counselors.index.breadcrumbs.before') !!}

                <x-admin::breadcrumbs
                    name="counselors"
                />

                {!! view_render_event('admin.counselors.index.breadcrumbs.after') !!}

                <div class="text-xl font-bold dark:text-white">
                    @lang('admin::app.counselors.title')
                </div>
            </div>

            <div class="flex items-center gap-x-2.5">
                {!! view_render_event('admin.counselors.index.create_button.before') !!}

                {!! view_render_event('admin.counselors.index.create_button.after') !!}
            </div>
        </div>

        <!-- Counselors Table -->
        {!! view_render_event('admin.counselors.index.datagrid.before') !!}

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-800">
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-300">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-300">Email</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-300">Created At</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($counselors->count() > 0)
                        @foreach ($counselors as $counselor)
                            <tr class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-900">
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-full bg-brand-green flex items-center justify-center font-bold text-white">
                                            {{ substr($counselor->name, 0, 1) }}
                                        </div>
                                        <div class="font-medium text-gray-900 dark:text-white">{{ $counselor->name }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $counselor->email }}</td>
                                <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $counselor->created_at->format('d M Y') }}
                                </td>
                                <td class="px-4 py-4">
                                    @if (bouncer()->hasPermission('counselors.edit') || bouncer()->hasPermission('counselors.delete'))
                                        <div class="flex items-center gap-2">
                                            @if (bouncer()->hasPermission('counselors.edit'))
                                                <a href="{{ route('admin.counselors.edit', $counselor->id) }}" class="inline-flex items-center gap-1 rounded-md bg-blue-50 px-3 py-1.5 text-sm font-medium text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/30">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                    Edit
                                                </a>
                                            @endif

                                            @if (bouncer()->hasPermission('counselors.delete'))
                                                <form method="POST" action="{{ route('admin.counselors.destroy', $counselor->id) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this counselor?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center gap-1 rounded-md bg-red-50 px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/30">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">
                                @lang('admin::app.common.no-records-found')
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($counselors->hasPages())
            <div class="mt-4">
                {{ $counselors->links() }}
            </div>
        @endif

        {!! view_render_event('admin.counselors.index.datagrid.after') !!}
    </div>

    {!! view_render_event('admin.counselors.index.after') !!}
</x-admin::layouts>