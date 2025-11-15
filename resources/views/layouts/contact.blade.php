@extends('master')

@section('content')
    
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary to-purple-800 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-inter mb-6" data-aos="fade-up">
                Contactez-nous
            </h1>
            <p class="text-xl mb-8 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Notre équipe est à votre écoute pour répondre à vos besoins
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div data-aos="fade-right">
                    <h2 class="text-3xl font-bold font-inter mb-6 text-primary">Envoyez-nous un message</h2>
                    <p class="text-gray-600 mb-8">
                        Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.
                    </p>
                    
                    <form action="{{ route('contact.send') }}" method="POST" id="contact-form" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label for="name" class="block text-gray-700 font-medium mb-2">Nom complet *</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                required
                                value="{{ old('name') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('name') border-red-500 @enderror"
                                placeholder="Votre nom"
                            >
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="email" class="block text-gray-700 font-medium mb-2">Email *</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                required
                                value="{{ old('email') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('email') border-red-500 @enderror"
                                placeholder="votre@email.com"
                            >
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="phone" class="block text-gray-700 font-medium mb-2">Téléphone</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone"
                                value="{{ old('phone') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('phone') border-red-500 @enderror"
                                placeholder="+227 XX XX XX XX"
                            >
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-gray-700 font-medium mb-2">Sujet *</label>
                            <select 
                                id="subject" 
                                name="subject" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('subject') border-red-500 @enderror"
                            >
                                <option value="">Sélectionnez un sujet</option>
                                <option value="appui-conseil" {{ old('subject') == 'appui-conseil' ? 'selected' : '' }}>Appui Conseil</option>
                                <option value="evaluation" {{ old('subject') == 'evaluation' ? 'selected' : '' }}>Évaluation de projet</option>
                                <option value="formation" {{ old('subject') == 'formation' ? 'selected' : '' }}>Formation</option>
                                <option value="diro" {{ old('subject') == 'diro' ? 'selected' : '' }}>DIRO</option>
                                <option value="commerce" {{ old('subject') == 'commerce' ? 'selected' : '' }}>Commerce Général</option>
                                <option value="autre" {{ old('subject') == 'autre' ? 'selected' : '' }}>Autre demande</option>
                            </select>
                            @error('subject')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="message" class="block text-gray-700 font-medium mb-2">Message *</label>
                            <textarea 
                                id="message" 
                                name="message" 
                                rows="6" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary resize-none @error('message') border-red-500 @enderror"
                                placeholder="Décrivez votre projet ou votre demande..."
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button 
                            type="submit" 
                            class="w-full bg-primary text-white font-bold py-3 px-6 rounded-lg hover:bg-purple-800 transition transform hover:scale-105 flex items-center justify-center"
                        >
                            <i data-feather="send" class="w-5 h-5 mr-2"></i>
                            Envoyer le message
                        </button>
                    </form>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="mt-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center" role="alert">
                            <i data-feather="check-circle" class="w-5 h-5 mr-2"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Error Message -->
                    @if(session('error'))
                        <div class="mt-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg flex items-center" role="alert">
                            <i data-feather="alert-circle" class="w-5 h-5 mr-2"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif
                </div>
                
                <!-- Contact Info -->
                <div data-aos="fade-left">
                    <h2 class="text-3xl font-bold font-inter mb-6 text-primary">Nos Coordonnées</h2>
                    
                    <!-- Contact Cards -->
                    <div class="space-y-6">
                        <!-- Address -->
                        <div class="bg-white p-6 rounded-lg shadow-md flex items-start">
                            <div class="bg-primary text-white p-3 rounded-lg mr-4">
                                <i data-feather="map-pin" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg mb-2">Adresse</h3>
                                <p class="text-gray-600">
                                    Quartier Kosseye<br>
                                    Niamey, Niger
                                </p>
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="bg-white p-6 rounded-lg shadow-md flex items-start">
                            <div class="bg-primary text-white p-3 rounded-lg mr-4">
                                <i data-feather="phone" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg mb-2">Téléphone</h3>
                                <a href="tel:+22794790189" class="text-secondary hover:underline text-lg block mb-1">
                                    +227 94 79 01 89
                                </a>
                                <a href="tel:+22787474284" class="text-secondary hover:underline text-lg">
                                    +227 87 47 42 84
                                </a>
                            </div>
                        </div>
                        
                        <!-- Email -->
                        <div class="bg-white p-6 rounded-lg shadow-md flex items-start">
                            <div class="bg-primary text-white p-3 rounded-lg mr-4">
                                <i data-feather="mail" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg mb-2">Email</h3>
                                <a href="mailto:macsecconsult@gmail.com" class="text-secondary hover:underline">
                                    macsecconsult@gmail.com
                                </a>
                            </div>
                        </div>
                        
                        <!-- Hours -->
                        <div class="bg-white p-6 rounded-lg shadow-md flex items-start">
                            <div class="bg-primary text-white p-3 rounded-lg mr-4">
                                <i data-feather="clock" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg mb-2">Horaires d'ouverture</h3>
                                <p class="text-gray-600">
                                    Lundi - Vendredi: 8h00 - 17h00<br>
                                    Samedi: 9h00 - 13h00
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="mt-8 bg-gradient-to-r from-primary to-purple-800 text-white p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-4">Suivez-nous</h3>
                        <div class="flex space-x-4">
                            <a href="#" class="bg-white/20 hover:bg-white/30 p-3 rounded-lg transition">
                                <i data-feather="facebook" class="w-6 h-6"></i>
                            </a>
                            <a href="#" class="bg-white/20 hover:bg-white/30 p-3 rounded-lg transition">
                                <i data-feather="linkedin" class="w-6 h-6"></i>
                            </a>
                            <a href="#" class="bg-white/20 hover:bg-white/30 p-3 rounded-lg transition">
                                <i data-feather="twitter" class="w-6 h-6"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center font-inter mb-8 text-primary" data-aos="fade-up">
                Notre Localisation
            </h2>
            <div class="bg-white p-4 rounded-lg shadow-md" data-aos="fade-up" data-aos-delay="100">
                <!-- Coordonnées exactes du document: 13°32'47.20"N 2°1'39.30"E -->
                <iframe 
                    width="100%" 
                    height="450" 
                    frameborder="0" 
                    scrolling="no" 
                    marginheight="0" 
                    marginwidth="0" 
                    src="https://www.openstreetmap.org/export/embed.html?bbox=2.0109%2C13.5353%2C2.0359%2C13.5520&layer=mapnik&marker=13.5464722%2C2.0275833"
                    style="border: 1px solid #ccc; border-radius: 8px;"
                ></iframe>
                <small class="block text-center mt-2">
                    <a href="https://www.openstreetmap.org/?mlat=13.5465&mlon=2.0276#map=16/13.5465/2.0276" target="_blank" class="text-primary hover:text-secondary">
                        Voir sur une carte plus grande
                    </a>
                </small>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="bg-primary text-white p-12 rounded-2xl text-center" data-aos="fade-up">
                <h2 class="text-3xl font-bold font-inter mb-4">
                    Besoin d'un accompagnement personnalisé ?
                </h2>
                <p class="text-xl mb-8 max-w-2xl mx-auto">
                    Prenez rendez-vous avec nos experts pour discuter de votre projet
                </p>
                <a href="tel:+22794790189" class="inline-block bg-secondary text-primary font-bold py-3 px-8 rounded-full hover:bg-yellow-300 transition transform hover:scale-105">
                    <i data-feather="phone" class="inline w-5 h-5 mr-2"></i>
                    Appelez maintenant
                </a>
            </div>
        </div>
    </section>
@endsection