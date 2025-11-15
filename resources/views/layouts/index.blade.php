@extends('master')

@section('content')
    <!-- Hero Section -->
    <section 
        class="relative bg-cover bg-center md:bg-top text-white py-20 md:py-32"
        style="background-image: url('{{ asset('assets/img/zz.jpg') }}');"
        >
        <div class="absolute inset-0 bg-primary/10"></div>

        <div class="relative container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold font-inter mb-6" data-aos="fade-up">
                Management <span class="text-secondary">•</span> Appui <span class="text-secondary">•</span> Conseil
            </h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Expertise en Suivi & Contrôle de projets pour votre réussite
            </p>
            <a href="{{ route('contact') }}" class="inline-block bg-secondary text-primary font-bold py-3 px-8 rounded-full hover:bg-yellow-300 transition transform hover:scale-105" data-aos="fade-up" data-aos-delay="200">
                Contactez-nous
            </a>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center font-inter mb-12 text-primary" data-aos="fade-up">
                Nos Domaines d'Expertise
            </h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Service 1 -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-primary mb-4">
                        <i data-feather="briefcase" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Appui Conseil</h3>
                    <p class="text-gray-600">Montage de projets, business plans et dispositifs de suivi sur mesure.</p>
                    <a href="{{ route('services') }}" class="mt-4 inline-block text-secondary font-medium hover:underline">En savoir plus →</a>
                </div>
                
                <!-- Service 2 -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-primary mb-4">
                        <i data-feather="bar-chart-2" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Évaluations</h3>
                    <p class="text-gray-600">Évaluation de projets, programmes et études environnementales.</p>
                    <a href="{{ route('services') }}" class="mt-4 inline-block text-secondary font-medium hover:underline">En savoir plus →</a>
                </div>
                
                <!-- Service 3 -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-primary mb-4">
                        <i data-feather="book-open" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Formations</h3>
                    <p class="text-gray-600">Séminaires, formations sur mesure et DIRO pour professionnels.</p>
                    <a href="{{ route('formations') }}" class="mt-4 inline-block text-secondary font-medium hover:underline">En savoir plus →</a>
                </div>
                
                <!-- Service 4 -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-primary mb-4">
                        <i data-feather="shopping-cart" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Commerce Général</h3>
                    <p class="text-gray-600">Solutions commerciales adaptées à vos besoins spécifiques.</p>
                    <a href="{{ route('services') }}" class="mt-4 inline-block text-secondary font-medium hover:underline">En savoir plus →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Preview -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8" data-aos="fade-right">
                    <img src="{{ asset('assets/img/2.jpg') }}" alt="Cabinet MACSEC Consulting" class="rounded-lg shadow-md w-full">
                </div>
                <div class="md:w-1/2" data-aos="fade-left">
                    <h2 class="text-3xl font-bold font-inter mb-6 text-primary">Notre Cabinet</h2>
                    <p class="text-gray-600 mb-4">
                        Fondé à Niamey, MACSEC Consulting accompagne les organisations dans la réalisation de leurs projets avec une expertise en management, appui conseil et suivi-évaluation.
                    </p>
                    <p class="text-gray-600 mb-6">
                        Notre équipe pluridisciplinaire met à votre service son savoir-faire pour des solutions adaptées à vos enjeux.
                    </p>
                    <a href="{{ route('about') }}" class="inline-block bg-primary text-white font-bold py-3 px-6 rounded-full hover:bg-primary-dark transition">
                        Découvrir notre histoire
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="py-16 bg-white overflow-hidden">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center font-inter mb-4 text-primary" data-aos="fade-up">
                Nos Partenaires
            </h2>
            <p class="text-center text-gray-600 mb-12 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Nous collaborons avec des organisations de premier plan pour offrir des solutions de qualité
            </p>
            
            <div class="partner-slider">
                <div class="partner-track">
                    <!-- Partner 1 -->
                    <div class="partner-card bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="bg-white h-32 rounded-lg flex items-center justify-center mb-4 p-4">
                        <div class="w-24 h-24 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/img/PAT4.jpg') }}" alt="Logo LNDF" class="w-24 h-24 object-contain">
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-center">LIGUE NIGERIENNE DES DROITS DE LA FEMME</h3>
                    </div>

                    <!-- Partner 2 -->
                    <div class="partner-card bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="bg-white h-32 rounded-lg flex items-center justify-center mb-4 p-4">
                        <div class="w-24 h-24 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/img/pat1.jpg') }}" alt="Logo CAR/PF" class="w-24 h-24 object-contain">
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-center">
                        Coalition des Acteurs pour le Repositionnement de la Planification Familiale au Niger (CAR/PF)
                    </h3>
                    </div>

                    <!-- Partner 3 -->
                    <div class="partner-card bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="bg-white h-32 rounded-lg flex items-center justify-center mb-4 p-4">
                        <div class="w-24 h-24 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/img/pat2.jpg') }}" alt="Logo AJFSR" class="w-24 h-24 object-contain">
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-center">Association des Jeunes Filles pour la Santé de la Reproduction</h3>
                    </div>

                    <!-- Partner 4 -->
                    <div class="partner-card bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="bg-white h-32 rounded-lg flex items-center justify-center mb-4 p-4">
                        <div class="w-24 h-24 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/img/pat3.png') }}" alt="Logo CERISES CFS" class="w-24 h-24 object-contain">
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-center">Cabinet d'Etudes et de Recherches en Industries, Sciences de l'Environnement, Eaux, Energie et Sociale - Consult, Services et Formation</h3>
                    </div>

                    <!-- Partner 5 
                    <div class="partner-card bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="bg-white h-32 rounded-lg flex items-center justify-center mb-4 p-4">
                        <div class="w-24 h-24 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="img/logo-giz.png" alt="Logo GIZ" class="w-24 h-24 object-contain">
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-center">GIZ Niger</h3>
                    <p class="text-sm text-gray-600 text-center">Coopération Internationale</p>
                    </div>

                    !-- Partner 6 --
                    <div class="partner-card bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="bg-white h-32 rounded-lg flex items-center justify-center mb-4 p-4">
                        <div class="w-24 h-24 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="img/logo-afd.png" alt="Logo AFD" class="w-24 h-24 object-contain">
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-center">Agence Française de Développement</h3>
                    <p class="text-sm text-gray-600 text-center">Développement Durable</p>
                    </div>-->

                    <!-- Partner 1 duplicate -->
                    <!-- Partner 1 -->
                    <div class="partner-card bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="bg-white h-32 rounded-lg flex items-center justify-center mb-4 p-4">
                        <div class="w-24 h-24 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/img/PAT4.jpg') }}" alt="Logo LNDF" class="w-24 h-24 object-contain">
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-center">LIGUE NIGERIENNE DES DROITS DE LA FEMME</h3>
                    </div>

                    <!-- Partner 2 -->
                    <div class="partner-card bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="bg-white h-32 rounded-lg flex items-center justify-center mb-4 p-4">
                        <div class="w-24 h-24 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/img/pat1.jpg') }}" alt="Logo CAR/PF" class="w-24 h-24 object-contain">
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-center">
                        Coalition des Acteurs pour le Repositionnement de la Planification Familiale au Niger (CAR/PF)
                    </h3>
                    </div>

                    <!-- Partner 3 -->
                    <div class="partner-card bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="bg-white h-32 rounded-lg flex items-center justify-center mb-4 p-4">
                        <div class="w-24 h-24 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/img/pat2.jpg') }}" alt="Logo AJFSR" class="w-24 h-24 object-contain">
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-center">Association des Jeunes Filles pour la Santé de la Reproduction</h3>
                    </div>

                    <!-- Partner 4 -->
                    <div class="partner-card bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="bg-white h-32 rounded-lg flex items-center justify-center mb-4 p-4">
                        <div class="w-24 h-24 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/img/pat3.png') }}" alt="Logo CERISES CFS" class="w-24 h-24 object-contain">
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-center">Cabinet d'Etudes et de Recherches en Industries, Sciences de l'Environnement, Eaux, Energie et Sociale - Consult, Services et Formation</h3>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- Testimonials (Optional) -->
    

    <!-- CTA Section -->
    <section class="py-16 bg-primary text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold font-inter mb-6" data-aos="fade-up">
                Prêt à concrétiser votre projet ?
            </h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Notre équipe est à votre écoute pour discuter de vos besoins spécifiques.
            </p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4" data-aos="fade-up" data-aos-delay="200">
                <a href="{{ route('contact') }}" class="bg-secondary text-primary font-bold py-3 px-8 rounded-full hover:bg-yellow-300 transition">
                    Nous contacter
                </a>
                <a href="tel:+22794790189" class="bg-white text-primary font-bold py-3 px-8 rounded-full hover:bg-gray-100 transition">
                    <i data-feather="phone" class="inline mr-2"></i> +227 94 79 01 89
                </a>
            </div>
        </div>
    </section>
@endsection
