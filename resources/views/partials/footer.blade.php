  <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Logo & About -->
                <div>
                    <a href="{{ route('accueil') }}" class="flex items-center space-x-2 mb-4">
                        <span class="text-2xl font-bold font-inter">MACSEC</span>
                        <span class="text-secondary">Consulting</span>
                    </a>
                    <p class="text-gray-400 mb-4">
                        Expertise en Management, Appui Conseil, Suivi et Contrôle de projets.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-secondary transition">
                            <i data-feather="facebook" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-secondary transition">
                            <i data-feather="linkedin" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold font-inter mb-4">Liens Rapides</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('accueil') }}" class="text-gray-400 hover:text-secondary transition">Accueil</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-secondary transition">À propos</a></li>
                        <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-secondary transition">Services</a></li>
                        <li><a href="{{ route('formations') }}" class="text-gray-400 hover:text-secondary transition">Formations</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-secondary transition">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div>
                    <h3 class="text-lg font-bold font-inter mb-4">Services</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-secondary transition">Appui Conseil</a></li>
                        <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-secondary transition">Évaluations</a></li>
                        <li><a href="{{ route('formations') }}" class="text-gray-400 hover:text-secondary transition">Formations</a></li>
                        <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-secondary transition">Commerce Général</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-bold font-inter mb-4">Contact</h3>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-start">
                            <i data-feather="map-pin" class="w-5 h-5 mr-2 mt-0.5"></i>
                            <span>Quartier Kosseye, Niamey, Niger</span>
                        </li>
                        <li class="flex items-center">
                            <i data-feather="phone" class="w-5 h-5 mr-2"></i>
                            <a href="tel:+22794790189" class="hover:text-secondary transition">+227 94 79 01 89</a>
                        </li>
                        <li class="flex items-center">
                            <i data-feather="mail" class="w-5 h-5 mr-2"></i>
                            <a href="mailto:macsecconsult@gmail.com" class="hover:text-secondary transition">macsecconsult@gmail.com</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; 2025 MACSEC Consulting. Tous droits réservés.</p>
                <div class="mt-2">
                    <a href="#" class="text-sm hover:text-secondary transition">Mentions légales</a>
                    <span class="mx-2">•</span>
                    <a href="#" class="text-sm hover:text-secondary transition">Politique de confidentialité</a>
                </div>
            </div>
        </div>
    </footer>