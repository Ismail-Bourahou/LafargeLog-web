@extends('sidebar')
@section('content')
    <style>
        h1 {
            color: #554630;
            margin-left: 800px;
            margin-top: 70px;
        }

        #notification-list {
            list-style-type: none;
            padding: 0;
            margin-left: 500px;
            margin-right: 300px;
        }

        #noti {
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #dfd7c4;
        }

        .new-notification {
            background-color: #ffefc5;
        }

.view-location-button {
    position: absolute;
    right: 19%;
    margin-top: -24px;
    padding: 12px 16px;
    background-color: #554630;
    color: #fff;
    text-decoration: none;
    border-radius: 20px;
    transition: background-color 0.3s ease;

}

.view-location-button:hover {
    background-color: #6f614c;
}

    </style>

        <h1><i class='bx bx-bell icon' ></i>&nbsp;Notifications</h1>
        <ul id="notification-list">
            @foreach ($notifications as $notification)
                <li class="{{ $notification['isNew'] ? 'new-notification' : '' }}" id="noti">
            The user <strong>{{ $notification['userFullName'] }}</strong> stayed <strong>{{ $notification['timeSpent'] }} min</strong> in the same place.<br>
            <strong>Notified At:</strong> {{ $notification['notifiedAt'] }}
            <a href="https://www.google.com/maps?q={{ $notification['latitude'] }},{{ $notification['longitude'] }}" target="_blank" class="view-location-button">
                <i class="fas fa-map-marker-alt fa-lg"></i>
            </a>
        </li>
            @endforeach
        </ul>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notificationItems = document.querySelectorAll('.new-notification');
            notificationItems.forEach(item => {
                setTimeout(() => {
                    item.classList.remove('new-notification');
                }, 10000); // Change background after 10 seconds
            });
        });
    </script>
@endsection
