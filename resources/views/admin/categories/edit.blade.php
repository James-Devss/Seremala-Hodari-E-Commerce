<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-gray-900">&larr; Back</a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Category:') }} <span class="text-[#566d46]">{{ $category->name }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Category Name</label>
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                        @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="w-full bg-[#566d46] text-white font-bold py-3 rounded-xl hover:bg-[#455838] transition shadow-md">
                        Update Category
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>