<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">

    <!-- Logo -->
    <a class="navbar-brand" href="/">SHDPZ</a>

    <div class="collapse navbar-collapse">

      <!-- LEFT SIDE -->
      <ul class="navbar-nav me-auto">

        <li class="nav-item">
          <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="/about">About</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="/contact">Contact</a>
        </li>

      </ul>

      <!-- RIGHT SIDE -->
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link {{ request()->is('login') ? 'active' : '' }}" href="/login">
            Login
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->is('register') ? 'active' : '' }}" href="/register">
            Register
          </a>
        </li>

      </ul>

    </div>
  </div>
</nav>