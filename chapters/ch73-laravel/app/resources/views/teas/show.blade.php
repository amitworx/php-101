<x-page :title="$tea['name']">
    <p>Let it stand for {{ $tea['minutes'] }} minutes.</p>

    <form method="post" action="{{ route('brews.store') }}">
        @csrf
        <input type="hidden" name="tea" value="{{ $slug }}">
        <label for="cups">How many cups?</label>
        <input id="cups" name="cups" type="number" value="{{ old('cups', 2) }}" @error('cups') aria-invalid="true" @enderror>
        @error('cups')
            <p class="error">{{ $message }}</p>
        @enderror
        <button>How much tea do I need?</button>
    </form>
</x-page>
