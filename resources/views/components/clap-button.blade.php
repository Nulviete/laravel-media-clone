@props(['post'])


@auth
<div x-data="{
    hasClapped: {{ auth()->user()->hasClapped($post) ? 'true' : 'false' }},
    count: {{ $post->claps()->count() }},
    clap() {
    axios.post('/clap/{{ $post->id }}')
        .then(response => {
            this.hasClapped = !this.hasClapped;
            this.count = response.data.clapsCount; // Assuming the response returns the updated count
        })
        .catch(error => {
            console.error(error);
        });
    }
}" class="mt-4 border-t border-b p-4">
    <button class="flex gap-2 text-gray-500 hover:text-gray-900" @click="clap()">
        <template x-if="!hasClapped">
            <x-like-button />
        </template>

        <template x-if="hasClapped">
            <x-unlike-button />
        </template>


        <span x-text="count"></span>

    </button>
</div>
@endauth
