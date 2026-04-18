<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <a href="{{ route('tareas.create') }}" class="bg-gray-500 text-white px-4 py-2 rounded ml-2">Nueva Tarea</a>
        <a href="{{ route('categories.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded ml-2">Categorías</a>
        <table class="w-full mt-6 bg-white border">
            <thead>
                <tr>
                    <th class="border px-4 py-2">Tarea</th>
                    <th class="border px-4 py-2">Categoría</th>
                    <th class="border px-4 py-2">Descripcion</th>
                    <th class="border px-4 py-2">Fecha de creación</th>
                    <th class="border px-4 py-2">Fecha para hacer la tarea</th>
                    <th class="border px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tareas as $tarea)
                <tr>
                    <td class="border px-4 py-2">{{ $tarea->title }}</td>
                    <td class="border px-4 py-2">{{ $tarea->categoria->name ?? 'S/N' }}</td>
                    <td class="border px-4 py-2">{{ $tarea->description }}</td>
                    <td class="border px-4 py-2">{{ $tarea->created_at->format('d/m/Y') }}</td>
                    <td class="border px-4 py-2">{{ $tarea->due_date ? \Carbon\Carbon::parse($tarea->due_date)->format('d/m/Y') : 'Sin fecha' }}</td>
                    <td class="border px-4 py-2">
                        <div class="flex items-center gap-3">
                            {{-- Botón Editar --}}
                            <a href="{{ route('tareas.edit', $tarea) }}" 
                            class="inline-flex items-center px-3 py-1 bg-yellow-100 border border-transparent rounded-md font-semibold text-xs text-yellow-700 uppercase tracking-widest hover:bg-yellow-200 active:bg-yellow-300 focus:outline-none focus:border-yellow-900 focus:ring ring-yellow-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Editar
                            </a>
                            {{-- Botón Eliminar --}}
                            <form action="{{ route('tareas.destroy', $tarea) }}" method="POST" class="inline">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('¿Seguro que quieres borrar esta tarea?')"
                                        class="inline-flex items-center px-3 py-1 bg-red-100 border border-transparent rounded-md font-semibold text-xs text-red-700 uppercase tracking-widest hover:bg-red-200 active:bg-red-300 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>