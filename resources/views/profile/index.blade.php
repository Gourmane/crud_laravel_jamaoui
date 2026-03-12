
<x-masters>
<h1>profile</h1>

<table border="1" cellspacing="0" cellpadding="8">
    <tr>
        <th style="border: 1px solid black;">ID</th>
        <th style="border: 1px solid black;">NOM</th>
        <th style="border: 1px solid black;">EMAIL</th>
        <th style="border: 1px solid black;">bio</th>
        <th style="border: 1px solid black;">ACTION</th>
    </tr>
@foreach($profiles as $p)
    <tr>
        <td style="border: 1px solid black;">{{$p->id}}</td>
        <td style="border: 1px solid black;">{{$p->nom}}</td>
        <td style="border: 1px solid black;">{{$p->email}}</td>
        <td style="border: 1px solid black;">{{Str::limit($p->bio, 50, '...')}}</td>
        <td style="border: 1px solid black;"><a style="background-color:rgb(21, 255, 0)" href="{{ route('profiles.show', $p->id) }}">Details</a></td>
          <td>
            <form action="{{route('profiles.edite',$p->id)}}" method="get">
                @csrf
                <button style="background-color:rgb(0, 21, 255)">modifier</button>
            </form>
        </td>
        <td>
            <form action="{{route('profiles.destroy',$p->id)}}" method="post">
                @method('DELETE')
                @csrf
                <button style="background-color:red">supprimer</button>
            </form>
        </td>
    </tr>
@endforeach
</table>

{{$profiles->links()}}

        
</x-masters>
