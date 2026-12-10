<x-app-layout>
    <div class="max-w-2xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-6">Створити новину</h1>
        <form action="{{ route('news.store') }}" method="POST" class="bg-white p-6 rounded shadow">
            @csrf
            <div class="mb-4">
                <label class="block font-medium mb-1">Заголовок</label>
                <input type="text" name="title" class="w-full border rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block font-medium mb-1">Текст новини</label>
                <textarea name="content" rows="5" class="w-full border rounded p-2" required></textarea>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Опублікувати</button>
        </form>
    </div>
</x-app-layout>