<div x-data="{ image: null }" class="space-y-2">
    <label for="image" class="block text-sm font-medium text-gray-700">
        {{ $label ?? 'Image' }}
    </label>
    <div class="relative">
        <input type="file" id="image" name="{{ $name ?? 'image' }}" accept="image/*"
            class="sr-only"
            @change="image = $event.target.files[0]"
            {{ $attributes }}
        >
            <label for="image" class="bg-white border-2 border-dashed border-gray-300 rounded-md p-2 flex flex-col items-center justify-center cursor-pointer hover:border-gray-400">
                <template x-if="!image">
                    <span class="text-xs font-light text-gray-500">
                        {{ __('Browse') }}
                    </span>
                </template>
                <template x-if="image">
                    <img :src="image instanceof File ? URL.createObjectURL(image) : '{{ asset('') }}'+image" 
                         alt="Preview" 
                         class="max-w-full h-32 object-contain mx-auto mt-2">
                </template>
            </label>
    </div>
    @error($name ?? 'image')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

