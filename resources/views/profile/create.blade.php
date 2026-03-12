<x-masters>
   <form method="POST" action="/profiles/store">
    @csrf
     Nom : <input type="text" name="nom" style="border: 1px solid black;"/><br>
    email : <input type="email" name="email" style="border: 1px solid black;"/><br>
    password : <input type="text" name="password" style="border: 1px solid black;"/><br>
    bio : <textarea name="bio" style="border: 1px solid black;"></textarea><br>
     <input type="submit" style="background-color: lightblue; border: 1px solid black;"/>
   </form>

</x-masters>
