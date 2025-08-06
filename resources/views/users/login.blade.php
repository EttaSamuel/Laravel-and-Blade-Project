<form method="POST" action="/users/authenticate">
    @csrf
    <div class="mb-6">
        <label for="name" class="inline-block text-lg mb-2">
            Name
        </label>
        <input name="name" type="text" value="{{old('name')}}" class="border border-gray-200 rounded p-2 w-full">
    
        @error('name')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
    </form>