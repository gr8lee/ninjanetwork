<x-layout>
  
    <p>Samosa World</p>
    
    <h2>Currently Available Ninjas</h2>
    
   <ul>
   @foreach ($ninjas as $ninja)
   <li>
  <x-card href="{{route('ninja.show',  $ninja->id) }}" highlight="$ninja['age'] > '10'">
    <div>
      <h3>{{ $ninja->name }}</h3>
      <p> {{$ninja->dojo->name}}</p>
    </div>
  </x-card>
   </li>
       
   @endforeach
</ul>

{{ $ninjas->links() }}
</x-layout>
 
