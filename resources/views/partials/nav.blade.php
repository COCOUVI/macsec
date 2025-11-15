<!-- Navigation -->
    <nav class="bg- text-primary shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('accueil') }}" class="flex items-center space-x-2">
                <img class="img-fluid" src="{{ asset('assets/img/logo.png') }}" style="height: 100px; width:150px">
                <span class="text-2xl font-bold font-inter">MACSEC</span>
                <span class="text-secondary">CONSULTING</span>
            </a>
            
            <!-- Desktop Menu -->
            <div class="text-xl hidden md:flex space-x-8">
                <a href="{{ route('accueil') }}" class="hover:text-secondary transition">Accueil</a>
                <a href="{{ route('about') }}" class="hover:text-secondary transition">À propos</a>
                <a href="{{ route('services') }}" class="hover:text-secondary transition">Services</a>
                <a href="{{ route('formations') }}" class="hover:text-secondary transition">Formations</a>
                <a href="{{ route('contact') }}" class="hover:text-secondary transition">Contact</a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-button" class="md:hidden focus:outline-none">
                <i data-feather="menu"></i>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-primary-dark px-4 pb-4">
            <a href="index.html" class="block py-2 hover:text-secondary transition">Accueil</a>
            <a href="about.html" class="block py-2 hover:text-secondary transition">À propos</a>
            <a href="services.html" class="block py-2 hover:text-secondary transition">Services</a>
            <a href="formations.html" class="block py-2 hover:text-secondary transition">Formations</a>
            <a href="contact.html" class="block py-2 hover:text-secondary transition">Contact</a>
        </div>
    </nav>