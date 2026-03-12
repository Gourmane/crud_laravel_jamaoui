
<x-masters>
<h1>profile Details</h1>

id : {{$details->id}}<br>
nom : {{$details->nom}}<br>
email : {{$details->email}}<br>
bio : {{$details->bio}}<br>

<a href="{{ route('profiles.index') }}">Retour</a>

        
</x-masters>
