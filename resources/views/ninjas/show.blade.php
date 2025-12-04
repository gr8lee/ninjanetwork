
    <x-layout>
        <p> {{$ninja->name}}</p>

        <div class="bg-gray-200 p-4 rounded">
        <p><strong>Skill Level:</strong>{{$ninja->skill}}</p>
        <p><strong>About Me:</strong></p>
        <p>{{$ninja->bio}}</p>
        </div>
       
        {{-- Dojo Information --}}
        <div class="border-2 border-dashed bg-whte px-4 pb-4 my-4 rounded">
            <h3>Dojo Information</h3>
            <p><strong>Dojo name:</strong> {{$ninja->dojo->name}}</p>
            <p><strong>Location:</strong> {{$ninja->dojo->location}}</p>
            <p><strong>About the Dojo:</strong></p>
            <p>{{$ninja->dojo->description}}</p>
        </div>
     
     <form action="{{ route('ninja.destroy' , $ninja->id)}}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn my-4">Delete Ninja</button>
     </form>
     




    </x-layout>
