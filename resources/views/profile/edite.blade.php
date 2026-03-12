<x-masters>
   <h1>Modifier profile</h1>
   <form method="POST" action="{{route('profiles.update',$profile->id)}}">
      @method('PUT')
    @csrf
     Nom : <input type="text" name="nom" style="border: 1px solid black;" value="{{$profile->nom}}"/><br>
    email : <input type="email" name="email" style="border: 1px solid black;" value="{{$profile->email}}"/><br>
    password : <input type="text" name="password" style="border: 1px solid black;" value="{{$profile->password}}"/><br>
    bio : <textarea name="bio" style="border: 1px solid black;" >{{$profile->bio}}</textarea><br>
     <input type="submit" value="modifier"style="background-color: lightblue; border: 1px solid black;"/>
   </form>

</x-masters>
