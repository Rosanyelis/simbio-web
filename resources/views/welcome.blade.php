@extends('layout.app')
@section('styles')
    <!-- Video Hero CSS -->
    <link rel="stylesheet" href="{{ asset('web/css/video-hero.css') }}">
@endsection
@section('content')
    <div class="info-bar">
        <div class="container">
            <div class="info-bar-content">
                <div class="contact-info-responsive">
                    <div class="contact-info-item">
                        <i class="fa fa-map-marker"></i>
                        <span>{{ $empresas->address }}</span>
                    </div>
                    <div class="contact-info-item">
                        <i class="fa fa-envelope"></i>
                        <span>{{ $empresas->email }}</span>
                    </div>
                    <div class="contact-info-item text-white">
                        <i class="fa fa-phone"></i>
                        <span>{{ $empresas->phone }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Hero Section Start -->
    <section class="video-hero-section">
        <div class="video-container">
            <video id="heroVideo" class="hero-video" muted loop playsinline preload="metadata">
                <source src="{{ asset('web/videos/carrusel1.mp4') }}" type="video/mp4">
                Tu navegador no soporta el elemento de video.
            </video>
            <div class="video-overlay"></div>
        </div>
        
        <div class="video-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="hero-text mt-5">
                            <h2 class="hero-title">Desarrollamos <br>bioinsumos que transforman.</h2>
                            <div class="hero-buttons">
                                <a href="{{ route('about') }}" class="lab_btn_1">Aprende más</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Video Hero Section End -->
    
    <!-- About Section Start -->    
    <section class="aboutSection">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="aboutContent">
                        <h5 class="secSubTitle heebo">Sobre nosotros</h5>
                        <h5 class="secTitle">
                            Somos especialistas en tecnología microbiana
                        </h5>
                        <p>
                            Simbio Perú es una empresa peruana dedicada a la innovación
                            en tecnologías microbianas que generan valor en la agricultura.
                            <br>
                            Forma parte de Grupo Alimenta y de Grupo La Calera, contando
                            con amplia experiencia en agricultura en el Perú.
                        </p>
                        <div class="hr"></div>
                        <div class="row mb43">
                            <div class="col-lg-12 col-xl-6">
                                <div class="iconBox01">
                                    <i class="laf-F4W0Q01"></i>
                                    <h3>Investigación y desarrollo</h3>
                                </div>
                            </div>
                            <div class="col-lg-12 col-xl-6">
                                <div class="iconBox01 ib01Last">
                                    <i class="laf-lHEkBa01"></i>
                                    <h3>Soluciones sostenibles</h3>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('about') }}" class="lab_btn_2 darkHover">Descubre más</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="aboutImg text-right">
                        <img src="{{ asset('web/images/1. Home/1. especialistas.jpg') }}" alt=""/>
                        <div class="expCounter">
                            <span class="counters" data-count="8" data-suffix="" data-format="plain">8</span>
                            <span>Años de experiencia</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About Section End -->

    <!-- Service Start -->
    <section class="serviceSection">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-xl-5 noPaddingLeft">
                    <div class="serviceLeft mt-5">
                        <h2>Reducimos la huella <br> 
                        de carbono</h2>
                        <p>Invierte en innovación sostenible
                            con alto impacto y rentabilidad. La
                            tecnología limpia transforma
                            industrias y reduce la huella de
                            carbono. Únete al cambio.</p>
                    </div>
                </div>
                <div class="col-lg-12 col-xl-7">
                    <div class="serviceArea">
                        <h2 class="">Nuestro Impacto</h2>
                        <div class="serviceSlider owl-carousel">
                            <div class="singleService01">
                                <img src="{{ asset('web/images/1. Home/2.1 Regeneracion de suelos.jpg') }}" alt=""/>
                                <div class="ss01Content">
                                    <i class="laf-GA9M8J01"></i>
                                    <h3><a href="javascript:void(0);">Regeneración de suelos</a></h3>
                                    <p>
                                        Fortalecemos el microbioma del suelo
                                        para mejorar su productividad natural.
                                    </p>
                                </div>
                            </div>
                            <div class="singleService01">
                                <img src="{{ asset('web/images/1. Home/2.2 Optimizacion de procesos.jpg') }}" alt=""/>
                                <div class="ss01Content">
                                    <i class="laf-Yk7aBo01"></i>
                                    <h3><a href="javascript:void(0);">Optimización de procesos</a></h3>
                                    <p>
                                        Soluciones eficientes para maximizar
                                        producción y reducir costos
                                    </p>
                                </div>
                            </div>
                            <div class="singleService01">
                                <img src="{{ asset('web/images/1. Home/2.1 Regeneracion de suelos.jpg') }}" alt=""/>
                                <div class="ss01Content">
                                    <i class="laf-GA9M8J01"></i>
                                    <h3><a href="javascript:void(0);">Regeneración de suelos</a></h3>
                                    <p>
                                        Fortalecemos el microbioma del suelo
                                        para mejorar su productividad natural.
                                    </p>
                                </div>
                            </div>
                            <div class="singleService01">
                                <img src="{{ asset('web/images/1. Home/2.2 Optimizacion de procesos.jpg') }}" alt=""/>
                                <div class="ss01Content">
                                    <i class="laf-Yk7aBo01"></i>
                                    <h3><a href="javascript:void(0);">Optimización de procesos</a></h3>
                                    <p>
                                        Soluciones eficientes para maximizar
                                        producción y reducir costos
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Service End -->

    <!-- Fact Section Start -->
    <section class="factSection">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="fact01 text-center">
                        <i class="laf-GA9M8J01"></i>
                        <h2 class="heebo counters" data-count="2500" data-suffix="+" data-format="separator">2.500+</h2>
                        <h6 class="heebo">Hectáreas en <br>agroexportación</h6>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="fact01 text-center">
                        <i class="laf-lHEkBa01"></i>
                        <h2 class="heebo counters" data-count="21" data-suffix=" %" data-format="plain">21 %</h2>
                        <h6 class="heebo">Biodiversidad <br> microbiana en suelo</h6>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="fact01 text-center">
                        <i class="laf-VoAPSp01"></i>
                        <h2 class="heebo counters" data-count="12" data-suffix="%" data-format="plain"> 12 %</h2>
                        <h6 class="heebo">Rendimiento <br>TNM/Hectárea</h6>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="fact01 text-center">
                        <i class="laf-DqlwU301"></i>
                        <h2 class="heebo counters" data-count="15" data-suffix=" %" data-format="decimal"> 15 %</h2>
                        <h6 class="heebo">Reducción de fertilizantes y <br>mitigación del cadmio</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Fact Section End -->

    <!-- Section Start -->
    <section class="whyChooseUs">
        <div class="halfSection"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-xl-5"></div>
                <div class="col-lg-8 col-xl-7">
                    <div class="wcuContent">
                        <h5 class="secSubTitle heebo">Nuestros Productos</h5>
                        <h3 class="secTitle">Soluciones microbianas para cada necesidad</h3>
                        <p>
                            En Simbio, contamos con líneas especializadas que
                            abordan la protección, nutrición, bioestimulación y
                            recuperación del suelo de forma integral. Nuestros
                            productos están diseñados para optimizar cada
                            etapa del desarrollo agrícola con base científica y
                            resultados medibles.
                        </p>
                        <a href="{{ route('products') }}" class="lab_btn_2 darkHover">Nuestros Productos</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Section End -->

    <section class="teamMemberSection">
        <div class="container">
            <h5 class="secSubTitle heebo text-center">Nuestro Equipo</h5>
            <h3 class="secTitle text-center">Conoce a nuestro equipo</h3>
            <br>
            <div class="row mt-5 justify-content-center">
                @foreach ($equipo as $item)
                <div class="col-md-3 col-lg-4">
                    <div class="singleTeam" style="cursor:pointer;" onclick="showTeamModal({{ $item->id }})">
                        @if ($item->url_image)
                            <img src="{{ asset('storage/'.$item->url_image) }}" alt="{{ $item->name }}"/>
                        @else
                            <img src="{{ asset('web/images/team/1.png') }}" alt="{{ $item->name }}"/>
                        @endif
                        <div class="stContent">
                            <h3><a href="javascript:void(0);">{{ $item->name }}</a></h3>
                            <p>{{ $item->position }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
                
            </div>
        </div>
    </section>
    <!-- Team End -->

     <!-- CTA Section Start -->
     <section class="ctaSection">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-8 col-lg-8">
                    <div class="ctaContent text-center">
                        <h5 class="secTitle heebo text-center">Contacta a uno de nuestros asesores</h5>
                        <p class="text-center">Cuéntanos más sobre tu campo y qué desafíos enfrentas
                            con tu cultivo. Nuestro equipo técnico te orientará con la
                            mejor solución según tus necesidades</p>
                        <a href="{{ route('contact') }}" class="lab_btn_2 darkHover text-center">Contáctanos</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA Section End -->

    @include('modal-team')
@endsection

@section('scripts')
<script>
function showTeamModal(teamId) {
    if (!teamId) {
        alert('No se encontró el ID del miembro del equipo.');
        return;
    }
    
    $.ajax({
        url: '/equipo/modal/' + teamId,
        method: 'GET',
        dataType: 'json',
        success: function(data) { 
            $('#team-modal-name').text(data.name || '');
            $('#team-modal-position').text(data.position || '');
            
            // Imagen
            if (data.url_image) {
                $('#team-modal-img').attr('src', data.url_image);
            } else {
                $('#team-modal-img').attr('src', '{{ asset('web/images/team/1.png') }}');
            }
            
            // Función
            if (data.function) {
                $('#team-modal-function').text(data.function);
                $('#team-modal-function-section').show();
            } else {
                $('#team-modal-function-section').hide();
            }
            
            // Reseña
            if (data.review) {
                $('#team-modal-review').text(data.review);
                $('#team-modal-review-section').show();
            } else {
                $('#team-modal-review-section').hide();
            }
            
            // Proyectos
            if (data.projects) {
                $('#team-modal-projects').text(data.projects);
                $('#team-modal-projects-section').show();
            } else {
                $('#team-modal-projects-section').hide();
            }
            
            var modal = new bootstrap.Modal(document.getElementById('modalTeam'));
            modal.show();
        },
        error: function() {
            alert('No se pudo cargar el detalle del miembro del equipo.');
        }
    });
}

// Forzar reproducción del video hero - Ejecutar después de que todo cargue
window.addEventListener('load', function() {
    const video = document.getElementById('heroVideo');
    
    if (!video) {
        console.error('Video element not found');
        return;
    }
    
    console.log('Video element found');
    console.log('Video source:', video.querySelector('source').src);
    console.log('Video dimensions:', {
        width: video.offsetWidth,
        height: video.offsetHeight,
        visible: video.offsetParent !== null
    });
    console.log('Video computed style:', {
        display: window.getComputedStyle(video).display,
        visibility: window.getComputedStyle(video).visibility,
        opacity: window.getComputedStyle(video).opacity,
        zIndex: window.getComputedStyle(video).zIndex
    });
    
    // Asegurar que el video tenga volumen en 0
    video.volume = 0;
    video.muted = true;
    
    // Eventos de diagnóstico
    video.addEventListener('loadstart', () => console.log('Video: Cargando...'));
    video.addEventListener('loadedmetadata', () => console.log('Video: Metadata cargada'));
    video.addEventListener('loadeddata', () => console.log('Video: Datos cargados'));
    video.addEventListener('canplay', () => console.log('Video: Listo para reproducir'));
    video.addEventListener('canplaythrough', () => console.log('Video: Puede reproducir completo'));
    video.addEventListener('playing', () => console.log('Video: ✓ REPRODUCIENDO'));
    video.addEventListener('pause', () => console.log('Video: Pausado'));
    video.addEventListener('waiting', () => console.log('Video: Esperando buffer...'));
    video.addEventListener('error', function(e) {
        console.error('Video ERROR:', video.error);
        console.error('Error code:', video.error ? video.error.code : 'unknown');
        console.error('Error message:', video.error ? video.error.message : 'unknown');
    });
    
    // Función para intentar reproducir
    function tryToPlay() {
        console.log('Intentando reproducir video...');
        
        const playPromise = video.play();
        
        if (playPromise !== undefined) {
            playPromise.then(() => {
                console.log('✓ Video reproduciéndose correctamente!');
            }).catch(error => {
                console.warn('Autoplay bloqueado:', error.message);
                console.log('Esperando interacción del usuario...');
                
                // Mostrar mensaje al usuario
                const overlay = document.querySelector('.video-overlay');
                const playButton = document.createElement('div');
                playButton.style.cssText = 'position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(178,210,53,0.9);color:white;padding:20px 40px;border-radius:50px;cursor:pointer;font-size:18px;font-weight:bold;z-index:100;';
                playButton.innerHTML = '▶ Reproducir Video';
                playButton.onclick = function() {
                    video.play();
                    playButton.remove();
                };
                overlay.appendChild(playButton);
                
                // También intentar en cualquier click
                document.addEventListener('click', function() {
                    video.play().then(() => {
                        if (playButton.parentNode) playButton.remove();
                    }).catch(e => console.log('Click play failed:', e));
                }, { once: true });
            });
        }
    }
    
    // Cargar el video explícitamente
    console.log('Cargando video...');
    video.load();
    
    // Intentar reproducir cuando el video esté listo
    video.addEventListener('canplaythrough', function() {
        console.log('Video listo (canplaythrough event)');
        setTimeout(tryToPlay, 200);
    }, { once: true });
    
    // Reiniciar el video cuando termine
    video.addEventListener('ended', function() {
        console.log('Video terminado, reiniciando...');
        video.currentTime = 0;
        video.play();
    });
    
    // Forzar recarga si no carga después de 3 segundos
    setTimeout(function() {
        if (video.readyState === 0) {
            console.warn('Video no cargó después de 3 segundos, forzando recarga...');
            video.load();
            setTimeout(tryToPlay, 500);
        }
    }, 3000);
});
</script>
@endsection

