<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Tarea') }}: <span class="text-indigo-600">{{ $tarea->title }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 shadow-sm">
                    <p class="font-bold">¡Atención!</p>
                    <p class="text-sm">Revisa los campos marcados en rojo antes de guardar los cambios.</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6">
                    <form action="{{ route('tareas.update', $tarea) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{--Título --}}
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700">Título de la Tarea</label>
                            <input type="text" name="title" id="title"
                                   value="{{ old('title', $tarea->title) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('title') border-red-500 @enderror">
                            @error('title')
                                <p class="text-red-500 text-xs mt-1 italic">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
                            <textarea name="description" id="description" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-500 @enderror">{{ old('description', $tarea->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1 italic">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Fecha Límite --}}
                        <div>
                            <label for="due_date" class="block text-sm font-medium text-gray-700">¿Cuándo piensas hacerla?</label>
                            <input type="date" name="due_date" id="due_date"
                                   {{-- Importante: format('Y-m-d') es necesario para que el input date lo entienda --}}
                                   value="{{ old('due_date', $tarea->due_date ? \Carbon\Carbon::parse($tarea->due_date)->format('Y-m-d') : '') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('due_date') border-red-500 @enderror">
                            @error('due_date')
                                <p class="text-red-500 text-xs mt-1 italic">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Categoría --}}
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700">Categoría</label>
                            <select name="category_id" id="category_id" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('category_id') border-red-500 @enderror">
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $tarea->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-xs mt-1 italic">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Botones --}}
                        <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                            <a href="{{ route('tareas.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded ml-2">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-gray-500 text-white px-4 py-2 rounded ml-2">
                                Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>