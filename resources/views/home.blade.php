<x-layout>
    <x-slot:title>
        Lista de tarefas
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mt-8">Suas Tarefas</h1>

        <!-- Task Form -->
        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <form method="POST" action="/tasks">
                    @csrf
                    <div class="form-control w-full">
                        <textarea name="description" placeholder="Descreva sua tarefa"
                            class="textarea textarea-bordered w-full resize-none @error('description') textarea-error @enderror"
                            rows="4" maxlength="255">{{ old('description') }}</textarea>

                        @error('description')
                        <div class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </div>
                        @enderror
                    </div>

                    <div class="mt-4 flex items-center justify-end">
                        <button type="submit" class="btn btn-primary btn-sm">
                            Adicionar Tarefa
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Feed de Tasks -->
        <div class="space-y-4 mt-8">
            @forelse ($tasks as $task)
                <x-task :task="$task" />
            @empty
            <div class="hero py-12">
                <div class="hero-content text-center">
                    <div>
                        <svg class="mx-auto h-12 w-12 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h.01M15 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                            </path>
                        </svg>
                        <p class="mt-4 text-base-content/60">Nenhuma tarefa ainda. Adicione a primeira!</p>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</x-layout>
