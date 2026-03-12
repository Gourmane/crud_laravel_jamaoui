<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Profile;

class ProfileController extends Controller
{
    public function index(){
       $profiles = Profile::paginate(10);
        return view('profile.index' , compact('profiles'));
    }

    public function show(Request $request){
        $id = (int)$request->id;
        $details = Profile::findOrFail($id);
        return view('profile.show' , compact('details'));

    }

    public function create(){
        return view('profile.create');
    }

   public function store(Request $request){
    //dd($request);

    $name = $request->nom;
    $email = $request->email;
    $password = $request->password;
    $bio = $request->bio;

    $request->validate([
        'nom' => 'required'
    ]);

    //Profile::create($request->post()); 9adia gharad walkin mn a7san la 
     
    Profile::create([
        'nom'=>$name,
        'email'=>$email,
        'password'=>$password,
        'bio'=>$bio

    ]);


    return redirect()->route('profiles.index');
   }

   public function destroy(Profile $profile){
    
        $profile->delete();
        return redirect()->route('profiles.index');
   }

   public function edite(Profile $profile){
    return view('profile.edite',compact('profile'));
   }

   public function update(Request $request,Profile $profile) 
{

    $profile->update([
        'nom' => $request->nom,
        'email' => $request->email,
        'bio' => $request->bio,
        'password' => $request->password,
    ]);

    return redirect()->route('profiles.show',$profile->id);

}
}