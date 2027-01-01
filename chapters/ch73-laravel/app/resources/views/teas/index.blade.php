<x-page title="Our teas">
    <ul>
        @forelse ($teas as $slug => $tea)
            <li><a href="{{ route('teas.show', $slug) }}">{{ $tea['name'] }}</a>, {{ $tea['minutes'] }} minutes</li>
        @empty
            <li>There's nothing here at the moment.</li>
        @endforelse
    </ul>
    @unless ($evening)
        <a href="{{ route('teas.index', ['evening' => 1]) }}">Only without caffeine</a>
    @endunless
</x-page>
