@extends('master')

@section('content')
     <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary to-purple-800 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-inter mb-6" data-aos="fade-up">
                Nos Formations Professionnelles
            </h1>
            <p class="text-xl mb-8 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Développez les compétences de vos équipes avec nos formations adaptées et nos approches DIRO et DACUM
            </p>
        </div>
    </section>

    <!-- Intro Section -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
                <p class="text-lg text-gray-700 leading-relaxed mb-4">
                    MACSEC Consulting déploie un <strong>dispositif de formation</strong> axé sur le renforcement des capacités techniques et opérationnelles. 
                    Notre expertise couvre la gestion de projets, le suivi-évaluation, la planification stratégique et les systèmes d'information géographique.
                </p>
                <p class="text-gray-600">
                    Notre objectif : <strong>professionnaliser durablement les acteurs du développement</strong> et renforcer l'efficacité des interventions sur le terrain.
                </p>
            </div>
        </div>
    </section>

    <!-- Formation Categories -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center font-inter mb-12 text-primary" data-aos="fade-up">
                Nos Domaines de Formation
            </h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Formation 1 -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-primary mb-4">
                        <i data-feather="target" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Gestion de Projet</h3>
                    <ul class="text-gray-600 space-y-2">
                        <li>• Cycle de projet</li>
                        <li>• Planification opérationnelle</li>
                        <li>• Gestion budgétaire</li>
                        <li>• Outils de suivi-évaluation</li>
                    </ul>
                </div>
                
                <!-- Formation 2 -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-primary mb-4">
                        <i data-feather="check-circle" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Suivi-Évaluation</h3>
                    <ul class="text-gray-600 space-y-2">
                        <li>• Indicateurs de performance</li>
                        <li>• Collecte et analyse de données</li>
                        <li>• Systèmes de S&E performants</li>
                        <li>• Évaluation d'impact</li>
                    </ul>
                </div>
                
                <!-- Formation 3 -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-primary mb-4">
                        <i data-feather="compass" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Planification Stratégique</h3>
                    <ul class="text-gray-600 space-y-2">
                        <li>• Structuration de la vision</li>
                        <li>• Définition des priorités</li>
                        <li>• Plans d'action concrets</li>
                        <li>• Alignement stratégique</li>
                    </ul>
                </div>
                
                <!-- Formation 4 -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-primary mb-4">
                        <i data-feather="map" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">SIG & Analyse de Données</h3>
                    <ul class="text-gray-600 space-y-2">
                        <li>• KoboCollect pour enquêtes terrain</li>
                        <li>• Excel et SPSS pour l'analyse</li>
                        <li>• Cartographie et visualisation</li>
                        <li>• SIG santé, agriculture, éducation</li>
                    </ul>
                </div>
                
                <!-- Formation 5 -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-primary mb-4">
                        <i data-feather="users" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Management d'Équipe</h3>
                    <ul class="text-gray-600 space-y-2">
                        <li>• Leadership et motivation</li>
                        <li>• Communication efficace</li>
                        <li>• Gestion des conflits</li>
                        <li>• Développement RH</li>
                    </ul>
                </div>
                
                <!-- Formation 6 -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-primary mb-4">
                        <i data-feather="file-text" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-inter">Montage de Projets</h3>
                    <ul class="text-gray-600 space-y-2">
                        <li>• Rédaction de propositions</li>
                        <li>• Recherche de financement</li>
                        <li>• Business plans</li>
                        <li>• Cadre logique</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Formats de Formation -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center font-inter mb-12 text-primary" data-aos="fade-up">
                Nos Formats de Formation
            </h2>
            
            <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <!-- Format 1 -->
                <div class="bg-gradient-to-br from-primary to-purple-800 text-white p-8 rounded-lg shadow-xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="mb-4">
                        <i data-feather="edit" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 font-inter">Formations sur Mesure</h3>
                    <p class="text-white/90">
                        Nous élaborons des modules de formation personnalisés à la demande des partenaires, adaptés à leurs besoins spécifiques et leur contexte.
                    </p>
                </div>
                
                <!-- Format 2 -->
                <div class="bg-gradient-to-br from-secondary to-yellow-400 text-primary p-8 rounded-lg shadow-xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="mb-4">
                        <i data-feather="users" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 font-inter">Approches DIRO & DACUM</h3>
                    <p class="text-primary/90">
                        Accompagnement des institutions publiques, associations et structures communautaires dans leur processus de professionnalisation.
                    </p>
                </div>
                
                <!-- Format 3 -->
                <div class="bg-gradient-to-br from-purple-600 to-pink-600 text-white p-8 rounded-lg shadow-xl" data-aos="fade-up" data-aos-delay="300">
                    <div class="mb-4">
                        <i data-feather="globe" class="w-12 h-12"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 font-inter">Séminaires de Formation</h3>
                    <p class="text-white/90">
                        Organisation de séminaires nationaux et régionaux pour échanger, actualiser les connaissances et se former aux meilleures pratiques.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- DIRO Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="bg-gradient-to-r from-primary to-purple-800 text-white p-8 rounded-lg shadow-xl" data-aos="fade-up">
                    <div class="flex items-center mb-6">
                        <i data-feather="compass" class="w-16 h-16 mr-4"></i>
                        <div>
                            <h2 class="text-3xl font-bold font-inter">Dispositif DIRO</h2>
                            <p class="text-white/80 text-sm">Dispositif Interne de Réflexion et d'Orientation</p>
                        </div>
                    </div>
                    
                    <p class="text-lg mb-6">
                        Le <strong>DIRO</strong> est une approche innovante permettant aux organisations de structurer leur processus de prise de décision et de planification stratégique. 
                        Elle favorise la gouvernance participative et le renforcement institutionnel.
                    </p>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="bg-white/10 p-4 rounded-lg">
                            <h4 class="font-bold mb-2 flex items-center">
                                <i data-feather="check" class="w-5 h-5 mr-2"></i>
                                Objectifs du DIRO
                            </h4>
                            <ul class="space-y-1 text-sm">
                                <li>• Améliorer la gouvernance interne</li>
                                <li>• Faciliter la prise de décision</li>
                                <li>• Renforcer la cohésion d'équipe</li>
                                <li>• Optimiser les ressources disponibles</li>
                            </ul>
                        </div>
                        
                        <div class="bg-white/10 p-4 rounded-lg">
                            <h4 class="font-bold mb-2 flex items-center">
                                <i data-feather="users" class="w-5 h-5 mr-2"></i>
                                Public Cible
                            </h4>
                            <ul class="space-y-1 text-sm">
                                <li>• Institutions publiques</li>
                                <li>• ONG et associations</li>
                                <li>• Structures communautaires</li>
                                <li>• Projets de développement</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-6 bg-white/10 p-4 rounded-lg">
                        <h4 class="font-bold mb-2 flex items-center">
                            <i data-feather="tool" class="w-5 h-5 mr-2"></i>
                            Approche DACUM
                        </h4>
                        <p class="text-sm text-white/90">
                            Le <strong>DACUM (Developing A Curriculum)</strong> complète le DIRO en permettant l'identification des compétences clés et l'élaboration de programmes de formation adaptés aux besoins réels des organisations.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Formation Approach -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center font-inter mb-12 text-primary" data-aos="fade-up">
                Notre Approche Pédagogique
            </h2>
            
            <div class="grid md:grid-cols-4 gap-6">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-feather="book-open" class="w-8 h-8"></i>
                    </div>
                    <h4 class="font-bold mb-2">Théorie</h4>
                    <p class="text-gray-600 text-sm">Contenus actualisés et pertinents basés sur les meilleures pratiques</p>
                </div>
                
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-feather="tool" class="w-8 h-8"></i>
                    </div>
                    <h4 class="font-bold mb-2">Pratique</h4>
                    <p class="text-gray-600 text-sm">Études de cas réels et exercices d'application terrain</p>
                </div>
                
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-feather="message-circle" class="w-8 h-8"></i>
                    </div>
                    <h4 class="font-bold mb-2">Échanges</h4>
                    <p class="text-gray-600 text-sm">Sessions interactives et partage d'expériences</p>
                </div>
                
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-feather="award" class="w-8 h-8"></i>
                    </div>
                    <h4 class="font-bold mb-2">Certification</h4>
                    <p class="text-gray-600 text-sm">Attestations de formation délivrées</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-primary text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold font-inter mb-6" data-aos="fade-up">
                Intéressé par nos formations ?
            </h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Contactez-nous pour un programme sur mesure adapté aux besoins spécifiques de votre organisation
            </p>
            <a href="{{ route('contact') }}" class="inline-block bg-secondary text-primary font-bold py-3 px-8 rounded-full hover:bg-yellow-300 transition transform hover:scale-105" data-aos="fade-up" data-aos-delay="200">
                Demander un devis
            </a>
        </div>
    </section>
@endsection