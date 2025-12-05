<div>
    @forelse ($polls as $poll)
        <div class="mb-4">
            <h3 class="text-lg mb-2 font-bold">{{ $poll->title }}</h3>
            @foreach ($poll->options as $option)
                <div class="mb-2">
                    <button class="btn" wire:click.prevent="vote({{ $option->id }})">Vote</button>
                   {{ $option->name }} {{ $option->votes->count() }} votes 
                </div>
            @endforeach
        </div>
    @empty
        <p>No polls found</p>
    @endforelse
</div>
