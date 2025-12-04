<x-layout>
    <x-slot:title>
        Edit Task
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mt-8">Edit Task</h1>

        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <form method="POST" action="/tasks/{{ $task->id }}">
                    @csrf
                    @method('PUT')

                    <!-- Description -->
                    <div class="form-control w-full">
                        <label class="label">
                            <span class="label-text">Description</span>
                        </label>
                        <textarea
                            name="description"
                            class="textarea textarea-bordered w-full resize-none @error('description') textarea-error @enderror"
                            rows="4"
                            maxlength="255"
                            required
                        >{{ old('description', $task->description) }}</textarea>

                        @error('description')
                            <div class="label mt-1">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="card-actions justify-between mt-4">
                        <a href="/tasks" class="btn btn-ghost btn-sm">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            Update Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
