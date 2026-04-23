<x-app-layout>
    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white overflow-hidden rounded-xl shadow-md border border-slate-100 mb-8 p-6">
            <form method="POST" action="{{ route('posts.store') }}">
                @csrf
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-slate-700">Post Title</label>
                    <input type="text" name="title" id="title" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium text-slate-700">What's on your mind?</label>
                    <textarea name="content" id="content" rows="3" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <button type="submit" class="bg-indigo-600 text-white font-semibold py-2 px-5 rounded-lg shadow hover:bg-indigo-700 transition duration-150">Publish Post</button>
            </form>
        </div>

        <div class="space-y-6">
            @foreach ($posts as $post)
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 border border-slate-100 {{ $post->is_hidden ? 'border-l-4 border-l-red-500 bg-red-50' : '' }}">
                    
                    <h3 class="text-xl font-bold text-slate-900">
                        {{ $post->title }} 
                        @if($post->is_hidden) <span class="text-red-500 text-sm ml-2 font-medium">(Hidden)</span> @endif
                    </h3>
                    
                    <p class="text-slate-700 mt-2 whitespace-pre-wrap">{{ $post->content }}</p>
                    
                    <div class="mt-4 flex items-center space-x-3 text-sm text-slate-500 font-medium">
                        @if($post->user->avatar)
                            <img src="{{ asset('storage/' . $post->user->avatar) }}" class="w-8 h-8 rounded-full object-cover shadow-sm">
                        @else
                            <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs text-slate-500 font-bold">
                                {{ strtoupper(substr($post->user->name, 0, 1)) }}
                            </div>
                        @endif
                        <span>By {{ $post->user->name }} • {{ $post->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="mt-4 flex space-x-4 border-t border-slate-100 pt-4">
                        @if ($post->user_id === auth()->id())
                            <a href="{{ route('posts.edit', $post) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold transition-colors duration-150">Edit</a>
                        @endif

                        @if ($post->user_id === auth()->id() || auth()->user()->is_admin)
                            <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Are you sure you want to delete this?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-800 text-sm font-semibold transition-colors duration-150">Delete</button>
                            </form>
                        @endif

                        @if (auth()->user()->is_admin)
                            <form method="POST" action="{{ route('posts.hide', $post) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-slate-500 hover:text-slate-800 text-sm font-semibold transition-colors duration-150">
                                    {{ $post->is_hidden ? 'Unhide Post' : 'Hide Post' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>