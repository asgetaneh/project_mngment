<x-layout title="Tasks">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">My Tasks</h1>
        @can('create-task')
        <a href="{{ route('tasks.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-2xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i>
            <span>New Task</span>
        </a>
        @endcan
    </div>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-6">Task</th>
                    <th class="text-left p-6">Project</th>
                    <th class="text-left p-6">Status</th>
                    <th class="text-left p-6">Due Date</th>
                    <th class="p-6"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-6 font-medium">{{ $task->title }}</td>
                    <td class="p-6 text-gray-600">{{ $task->project->project_name ?? '—' }}</td>
                    <td class="p-6">
                        <span class="px-4 py-1 text-xs rounded-full 
                            {{ $task->status == 'Done' ? 'bg-emerald-100 text-emerald-700' : 
                               ($task->status == 'In Progress' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-700') }}">
                            {{ $task->status }}
                        </span>
                    </td>
                    <td class="p-6 text-sm">{{ $task->due_date }}</td>
                    <td class="p-6 text-right">
                        <a href="{{ route('tasks.show', $task) }}" class="text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-12 text-center text-gray-500">No tasks assigned yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-layout>