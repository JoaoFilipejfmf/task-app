@props(['task'])

<div class="card bg-base-100 shadow">
    <div class="card-body">
        <div class="flex space-x-3">
            <div class="min-w-0 flex-1">
                <div class="flex justify-between w-full">
                    <div class="flex items-center gap-1">
                        <span class="text-sm font-semibold">{{ $task->user ? $task->user->name : 'Anônimo' }}</span>
                        <span class="text-base-content/60">·</span>
                        <span class="text-sm text-base-content/60">{{ $task->created_at->diffForHumans() }}</span>
                    </div>

                    {{-- Ações: editar, deletar, alternar status --}}
                    <div class="flex gap-1">
                        @can('update', $task)
                        <a href="/tasks/{{ $task->id }}/edit" class="btn btn-ghost btn-xs">
                            Editar
                        </a>
                        <form method="POST" action="/tasks/{{ $task->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Tem certeza de que deseja excluir esta tarefa?')"
                                class="btn btn-ghost btn-xs text-error">
                                Excluir
                            </button>
                        </form>
                        <form method="POST" action="/tasks/{{ $task->id }}/toggle-status">
                            @csrf
                            <button type="submit"
                                class="btn btn-ghost btn-xs {{ $task->concluded ? 'btn-success' : 'btn-warning' }}">
                                {{ $task->concluded ? 'Concluída' : 'Pendente' }}
                            </button>
                        </form>
                        @endcan
                    </div>
                </div>

                <p class="mt-1">{{ $task->description }}</p>
            </div>
        </div>
    </div>
</div>
