<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>

    <link flex href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>

@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap");
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        :root {
            --body-color: #ffffff;
            --sidebar-color: #6b5a39;
            --primary-color: #b7b2a9;
            --text-color: #ffffff;
            --toggle-color: #ddd;
            --transition: all 0.3s ease;
        }

        .nav_image img {
            height: 60px;
            width: 60px;
            border-radius: 50%;
            object-fit: cover;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 270px;
            background: var(--sidebar-color);
            padding: 15px 10px;
            box-shadow: 0 0 2px rgba(0, 0, 0, 0.1);

        }
        .flex {
            display: flex;
            align-items: center;
        }

        .logo_name {
            font-size: 30px;
            color: var(--text-color);
            font-weight: 500px;

        }
        .link {
            text-decoration: none;
            border-radius: 8px;
            margin-top: 70px;
            margin-bottom: 8px;
            color: var(--text-color);
        }
        .link:hover {
            color: var(--text-color);
            background-color: var(--primary-color);
        }

        .link i {
            height: 50px;
            min-width: 55px;
            display: flex;
            font-size: 22px;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }


    #notification-container {
            position: relative;
        }
.notification-icon {
            font-size: 24px;
            position: relative;
        }
        .badge {
            position: absolute;
            top: -10px;
            right: 10px;
            background-color: red;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 14px;
        }



    </style>
</head>
<body>
    <nav class="sidebar locked">
        <div class="logo_items flex">
          <span class="nav_image">
            <img src="/images/logomap.png" alt="logo_img" />
          </span>
          <span class="logo_name">LAFARGELOG</span>
        </div>

        <div >
            <ul >
              <li class="item">
                <a href="/users" class="link flex">
                  <i class="bx bx-home-alt"></i>
                  <span>Users</span>
                </a>
              </li>
                <li class="item" id="notification-container"  class="nav_link notification-icon" aria-current="page" >
                  <a href="/notifications" class="link flex" style="text-decoration: none;">
                    <span id="notification-count" class="badge">0</span>
                    <i class='bx bx-bell icon'></i>
                    <span>Notifications</span>
                  </a>
                </li>
                <li class="item">
                  <a href="/" class="link flex">
                    <i class='bx bx-log-out icon'></i>
                    <span>Logout</span>
                  </a>
                </li>
              </ul>
        </div>
      </nav>
      @yield('content')
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        function fetchNotifications() {
            $.ajax({
                url: '/notifications/count',
                method: 'GET',
                success: function (data) {
                    console.log('Data fetched:', data);

                    var currentCount = parseInt($('#notification-count').text());
                    var newCount = data.count;

                    if (newCount > currentCount) {
                        $('#notification-count').text(newCount);
                        showNotificationMessage('Nouvelle notification reçue');
                    }
                },
                error: function (error) {
                    console.error('Error fetching notifications:', error);
                }
            });
        }

        setInterval(fetchNotifications, 10000);
        fetchNotifications();
    </script>
</body>
</html>
