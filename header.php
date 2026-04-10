<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Food Order Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Light Mode (Default) */
        :root {
            --bg-color: #f4f7f6;
            --header-bg: #007bff;
            --card-bg: #ffffff;
            --text-color: #212529;
            --border-color: #dee2e6;
        }

        /* Balanced Gray "Softer" Dark Mode Styles */
        body.dark-mode {
            --bg-color: #343a40;    /* Medium Dark Gray (Bootstrap Dark Gray) */
            --header-bg: #495057;  /* Slightly Lighter Gray */
            --card-bg: #495057;    /* Consistent with header */
            --text-color: #f8f9fa; /* Very Light Gray/White text */
            --border-color: #6c757d; /* Muted Gray border */
        }

        body { 
            background-color: var(--bg-color); 
            color: var(--text-color);
            transition: background 0.3s ease, color 0.3s ease;
        }

        .blue-header { 
            background-color: var(--header-bg); 
            color: white; 
            padding: 40px 0; 
            text-align: center; 
            position: relative;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .blue-header a { color: white; margin: 0 10px; text-decoration: none; font-size: 14px; opacity: 0.9; }
        .blue-header a:hover { opacity: 1; text-decoration: underline; }

        .theme-toggle {
            position: absolute;
            top: 15px;
            right: 20px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: 0.2s;
        }
        .theme-toggle:hover { background: rgba(255, 255, 255, 0.25); }

        .card { 
            background-color: var(--card-bg) !important; 
            color: var(--text-color);
            border: 1px solid var(--border-color); 
            border-radius: 15px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.15); 
        }

        /* Ensure tables stay readable in Gray mode */
        .table { 
            color: var(--text-color) !important; 
            border-color: var(--border-color) !important; 
        }
        
        /* Forces Bootstrap table headers to adapt */
        body.dark-mode .table thead th {
            background-color: #212529;
            color: white;
            border-color: var(--border-color);
        }
    </style>
</head>
<body>
    <div class="blue-header">
        <button class="theme-toggle" onclick="toggleDarkMode()" id="themeBtn">🌙 Dark Mode</button>

        <h3>Food Order Manager</h3>
        <nav>
            <a href="index.php">Dashboard</a> | 
            <a href="view_customers.php">Customer Records</a> | 
            <a href="view_product.php">Product List</a> | 
            <a href="view_orders.php">View Orders</a>
        </nav>
    </div>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
            document.getElementById('themeBtn').innerHTML = "☀️ Light Mode";
        }

        function toggleDarkMode() {
            const body = document.body;
            const btn = document.getElementById('themeBtn');
            
            body.classList.toggle('dark-mode');

            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
                btn.innerHTML = "☀️ Light Mode";
            } else {
                localStorage.setItem('theme', 'light');
                btn.innerHTML = "🌙 Dark Mode";
            }
        }
    </script>
    <div class="container mt-5">