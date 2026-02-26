<!DOCTYPE html>
<html>

<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex justify-center items-center">

    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-xl">
        <h1 class="text-2xl font-bold mb-6 text-center">Todo App</h1>

        <form method="POST" action="{{ route('todos.store') }}" class="flex gap-2 mb-6">
            @csrf
            <input type="text" name="title"
                class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Nouvelle tâche">

            <button class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                Ajouter
            </button>
        </form>

        <ul class="space-y-3">
            @foreach ($todos as $todo)
                <li class="flex justify-between items-center bg-gray-50 p-3 rounded-lg">
                    <span class="{{ $todo->completed ? 'line-through text-gray-400' : '' }}">
                        {{ $todo->title }}
                    </span>

                    <div class="flex gap-2">

                        <form method="POST" action="{{ route('todos.toggle', $todo->id) }}">
                            @csrf
                            @method('PATCH')

                            @if (!$todo->completed)
                                <button
                                    class="bg-green-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-green-600 transition">
                                    Marquer comme terminée
                                </button>
                            @else
                                <button
                                    class="bg-yellow-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-yellow-600 transition">
                                    Réactiver
                                </button>
                            @endif
                        </form>
                        <form method="POST" action="{{ route('todos.destroy', $todo->id) }}">
                            @csrf
                            @method('DELETE')

                            <button
                                class="bg-red-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-red-600 transition">
                                Supprimer
                            </button>
                        </form>

                    </div>
                </li>
            @endforeach
        </ul>
    </div>

</body>

</html>
