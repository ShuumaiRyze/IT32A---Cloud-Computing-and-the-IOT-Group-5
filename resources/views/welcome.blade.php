<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Control</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --bg-color: #f0f2f5;
            --card-bg: #ffffff;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --border-color: #e5e7eb;
            --btn-on: #10b981; 
            --btn-on-hover: #059669;
            --btn-off: #ef4444; 
            --btn-off-hover: #dc2626;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .dashboard-container {
            background-color: var(--card-bg);
            width: 500px; /* Widened slightly to fit the new buttons cleanly */
            max-width: 95%;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .header {
            background-color: #ffffff;
            padding: 24px;
            border-bottom: 1px solid var(--border-color);
            text-align: left;
        }

        h1 {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            color: var(--text-primary);
        }

        .subtitle {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        .device-list {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .device-card {
            display: flex;
            flex-direction: column;
            padding: 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: #f9fafb;
        }

        .device-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .device-icon {
            width: 40px;
            height: 40px;
            background-color: #e0e7ff;
            color: #4f46e5;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .device-name {
            font-weight: 500;
            font-size: 1rem;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }

        form {
            flex: 1;
            display: flex;
        }

        .btn {
            flex: 1;
            padding: 12px 16px;
            font-size: 0.875rem;
            font-weight: 600;
            border: 2px solid transparent; 
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            background-color: #f3f4f6; 
            color: #6b7280; 
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-on.active {
            background-color: var(--btn-on);
            color: white;
            border-color: var(--btn-on);
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.4);
        }
        .btn-on:not(.active):hover {
            border-color: var(--btn-on);
            color: var(--btn-on);
            background-color: white;
        }

        .btn-off.active {
            background-color: var(--btn-off);
            color: white;
            border-color: var(--btn-off);
            box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.4);
        }
        .btn-off:not(.active):hover {
            border-color: var(--btn-off);
            color: var(--btn-off);
            background-color: white;
        }

        /* Status Messages */
        .alert {
            margin: 0 24px 24px 24px;
            padding: 12px;
            border-radius: 6px;
            font-size: 0.875rem;
            text-align: center;
        }
        .alert-success { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;}
        .alert-error { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Top Nav Buttons */
        .header-buttons {
            display: flex; 
            gap: 10px; 
            margin-top: 5px;
        }

        .btn-logout {
            background-color: transparent;
            border: 1px solid #ef4444;
            color: #ef4444;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background-color: #ef4444;
            color: white;
        }

        .btn-admin {
            background-color: transparent;
            border: 1px solid #4f46e5; /* Indigo */
            color: #4f46e5;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-admin:hover {
            background-color: #4f46e5;
            color: white;
        }

    </style>
</head>
<body>

    <div class="dashboard-container">
        <div class="header">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h1 style="margin: 0;">Control Panel</h1>
                    <div class="subtitle">
                        Logged in as: {{ Auth::user()->name }}
                    </div>
                </div>
            
                <div class="header-buttons">
                    
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="btn-admin">
                            <i class="fas fa-user-shield"></i> Admin
                        </a>
                    @endif
                    
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0; flex: unset;">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>

            </div>
        </div>

        <div class="device-list">
        
            <div class="device-card">
                <div class="device-info">
                    <div class="device-icon" style="{{ session('device1_state') == 'ON' ? 'background-color: #d1fae5; color: #059669;' : '' }}">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div class="device-name">Main Light</div>
                </div>
                <div class="btn-group">
                    <form action="{{ route('d1.on') }}" method="POST">
                        @csrf 
                        <button class="btn btn-on {{ session('device1_state') == 'ON' ? 'active' : '' }}">
                            ON
                        </button>
                    </form>
                    <form action="{{ route('d1.off') }}" method="POST">
                        @csrf 
                        <button class="btn btn-off {{ session('device1_state') == 'OFF' ? 'active' : '' }}">
                            OFF
                        </button>
                    </form>
                </div>
            </div>

            @if(auth()->user()->can_use_device2 || auth()->user()->is_admin)
            <div class="device-card">
                <div class="device-info">
                    <div class="device-icon" style="{{ session('device2_state') == 'ON' ? 'background-color: #d1fae5; color: #059669;' : '' }}">
                        <i class="fas fa-fan"></i>
                    </div>
                    <div class="device-name">Fan</div>
                </div>
                <div class="btn-group">
                    <form action="{{ route('d2.on') }}" method="POST">
                        @csrf 
                        <button class="btn btn-on {{ session('device2_state') == 'ON' ? 'active' : '' }}">ON</button>
                    </form>
                    <form action="{{ route('d2.off') }}" method="POST">
                        @csrf 
                        <button class="btn btn-off {{ session('device2_state') == 'OFF' ? 'active' : '' }}">OFF</button>
                    </form>
                </div>
            </div>
            @endif

        </div>

        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

    </div>

</body>
</html>