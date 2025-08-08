<div class="flex bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 mb-8">
    <div class="p-5 flex-1">
        <a href="{{ route('post.show', [
    'username' => $post->user->username,
    'post' => $post->slug,
]) }}">
            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                {{ $post->title }}
            </h5>
        </a>
        <div class="mb-3 font-normal text-gray-700 dark:text-gray-400">{{ Str::words($post->content, 20) }}</div>
        <div class="text-gray-400 text-sm flex gap-2 items-center">
            <a href="{{ route('profile.show', [$post->user->username]) }}" class="flex items-center hover:underline">
                <x-user-avatar :user="$post->user" size="w-8 h-8" />
                <span class="inline-flex items-center ml-2">
                    <span class="font-semibold text-gray-900 dark:text-white pr-2">{{ $post->user->name }}</span>
            </a>
            {{ $post->createdAt() }}
            <span class="inline-flex gap-1 items-center pl-2">
                <x-like-button size="size-5" />
                {{ $post->claps_count }}
            </span>
        </div>
    </div>
    <a href="{{ route('post.show', [
    'username' => $post->user->username,
    'post' => $post->slug,
]) }}">
        <img class="rounded-r-lg w-48 h-52 object-cover" src="{{ $post->imageUrl('preview') }}" alt="" />
    </a>
</div>