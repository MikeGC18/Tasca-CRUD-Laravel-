<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de Categorías') }}
            </h2>
            <div class="flex gap-4">
                <a href="{{ route('tareas.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded ml-2">
                    ← Volver a tareas
                </a>
                <a href="{{ route('categories.create') }}" class="bg-gray-500 text-white px-4 py-2 rounded ml-2">
                    + Nueva categoría
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if($categorias->isEmpty())
                        <p class="text-center text-gray-500 py-4">No hay categorías creadas todavía.</p>
                    @else
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b-2 border-gray-100">
                                    <th class="py-4 px-2 text-gray-600 font-bold uppercase text-xs">Nombre</th>
                                    <th class="py-4 px-2 text-gray-600 font-bold uppercase text-xs text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categorias as $categoria)
                                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                        <td class="py-4 px-2 font-medium">
                                            {{ $categoria->name }}
                                        </td>
                                        <td class="py-4 px-2 text-right">
                                            <form method="POST" action="{{ route('categories.destroy', $categoria) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-red-500 hover:text-red-700 font-semibold text-sm transition"
                                                        onclick="return confirm('¿Estás seguro? Se borrarán las tareas asociadas a esta categoría.')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>