<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Усі новини</h1>
            @auth
                <a href="{{ route('news.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Додати новину</a>
            @else
                <div class="space-x-2">
                    <a href="{{ route('login') }}" class="text-blue-600 underline">Увійти</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Реєстрація</a>
                </div>
            @endauth
        </div>

        @foreach($news as $item)
            <div class="bg-white p-6 rounded shadow mb-4">
                <div class="flex justify-between items-start">
                    <h2 class="text-xl font-semibold">
                        <a href="{{ route('news.show', $item) }}" class="text-blue-600 hover:underline">{{ $item->title }}</a>
                    </h2>
                    @if(auth()->id() === $item->user_id)
                        <form action="{{ route('news.destroy', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 text-sm hover:underline">Видалити</button>
                        </form>
                    @endif
                </div>
                <p class="text-sm text-gray-500 mb-2">Автор: {{ $item->user->name }} | {{ $item->created_at->format('d.m.Y H:i') }}</p>
                <p class="text-gray-700">{{ Str::limit($item->content, 150) }}</p>
            </div>
        @endforeach
    </div>
</x-app-layout>