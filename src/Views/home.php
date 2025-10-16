<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>POS Restaurant System</title>
  <link rel="stylesheet" href="/POS_restau/public/styles.css">
  <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gradient-to-br from-orange-100 to-yellow-50 min-h-screen flex flex-col font-sans">

  <!-- Navbar (Loaded dynamically) -->
  <div id="navbar-placeholder"></div>

  <!-- Main Content Wrapper -->
  <main class="flex-grow">
    <!-- Hero Section -->
    <section class="flex flex-col md:flex-row justify-between items-center px-10 py-5">
      <div class="md:w-1/2 mb-10 md:mb-0">
        <h2 class="text-5xl font-extrabold text-orange-700 mb-2 leading-tight">
          Streamline Your <span class="text-orange-500">Restaurant Sales</span> With Ease
        </h2>
        <p class="text-lg text-gray-700 mb-6">
          Manage your products, track inventory, handle orders, and print invoices all in one place — fast, intuitive,
          and built for restaurants like yours.
        </p>
      </div>
      <div class="md:w-1/2">
        <img src="/POS_restau/public/images/mainmenu.gif" alt="POS System" class="rounded-2xl shadow-xl border border-orange-200 w-64">
      </div>
    </section>
  </main>

  <!-- Footer (Fixed) -->
  <div id="footer-placeholder"></div>

  <script>
    // Load Navbar dynamically
    fetch('/POS_restau/public/templates/navbar.php')
      .then(response => response.text())
      .then(data => {
        document.getElementById('navbar-placeholder').innerHTML = data;
      })
      .catch(err => console.error('Error loading navbar:', err));

    // Load Footer dynamically and fix it
    fetch('/POS_restau/public/templates/footer.php')
      .then(response => response.text())
      .then(data => {
        document.getElementById('footer-placeholder').innerHTML = data;
      })
      .catch(err => console.error('Error loading footer:', err));
  </script>

</body>
</html>
