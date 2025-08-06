<x-layout>

<h2>
  {{$listing['title']}}
</h2>
<p>
  {{$listing['description']}}
</p>

<form method="POST" action="/listings/{{$listing->id}}">
@csrf
@method('DELETE')
<button class="text-red-500">
  <i class="fa-solid fa-trash"></i>
  Delete
</button>
</form>

</x-layout>
    