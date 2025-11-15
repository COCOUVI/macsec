@extends('master')

@section('content')
     <!-- Page Header -->
    <header class="bg-primary text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-inter mb-4" data-aos="fade-up">
                Nos Services
            </h1>
            <p class="text-xl max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Des solutions sur mesure pour répondre à vos besoins spécifiques
            </p>
        </div>
    </header>

    <!-- Services Section -->
    <section class="py-16 bg-white" id="appui">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center mb-16">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8" data-aos="fade-right">
                    <img src="{{ asset('assets/img/VO4.jpg') }}" alt="Appui Conseil" class="rounded-lg shadow-md w-full">
                </div>
                <div class="md:w-1/2" data-aos="fade-left">
                    <div class="flex items-center mb-4">
                        <div class="bg-primary text-white p-2 rounded-full mr-4">
                            <i data-feather="briefcase" class="w-6 h-6"></i>
                        </div>
                        <h2 class="text-2xl font-bold font-inter text-primary">Appui Conseil</h2>
                    </div>
                    <p class="text-gray-600 mb-4">
                        Notre cabinet accompagne les acteurs publics, privés et associatifs avec une assistance technique de proximité, alliant écoute, expertise pluridisciplinaire et outils modernes.
                    </p>
                    <ul class="space-y-3 mb-6 text-gray-600">
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Montage de projets et élaboration de business plans</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Mise en place de systèmes de suivi-évaluation performants</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Diagnostics institutionnels et schémas directeurs</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Plans stratégiques, de formation, communication et mobilisation sociale</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Maîtrise d'ouvrage et maîtrise d'œuvre</span>
                        </li>
                    </ul>
                    <a href="{{ route('contact') }}" class="inline-block bg-primary text-white font-bold py-2 px-6 rounded-full hover:bg-primary-dark transition">
                        Demander un devis
                    </a>
                </div>
            </div>
            
            <!-- Études et Évaluations Section -->
            <div class="flex flex-col md:flex-row items-center mb-16" id="evaluations">
                <div class="md:w-1/2 mb-8 md:mb-0 md:order-last md:pl-8" data-aos="fade-left">
                    <img src="{{ asset('assets/img/VO2.jpg') }}" alt="Études et Évaluations" class="rounded-lg shadow-md w-full">
                </div>
                <div class="md:w-1/2 md:order-first" data-aos="fade-right">
                    <div class="flex items-center mb-4">
                        <div class="bg-primary text-white p-2 rounded-full mr-4">
                            <i data-feather="bar-chart-2" class="w-6 h-6"></i>
                        </div>
                        <h2 class="text-2xl font-bold font-inter text-primary">Études et Évaluations</h2>
                    </div>
                    <p class="text-gray-600 mb-4">
                        Nous menons des études dans divers secteurs clés du développement (éducation, eau, environnement, santé) et réalisons des évaluations indépendantes et rigoureuses pour mesurer l'impact de vos interventions.
                    </p>
                    <ul class="space-y-3 mb-6 text-gray-600">
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Évaluations ex-ante, à mi-parcours et finales (pertinence, efficacité, efficience, durabilité, impact)</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Études d'Impact Environnemental et Social (EIES), PGES et audits environnementaux</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Sondages, études socio-économiques et études de faisabilité</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Cartographies VBG et études sur la couverture maladie universelle</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Expertise en santé communautaire, SSR et assurance maladie</span>
                        </li>
                    </ul>
                    <a href="{{ route('contact') }}" class="inline-block bg-primary text-white font-bold py-2 px-6 rounded-full hover:bg-primary-dark transition">
                        En savoir plus
                    </a>
                </div>
            </div>
            
            <!-- Commerce Section -->
            <div class="flex flex-col md:flex-row items-center" id="commerce">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8" data-aos="fade-right">
                    <img src="{{ asset('assets/img/vo1.jpg') }}" alt="Commerce Général" class="rounded-lg shadow-md w-full">
                </div>
                <div class="md:w-1/2" data-aos="fade-left">
                    <div class="flex items-center mb-4">
                        <div class="bg-primary text-white p-2 rounded-full mr-4">
                            <i data-feather="shopping-cart" class="w-6 h-6"></i>
                        </div>
                        <h2 class="text-2xl font-bold font-inter text-primary">Commerce Général</h2>
                    </div>
                    <p class="text-gray-600 mb-4">
                        Le département commerce général assure les activités commerciales et les représentations commerciales pour répondre aux besoins diversifiés de nos partenaires.
                    </p>
                    <ul class="space-y-3 mb-6 text-gray-600">
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Activités commerciales diversifiées</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Représentations commerciales</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Solutions adaptées aux besoins des partenaires</span>
                        </li>
                    </ul>
                    <a href="{{ route('contact') }}" class="inline-block bg-primary text-white font-bold py-2 px-6 rounded-full hover:bg-primary-dark transition">
                        Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Secteurs d'Intervention -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold font-inter mb-4 text-primary">Nos Secteurs d'Intervention</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Une expertise multisectorielle au service du développement
                </p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-primary mb-4 flex justify-center">
                        <i data-feather="book-open" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2 font-inter">Éducation</h3>
                    <p class="text-gray-600 text-sm">Formation et développement des compétences</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-primary mb-4 flex justify-center">
                        <i data-feather="droplet" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2 font-inter">Eau</h3>
                    <p class="text-gray-600 text-sm">Gestion des ressources hydriques</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-primary mb-4 flex justify-center">
                        <i data-feather="globe" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2 font-inter">Environnement</h3>
                    <p class="text-gray-600 text-sm">Développement durable et protection</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-primary mb-4 flex justify-center">
                        <i data-feather="heart" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2 font-inter">Santé</h3>
                    <p class="text-gray-600 text-sm">Santé communautaire et SSR</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Formations Preview -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold font-inter mb-4 text-primary">Nos Formations</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Découvrez notre programme de formations professionnelles adaptées à vos besoins
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Formation 1 -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-primary mb-4">
                        <i data-feather="target" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Gestion de Projets</h3>
                    <p class="text-gray-600 mb-4">
                        Maîtrisez le cycle de projet, la planification opérationnelle et la gestion budgétaire.
                    </p>
                    <a href="{{ route('formations') }}" class="text-secondary font-medium hover:underline">Voir le programme →</a>
                </div>
                
                <!-- Formation 2 -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-primary mb-4">
                        <i data-feather="check-circle" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Suivi-Évaluation</h3>
                    <p class="text-gray-600 mb-4">
                        Apprenez à concevoir et mettre en œuvre des systèmes de suivi-évaluation performants.
                    </p>
                    <a href="{{ route('formations') }}" class="text-secondary font-medium hover:underline">Voir le programme →</a>
                </div>
                
                <!-- Formation 3 -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-primary mb-4">
                        <i data-feather="map" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">SIG & Analyse de Données</h3>
                    <p class="text-gray-600 mb-4">
                        Formation sur KoboCollect, SPSS, Excel et systèmes d'information géographique.
                    </p>
                    <a href="{{ route('formations') }}" class="text-secondary font-medium hover:underline">Voir le programme →</a>
                </div>
            </div>
            
            <div class="text-center mt-12" data-aos="fade-up">
                <a href="{{ route('formations') }}" class="inline-block bg-primary text-white font-bold py-3 px-8 rounded-full hover:bg-primary-dark transition">
                    Voir toutes nos formations
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-primary text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold font-inter mb-6" data-aos="fade-up">
                Un projet en tête ?
            </h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Discutons de la meilleure façon de concrétiser vos ambitions.
            </p>
            <a href="{{ route('contact') }}" class="inline-block bg-secondary text-primary font-bold py-3 px-8 rounded-full hover:bg-yellow-300 transition" data-aos="fade-up" data-aos-delay="200">
                Contactez-nous
            </a>
        </div>
    </section>

@endsection