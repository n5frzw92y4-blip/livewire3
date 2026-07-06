<div>
    <h2 class="text-2xl font-bold mb-6">Create New Article</h2>

    <form wire:submit="save" class="space-y-6">

        <div>
            <label class="block font-medium">Title</label>
            <input type="text" wire:model="form.title" class="border p-2 w-full rounded">
            @error('form.title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium">Content</label>
            <textarea wire:model="form.content" class="border p-2 w-full rounded" rows="4"></textarea>
            @error('form.content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium mb-2">Category</label>
            <div class="flex gap-4">
                <label><input type="radio" wire:model="form.category" value="news"> News</label>
                <label><input type="radio" wire:model="form.category" value="tutorial"> Tutorial</label>
            </div>
        </div>



        <div>
            <label class="font-medium">
                <input type="checkbox" wire:model="form.published" class="mr-2"> Publish immediately
            </label>
        </div>

        <div wire:dirty wire:target="form.title, form.content, form.category, form.tags, form.published">
            <span class="text-amber-500 text-sm font-semibold">⚠️ You have unsaved changes!</span>
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-500">
            Save Article
        </button>
    </form>
</div>
