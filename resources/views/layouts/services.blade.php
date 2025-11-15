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
                    <img src="http://static.photos/business/640x360/1" alt="Appui Conseil" class="rounded-lg shadow-md w-full">
                </div>
                <div class="md:w-1/2" data-aos="fade-left">
                    <div class="flex items-center mb-4">
                        <div class="bg-primary text-white p-2 rounded-full mr-4">
                            <i data-feather="briefcase" class="w-6 h-6"></i>
                        </div>
                        <h2 class="text-2xl font-bold font-inter text-primary">Appui Conseil</h2>
                    </div>
                    <p class="text-gray-600 mb-4">
                        Notre équipe d'experts vous accompagne dans toutes les étapes de vos projets, depuis leur conception jusqu'à leur mise en œuvre.
                    </p>
                    <ul class="space-y-3 mb-6 text-gray-600">
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Montage de projets et business plans</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Conception de dispositifs de suivi-évaluation</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Assistance technique et conseil stratégique</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Élaboration de documents techniques et financiers</span>
                        </li>
                    </ul>
                    <a href="contact.html" class="inline-block bg-primary text-white font-bold py-2 px-6 rounded-full hover:bg-primary-dark transition">
                        Demander un devis
                    </a>
                </div>
            </div>
            
            <!-- Evaluations Section -->
            <div class="flex flex-col md:flex-row items-center mb-16" id="evaluations">
                <div class="md:w-1/2 mb-8 md:mb-0 md:order-last md:pl-8" data-aos="fade-left">
                    <img src="http://static.photos/technology/640x360/1" alt="Évaluations" class="rounded-lg shadow-md w-full">
                </div>
                <div class="md:w-1/2 md:order-first" data-aos="fade-right">
                    <div class="flex items-center mb-4">
                        <div class="bg-primary text-white p-2 rounded-full mr-4">
                            <i data-feather="bar-chart-2" class="w-6 h-6"></i>
                        </div>
                        <h2 class="text-2xl font-bold font-inter text-primary">Évaluations</h2>
                    </div>
                    <p class="text-gray-600 mb-4">
                        Nous proposons des évaluations indépendantes et rigoureuses pour mesurer l'impact et l'efficacité de vos projets et programmes.
                    </p>
                    <ul class="space-y-3 mb-6 text-gray-600">
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Évaluations ex-ante, intermédiaires et ex-post</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Études d'impact environnemental et social</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Audits organisationnels et fonctionnels</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Enquêtes et analyses de données qualitatives/quantitatives</span>
                        </li>
                    </ul>
                    <a href="contact.html" class="inline-block bg-primary text-white font-bold py-2 px-6 rounded-full hover:bg-primary-dark transition">
                        En savoir plus
                    </a>
                </div>
            </div>
            
            <!-- Commerce Section -->
            <div class="flex flex-col md:flex-row items-center" id="commerce">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8" data-aos="fade-right">
                    <img src="http://static.photos/retail/640x360/1" alt="Commerce Général" class="rounded-lg shadow-md w-full">
                </div>
                <div class="md:w-1/2" data-aos="fade-left">
                    <div class="flex items-center mb-4">
                        <div class="bg-primary text-white p-2 rounded-full mr-4">
                            <i data-feather="shopping-cart" class="w-6 h-6"></i>
                        </div>
                        <h2 class="text-2xl font-bold font-inter text-primary">Commerce Général</h2>
                    </div>
                    <p class="text-gray-600 mb-4">
                        Nous proposons une gamme complète de solutions commerciales pour répondre aux besoins diversifiés de nos clients.
                    </p>
                    <ul class="space-y-3 mb-6 text-gray-600">
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Approvisionnement en fournitures de bureau et équipements</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Vente de matériel informatique et de télécommunication</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Distribution de produits divers</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Services logistiques et d'import-export</span>
                        </li>
                    </ul>
                    <a href="contact.html" class="inline-block bg-primary text-white font-bold py-2 px-6 rounded-full hover:bg-primary-dark transition">
                        Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Formations Preview -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold font-inter mb-4 text-primary">Nos Formations</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Découvrez notre programme de formations professionnelles adaptées à vos besoins
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Formation 1 -->
                <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-primary mb-4">
                        <i data-feather="book" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Gestion de Projets</h3>
                    <p class="text-gray-600 mb-4">
                        Maîtrisez les méthodologies et outils essentiels pour la gestion efficace de vos projets.
                    </p>
                    <a href="formations.html" class="text-secondary font-medium hover:underline">Voir le programme →</a>
                </div>
                
                <!-- Formation 2 -->
                <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-primary mb-4">
                        <i data-feather="clipboard" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Suivi-Évaluation</h3>
                    <p class="text-gray-600 mb-4">
                        Apprenez à concevoir et mettre en œuvre des systèmes de suivi-évaluation performants.
                    </p>
                    <a href="formations.html" class="text-secondary font-medium hover:underline">Voir le programme →</a>
                </div>
                
                <!-- Formation 3 -->
                <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-primary mb-4">
                        <i data-feather="trending-up" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Leadership & Management</h3>
                    <p class="text-gray-600 mb-4">
                        Développez vos compétences en leadership et gestion d'équipes pour une meilleure performance.
                    </p>
                    <a href="formations.html" class="text-secondary font-medium hover:underline">Voir le programme →</a>
                </div>
            </div>
            
            <div class="text-center mt-12" data-aos="fade-up">
                <a href="formations.html" class="inline-block bg-primary text-white font-bold py-3 px-8 rounded-full hover:bg-primary-dark transition">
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
            <a href="contact.html" class="inline-block bg-secondary text-primary font-bold py-3 px-8 rounded-full hover:bg-yellow-300 transition" data-aos="fade-up" data-aos-delay="200">
                Contactez-nous
            </a>
        </div>
    </section>

@endsection
