<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="mb-4">
            <a href="{{ route('news.index') }}" class="text-blue-600 hover:underline">← Назад до новин</a>
        </div>

        <div class="bg-white p-6 rounded shadow mb-6">
            <h1 class="text-3xl font-bold mb-2">{{ $news->title }}</h1>
            <p class="text-sm text-gray-500 mb-4">Автор: {{ $news->user->name }} | {{ $news->created_at->format('d.m.Y H:i') }}</p>
            <div class="text-gray-800 whitespace-pre-line">{{ $news->content }}</div>
        </div>

        <h2 class="text-xl font-bold mb-4">Коментарі ({{ $news->comments->count() }})</h2>

        @auth
            <form action="{{ route('comments.store') }}" method="POST" class="bg-white p-4 rounded shadow mb-6">
                @csrf
                <input type="hidden" name="news_id" value="{{ $news->id }}">
                <textarea name="body" rows="3" class="w-full border rounded p-2 mb-2" placeholder="Напишіть коментар..." required></textarea>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Відправити</button>
            </form>
        @else
            <p class="mb-6 text-gray-600"><a href="{{ route('login') }}" class="text-blue-600 underline">Увійдіть</a>, щоб залишити коментар.</p>
        @endauth

        @foreach($news->comments as $comment)
            <div class="bg-gray-50 p-4 rounded border mb-3">
                <div class="flex justify-between text-sm text-gray-500 mb-1">
                    <strong>{{ $comment->user->name }}</strong>
                    <div class="flex items-center space-x-3">
                        <span>{{ $comment->created_at->diffForHumans() }}</span>
                        @if(auth()->id() === $comment->user_id)
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Видалити</button>
                            </form>
                        @endif
                    </div>
                </div>
                <p>{{ $comment->body }}</p>
            </div>
        @endforeach
    </div>
</x-app-layout>