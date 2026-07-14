<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use App\Notifications\UserStagnationNotification;



class FirebaseController extends Controller
{


    public function users(){
        $factory = (new Factory)
            ->withServiceAccount(env('GOOGLE_APPLICATION_CREDENTIALS'));

        $auth = $factory->createAuth();

        $users = $auth->listUsers();

        return view('users', ['users' => $users]);
    }

    public function getUsers()
    {
        $factory = (new Factory)
            ->withServiceAccount(env('GOOGLE_APPLICATION_CREDENTIALS'));

        $auth = $factory->createAuth();

        $users = $auth->listUsers();

        $userArray = [];
        foreach ($users as $user) {
            $userArray[$user->uid] = $user;
        }
        return $userArray;
    }


    public function login(Request $request){

        $email = $request->input('email');
        $password = $request->input('password');

        $factory = (new Factory)
        ->withServiceAccount(env('GOOGLE_APPLICATION_CREDENTIALS'))
        ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

        $database = $factory->createDatabase();

        $reference = $database->getReference('admin');
        $data = $reference->getValue();

        foreach ($data as $admin) {
            if ($admin['id'] == $email && $admin['mot de passe'] == $password) {

                return redirect()->route('users');

            }
        }

        return redirect()->back()->with('error', 'The login credentials are incorrect !');

    }


    public function userTrajectory($userId)
    {
        $factory = (new Factory)
            ->withServiceAccount(env('GOOGLE_APPLICATION_CREDENTIALS'))
            ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

        $database = $factory->createDatabase();

        $reference = $database->getReference('trajets');
        $allTrajets = $reference->getValue();

        $userTrajets = [];
        foreach ($allTrajets as $key => $trajet) {
            if (isset($trajet['utilisateurId']) && $trajet['utilisateurId'] == $userId) {
                $userTrajets[$key] = $trajet;
            }
        }

        if (empty($userTrajets)) {
            $userTrajets = [];
        }

        return view('map')->with('trajectoryData', $userTrajets);
    }


}
