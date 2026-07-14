<?php

namespace App\Http\Controllers;

use Google\Cloud\Datastore\DatastoreClient;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    protected $datastore;
    protected $firebaseController;

    public function __construct(FirebaseController $firebaseController)
    {
        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . env('GOOGLE_APPLICATION_CREDENTIALS'));

        $this->datastore = new DatastoreClient([
            'projectId' => env('GOOGLE_CLOUD_PROJECT_ID'),
            'keyFilePath' => env('GOOGLE_APPLICATION_CREDENTIALS')
        ]);
        $this->firebaseController = $firebaseController;
    }

    public function index()
    {
        try {
            $query = $this->datastore->query()
                ->kind('Notification')
                ->order('timestamp', 'DESCENDING');

            $results = $this->datastore->runQuery($query);

            $notifications = [];

            $users = $this->firebaseController->getUsers();
            $currentTime = new \DateTime();

            foreach ($results as $entity) {
                $userId = $entity['userId'];
                $userFullName = $users[$userId]->displayName ?? 'Utilisateur inconnu';

                $timeSpentInMinutes = ($entity['timeSpent'] / 1000) / 60;
                $timestamp = $entity['timestamp'];
                $notifiedAt = $entity['notifiedAt'];
                $isNew = ($currentTime->getTimestamp() - $timestamp->getTimestamp()) <= 300; // 5 minutes

                $notifications[] = [
                    'latitude' => $entity['latitude'],
                    'longitude' => $entity['longitude'],
                    'timestamp' => $timestamp->format('Y-m-d H:i:s'),
                    'timeSpent' => round($timeSpentInMinutes, 2),
                    'userId' => $userId,
                    'userFullName' => $userFullName,
                    'notifiedAt' => $notifiedAt->format('Y-m-d H:i:s'),
                    'isNew' => $isNew,
                ];
            }

            return view('index', compact('notifications'));
        } catch (\Exception $e) {
            Log::error('Datastore error: '.$e->getMessage());

            return view('error', ['message' => 'Failed to retrieve notifications']);
        }
    }

    public function count()
    {
        try {
            $query = $this->datastore->query()->kind('Notification');
            $results = $this->datastore->runQuery($query);

            $count = iterator_count($results);

            return response()->json(['count' => $count]);
        } catch (\Exception $e) {
            Log::error('Datastore error: ' . $e->getMessage());
            return response()->json(['count' => 0]);
        }
    }
}
