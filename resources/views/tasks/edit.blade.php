<x-layout>
    <x-slot:title>
        Editar Tarefa
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mt-8">Editar Tarefa</h1>

        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <form method="POST" action="/tasks/{{ $task->id }}">
                    @csrf
                    @method('PUT')

                    <!-- Descrição -->
                    <div class="form-control w-full">
                        <label class="label">
                            <span class="label-text">Descrição</span>
                        </label>
                        <textarea
                            name="description"
                            class="textarea textarea-bordered w-full resize-none @error('description') textarea-error @enderror"
                            rows="4"
                            maxlength="255"
                            placeholder="Digite a descrição da tarefa"
                            required
                        >{{ old('description', $task->description) }}</textarea>

                        @error('description')
                            <div class="label mt-1">
                                <span class="label-text-alt text-error">
                                    {{ $message }}
                                </span>
                            </div>
                        @enderror
                    </div>

                    <div class="card-actions justify-between mt-4">
                        <a href="/" class="btn btn-ghost btn-sm">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            Atualizar Tarefa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
