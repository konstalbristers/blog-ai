

<div class="container mx-auto mt-6">
    <form method="POST" action="{{ route('ai.generate') }}">
        @csrf
        <label for="prompt">Enter blog title:</label>
        <input type="text" name="prompt" id="prompt" class="border w-full p-2" required>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 mt-2">Generate</button>
    </form>

    @error('error')
        <div class="text-red-600 mt-4">{{ $message }}</div>
    @enderror

    @isset($output)
        <div class="mt-6 p-4 border bg-gray-50">
            <h2 class="text-xl font-semibold">Generated Post:</h2>
            <textarea class="w-full border p-2 mt-2" rows="10">{{ $output }}</textarea>
        </div>
    @endisset
</div>
