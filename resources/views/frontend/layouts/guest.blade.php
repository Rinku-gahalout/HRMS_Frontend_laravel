<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Page')</title>
    <!-- Bootstrap (quickest way to match UI) -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
  /* body {
    margin: 0;
    height: 100vh;
    overflow: hidden;
    background: linear-gradient(
        to right, 
        #60A5FE4D 30%,
        #60A5FE 100%
    );
} */

       body {
            margin: 0;
            display: flex;
            flex-direction: column; 
          height: 100%;
            overflow:hidden;
        }

        .content-wrapper {
            display: flex; /* Sidebar and main content side by side */
            flex: 1;
        }
/* 
        .main-content {
            flex: 1;
            padding: 20px;
            height:100%;
        } */

        .sidebar {
            width: 250px; /* adjust as needed */
        }
    </style>
</head>
<body>

    <div class="main-content">
        @yield('content')
    </div>

</body>
</html>