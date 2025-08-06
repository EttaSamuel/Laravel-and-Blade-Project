<form method="POST" action="/listings" enctype="multipart/form-data">
@csrf

 {{--
    1-give every input a name 
    2- to keep old data in form, set value of input to old. i.e value="{{old('company')}}"
    
    --}}
@error('company')
    <p class="text-red-500 text-xs mt-1">{{$message}} </p>
@enderror

</form>