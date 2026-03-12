@props(['user'])

<div>
   @foreach ($user as $u)
            <table border="1">
                <tr>
                    <th>id</th>
                    <th>nom</th>
                </tr>
                <tr>
                    <td>{{$u['id']}} </td>
                    <td>{{$u['nom']}}</td>
                </tr>
            </table>
            @endforeach
</div>