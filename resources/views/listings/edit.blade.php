<form method="POST" action="/listings/{{$listing->id}}" enctype="multipart/form-data">
    @csrf {{--cross-site protection--}}
    @method('PUT')
    
     {{--
        1-give every input a name 
        2- to keep old data in form, set value of input to old. i.e value="{{$listing->company}}"
        
        --}}
    @error('company')
        <p class="text-red-500 text-xs mt-1">{{$message}} </p>
    @enderror
    
    </form>