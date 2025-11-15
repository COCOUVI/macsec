@extends('master')

@section('content')
  <!-- Page Header -->
    <header class="bg-gradient-to-r from-primary to-purple-800 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-inter mb-4" data-aos="fade-up">
                À propos de MACSEC
            </h1>
            <p class="text-xl max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Notre histoire, notre mission et nos valeurs
            </p>
        </div>
    </header>

    <!-- History Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8" data-aos="fade-right">
                    <img src="{{ asset('assets/img/2.jpg') }}" alt="Histoire de MACSEC Consulting" class="rounded-lg shadow-md w-full">
                </div>
                <div class="md:w-1/2" data-aos="fade-left">
                    <h2 class="text-3xl font-bold font-inter mb-6 text-primary">Notre Histoire</h2>
                    <p class="text-gray-600 mb-4">
                        Fondé à Niamey, MACSEC est né de la volonté d'offrir aux entreprises et institutions locales un accompagnement de qualité en matière de management et de conseil stratégique.
                    </p>
                    <p class="text-gray-600 mb-4">
                        Créé avec l’ambition d’apporter des solutions innovantes et durables, MACSEC se positionne comme un acteur clé dans le développement
                        local et international. Fort d’une équipe et d’un réseau d’expert composée de professionnels expérimentés, le cabinet offre une expertise dans des domaines variés.
                          
                    </p>
                    <p class="text-gray-600">
                        Nous faisons de la riguer méthodologique, de l’innovation technologique et de
                        l’engagement éthique les piliers de notre approche. Cette synergie nous permet de
                        répondre avec excellence aux attentes et exigences de nos partenaires.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Values -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center font-inter mb-12 text-primary" data-aos="fade-up">
                Notre Raison d'Être
            </h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Mission -->
                <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-primary mb-4">
                        <i data-feather="target" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 font-inter">Mission</h3>
                    <p class="text-gray-600">
                        Accompagner nos clients dans la réalisation de leurs projets en leur offrant des solutions sur mesure en management, appui conseil et suivi-évaluation, avec un engagement fort envers la qualité et les résultats.
                    </p>
                </div>
                
                <!-- Vision -->
                <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-primary mb-4">
                        <i data-feather="eye" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 font-inter">Vision</h3>
                    <p class="text-gray-600">
                        Devenir le partenaire privilégié des organisations en Afrique de l'Ouest pour la réussite de leurs projets, grâce à une expertise reconnue et une approche centrée sur l'impact et la durabilité.
                    </p>
                </div>
                
                <!-- Values -->
                <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-primary mb-4">
                        <i data-feather="award" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 font-inter">Valeurs</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Intégrité et éthique</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Excellence professionnelle</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Innovation et créativité</span>
                        </li>
                        <li class="flex items-start">
                            <i data-feather="check" class="w-4 h-4 mr-2 mt-1 text-secondary"></i>
                            <span>Engagement client</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Director's Message -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="relative bg-gradient-to-br from-primary via-purple-800 to-purple-900 rounded-2xl overflow-hidden shadow-2xl" data-aos="fade-up">
                    <!-- Decorative elements -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-secondary opacity-10 rounded-full -mr-32 -mt-32"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-24 -mb-24"></div>
                    
                    <div class="relative flex flex-col md:flex-row items-center p-8 md:p-12">
                        <!-- Director Photo -->
                        <div class="md:w-1/3 mb-6 md:mb-0" data-aos="fade-right" data-aos-delay="100">
                            <div class="relative">
                                <div class="absolute inset-0 bg-secondary rounded-lg transform rotate-6"></div>
                                <img src="{{ asset('assets/img/dg.jpg') }}" alt="Directeur Général MACSEC" class="relative rounded-lg shadow-xl w-64 h-64 object-cover mx-auto border-4 border-white">
                            </div>
                        </div>
                        
                        <!-- Message Content -->
                        <div class="md:w-2/3 md:pl-12 text-white" data-aos="fade-left" data-aos-delay="200">
                            <div class="flex items-center mb-6">
                                <i data-feather="message-circle" class="w-10 h-10 text-secondary mr-3"></i>
                                <h2 class="text-3xl font-bold font-inter">Mot du Directeur Général</h2>
                            </div>
                            
                            <div class="space-y-4 text-gray-100 leading-relaxed">
                                <p class="italic text-lg">
                                    "Chers partenaires, chers clients,
                                </p>
                                <p>
                                    C'est avec une grande fierté que je vous accueille sur le site de MACSEC Consulting. Depuis notre création, notre ambition n'a jamais changé : être le partenaire de confiance qui accompagne les organisations dans leurs projets les plus stratégiques.
                                </p>
                                <p>
                                   MACSEC est fondé avec la conviction que les projets humanitaires et de
                                    développement peuvent – et doivent – transformer durablement les vies, à
                                    condition qu’ils soient bien pensés, bien pilotés et portés par des acteurs engagés.
                                    Mon parcours m’a permis de comprendre que l’impact réel ne se mesure pas
                                    seulement en indicateurs, mais aussi dans la manière dont les communautés s’approprient les résultats et les transforment en leviers de progrès.
                                    À travers MACSEC, je souhaite mettre à la disposition des partenaires publics, privés et communautaires une expertise de proximité, rigoureuse et
                                    humaine.     </p>
                                <p>
                                    Chaque projet est pour nous une opportunité de créer de la valeur durable et de contribuer au développement de nos communautés. Ensemble, construisons l'avenir."
                                </p>
                            </div>
                            
                            <div class="mt-8 pt-6 border-t border-white/20">
                                <p class="font-bold text-xl text-secondary">Abdul Rachid Dia ALADJI BONI SYLLA</p>
                                <p class="text-gray-200">Fondateur du cabinet MACSEC <br> Consultant
                                Senior en Suivi-Évaluation, Santé Publique et
                                Gestion de Projets</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Overview Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold font-inter mb-4 text-primary">Une Équipe d'Exception</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Jeune, dynamique et hautement qualifiée, notre équipe allie passion et expertise pour votre réussite
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <!-- Team Stats -->
                <div class="bg-white p-8 rounded-xl shadow-md" data-aos="fade-right" data-aos-delay="100">
                    <div class="flex items-center mb-6">
                        <div class="bg-primary text-white p-4 rounded-lg mr-4">
                            <i data-feather="users" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-primary">7+</h3>
                            <p class="text-gray-600">Experts Qualifiés</p>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        Une équipe pluridisciplinaire composée de consultants seniors et juniors, tous animés par la même passion de l'excellence et de l'innovation.
                    </p>
                </div>
                
                <!-- Expertise Areas -->
                <div class="bg-white p-8 rounded-xl shadow-md" data-aos="fade-left" data-aos-delay="200">
                    <div class="flex items-center mb-6">
                        <div class="bg-secondary text-primary p-4 rounded-lg mr-4">
                            <i data-feather="briefcase" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-primary">15+</h3>
                            <p class="text-gray-600">Projets Réalisés</p>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        Des années d'expérience cumulée dans l'accompagnement de projets complexes auprès d'institutions publiques, ONG et entreprises privées.
                    </p>
                </div>
            </div>
            
            <!-- Expertise Grid -->
            <div class="grid md:grid-cols-4 gap-6 mt-12 max-w-6xl mx-auto">
                <div class="bg-gradient-to-br from-blue-500 to-blue-700 text-white p-6 rounded-lg text-center transform hover:scale-105 transition" data-aos="fade-up" data-aos-delay="100">
                    <i data-feather="trending-up" class="w-10 h-10 mx-auto mb-3"></i>
                    <h4 class="font-bold mb-2">Gestion de Projets</h4>
                    <p class="text-sm opacity-90">Experts certifiés en management</p>
                </div>
                
                <div class="bg-gradient-to-br from-green-500 to-green-700 text-white p-6 rounded-lg text-center transform hover:scale-105 transition" data-aos="fade-up" data-aos-delay="200">
                    <i data-feather="bar-chart-2" class="w-10 h-10 mx-auto mb-3"></i>
                    <h4 class="font-bold mb-2">Suivi-Évaluation</h4>
                    <p class="text-sm opacity-90">Méthodologies rigoureuses</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-500 to-purple-700 text-white p-6 rounded-lg text-center transform hover:scale-105 transition" data-aos="fade-up" data-aos-delay="300">
                    <i data-feather="book-open" class="w-10 h-10 mx-auto mb-3"></i>
                    <h4 class="font-bold mb-2">Formation</h4>
                    <p class="text-sm opacity-90">Pédagogues expérimentés</p>
                </div>
                
                <div class="bg-gradient-to-br from-orange-500 to-orange-700 text-white p-6 rounded-lg text-center transform hover:scale-105 transition" data-aos="fade-up" data-aos-delay="400">
                    <i data-feather="compass" class="w-10 h-10 mx-auto mb-3"></i>
                    <h4 class="font-bold mb-2">Conseil Stratégique</h4>
                    <p class="text-sm opacity-90">Vision et innovation</p>
                </div>
            </div>
            
            <!-- Team Description -->
            <div class="mt-12 max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-2xl font-bold font-inter mb-6 text-primary text-center">Notre ADN</h3>
                <div class="grid md:grid-cols-3 gap-6 text-center">
                    <div>
                        <div class="bg-blue-100 text-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i data-feather="zap" class="w-8 h-8"></i>
                        </div>
                        <h4 class="font-bold mb-2">Dynamisme</h4>
                        <p class="text-sm text-gray-600">Réactivité et adaptation aux défis</p>
                    </div>
                    
                    <div>
                        <div class="bg-green-100 text-green-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i data-feather="star" class="w-8 h-8"></i>
                        </div>
                        <h4 class="font-bold mb-2">Excellence</h4>
                        <p class="text-sm text-gray-600">Standards de qualité élevés</p>
                    </div>
                    
                    <div>
                        <div class="bg-purple-100 text-purple-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i data-feather="heart" class="w-8 h-8"></i>
                        </div>
                        <h4 class="font-bold mb-2">Passion</h4>
                        <p class="text-sm text-gray-600">Engagement dans chaque mission</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-primary text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold font-inter mb-6" data-aos="fade-up">
                Prêt à travailler avec nous ?
            </h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Découvrez comment notre équipe peut vous accompagner dans la réussite de vos projets.
            </p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4" data-aos="fade-up" data-aos-delay="200">
                <a href="{{ route('services') }}" class="inline-block bg-secondary text-primary font-bold py-3 px-8 rounded-full hover:bg-yellow-300 transition">
                    Nos services
                </a>
                <a href="{{ route('contact') }}" class="inline-block bg-white text-primary font-bold py-3 px-8 rounded-full hover:bg-gray-100 transition">
                    Contactez-nous
                </a>
            </div>
        </div>
    </section>

     
@endsection
