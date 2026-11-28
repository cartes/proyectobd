<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Política de Privacidad - BigDad</title>
    <meta name="description"
        content="Conoce cómo BigDad protege tu privacidad y maneja tus datos personales. Política de privacidad completa de la plataforma líder de Sugar Dating.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ route('legal.privacy') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.fonts')
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
@include('partials.analytics')
</head>

<body class="bg-[#0a0f1e] text-white font-outfit antialiased">
    <!-- Header -->
    <header class="border-b border-white/5 bg-[#0a0f1e]/80 backdrop-blur-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="/" class="flex items-center space-x-3">
                    <span class="wordmark-light text-2xl font-black tracking-tighter hover:scale-105 transition-transform">
                        BIG-<span class="wordmark-accent">DAD</span>
                    </span>
                </a>

                <a href="{{ route('welcome') }}"
                    class="px-6 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 transition-all text-sm font-bold">
                    Volver al Inicio
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-6 py-16">
        <div class="text-center mb-16">
            <h1
                class="text-5xl md:text-6xl font-black mb-6 bg-gradient-to-r from-pink-400 via-rose-500 to-pink-600 bg-clip-text text-transparent">
                Política de Privacidad
            </h1>
            <p class="text-gray-400 text-lg">
                Última actualización: {{ config('legal.updated_at') }}
            </p>
        </div>

        <div class="prose prose-invert prose-pink max-w-none">
            <div class="bg-[#0c111d] border border-white/5 rounded-3xl p-8 md:p-12 space-y-8">

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">1. Responsable del tratamiento</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <p>Esta política explica cómo se tratan tus datos personales en BigDad (big-dad.com). El responsable es:</p>
                        @include('legal._controller')
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">2. Qué datos tratamos</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <ul class="list-disc list-outside space-y-2 ml-6">
                            <li><strong class="text-white">Cuenta:</strong> nombre, correo, contraseña (almacenada cifrada), tipo de usuario, género, fecha de nacimiento, país y ciudad.</li>
                            <li><strong class="text-white">Perfil:</strong> fotos, biografía, intereses, idiomas, estilo de vida, datos físicos y, en el caso de Sugar Daddies, información profesional y económica que decidan declarar.</li>
                            <li><strong class="text-white">Contacto opcional:</strong> Instagram y WhatsApp.</li>
                            <li><strong class="text-white">Actividad:</strong> likes, matches, mensajes, visitas a perfiles, reportes y búsquedas.</li>
                            <li><strong class="text-white">Pagos:</strong> planes, transacciones e identificadores entregados por Mercado Pago. No almacenamos el número completo de tu tarjeta.</li>
                            <li><strong class="text-white">Técnicos:</strong> dirección IP, tipo de navegador y dispositivo, cookies y registros de seguridad.</li>
                        </ul>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">3. Datos sensibles</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <p>Por la naturaleza de una plataforma de citas, tu perfil y tus mensajes pueden revelar información sobre tu vida sexual u orientación sexual, y otros datos sensibles que decidas publicar. Los tratamos solo para prestar el servicio y con tu consentimiento, que otorgas al registrarte. Puedes retirarlo borrando esos datos o eliminando tu cuenta. No publiques información sensible que no quieras compartir.</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">4. Para qué usamos tus datos y con qué base</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <ul class="list-disc list-outside space-y-2 ml-6">
                            <li>Crear tu cuenta, mostrar tu perfil a otros miembros, permitir matches y chat, y procesar pagos: ejecución del servicio que contratas.</li>
                            <li>Mostrar tu perfil en páginas públicas: tu consentimiento.</li>
                            <li>Seguridad, prevención de fraude, moderación y atención de reportes: interés legítimo y cumplimiento legal.</li>
                            <li>Registros contables, tributarios y de pagos: obligación legal.</li>
                            <li>Correos de servicio y de actividad de tu cuenta: ejecución del servicio. Puedes pedirnos que dejemos de enviarte comunicaciones promocionales.</li>
                            <li>Medición de uso del sitio con analítica web.</li>
                        </ul>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">5. Quién puede ver tu información</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <ul class="list-disc list-outside space-y-2 ml-6">
                            <li><strong class="text-white">Visitantes sin cuenta y buscadores:</strong> solo si eres Sugar Baby y activaste las páginas públicas. Se muestra tu foto principal, nombre, edad, ciudad, insignia de verificación e intereses. La página individual de vista previa pide no ser indexada, pero las páginas por país y ciudad sí pueden aparecer en buscadores. Los perfiles de Sugar Daddies no se publican en estas páginas.</li>
                            <li><strong class="text-white">Miembros registrados:</strong> pueden ver tu perfil y fotos, salvo que sea privado.</li>
                            <li><strong class="text-white">Perfil privado (función de pago o de cortesía):</strong> oculta tu perfil de las páginas públicas y de la búsqueda; quienes tengan match contigo pueden verlo.</li>
                            <li><strong class="text-white">Correo electrónico:</strong> puede mostrarse a las personas con las que tengas match.</li>
                            <li><strong class="text-white">WhatsApp e Instagram de una Sugar Baby:</strong> solo los ven los Sugar Daddies con plan de pago o premium vigente. Los Instagram de Sugar Daddies los ven usuarios con plan que incluya compartir datos o premium vigente.</li>
                            <li>Nuestro equipo de administración puede acceder a perfiles, fotos y contenido reportado para moderar y dar soporte.</li>
                        </ul>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">6. Proveedores y transferencias internacionales</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <p>No vendemos tus datos. Los compartimos con proveedores que nos ayudan a operar, algunos ubicados fuera de tu país:</p>
                        <ul class="list-disc list-outside space-y-2 ml-6">
                            <li><strong class="text-white">Mercado Pago:</strong> pagos y suscripciones.</li>
                            <li><strong class="text-white">Railway:</strong> alojamiento de la plataforma y sus datos.</li>
                            <li><strong class="text-white">Resend:</strong> envío de correos.</li>
                            <li><strong class="text-white">Google Analytics:</strong> estadísticas de uso.</li>
                            <li><strong class="text-white">OpenAI:</strong> el texto que escribes en la búsqueda con inteligencia artificial.</li>
                            <li><strong class="text-white">ipapi.co e ipwhois.app:</strong> tu dirección IP, para sugerir tu país en el registro.</li>
                            <li><strong class="text-white">Servicios de recursos web</strong> (por ejemplo, imágenes de banderas y tipografías), que reciben tu IP al cargar la página.</li>
                        </ul>
                        <p>También podemos entregar información cuando una autoridad competente lo exija conforme a la ley. Al usar el servicio, tus datos pueden ser tratados en países con normas distintas a las de tu país.</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">7. Cuánto tiempo los conservamos</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <p>Conservamos tus datos mientras tu cuenta esté activa. Al eliminarla borramos tu perfil, fotos, mensajes, conversaciones, likes y visitas, y anonimizamos tu cuenta. Conservamos los registros de pagos, reembolsos, reportes y auditoría durante el tiempo necesario para cumplir obligaciones legales, prevenir fraudes y resolver reclamos. Las copias de respaldo, registros técnicos y resultados de buscadores pueden tardar un tiempo adicional en actualizarse.</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">8. Tus derechos</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <p>Según la ley de tu país, puedes pedir acceso, rectificación, supresión (cancelación), oposición, bloqueo y portabilidad de tus datos, y retirar tu consentimiento.</p>
                        <ul class="list-disc list-outside space-y-2 ml-6">
                            <li>Editar tus datos y fotos desde tu perfil.</li>
                            <li>Activar o desactivar gratis las páginas públicas desde "Editar perfil".</li>
                            <li>Eliminar tu cuenta desde "Editar perfil" → "Eliminar mi cuenta".</li>
                            <li>Para otras solicitudes, escribir a <a href="mailto:{{ config('legal.privacy_email') }}" class="text-pink-400 underline">{{ config('legal.privacy_email') }}</a>. Podemos pedirte que acredites tu identidad.</li>
                        </ul>
                        <p>Si no quedas conforme, puedes reclamar ante la autoridad de protección de datos o los tribunales de tu país.</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">9. Normas según tu país</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <p>Respetamos los derechos que te reconoce la legislación aplicable, entre ellas:</p>
                        <ul class="list-disc list-outside space-y-2 ml-6">
                            <li><strong class="text-white">Chile:</strong> Ley N° 19.628 y, desde su entrada en vigencia el 15 de octubre de 2027, Ley N° 21.719.</li>
                            <li><strong class="text-white">Uruguay:</strong> Ley N° 18.331.</li>
                            <li><strong class="text-white">Argentina:</strong> Ley N° 25.326. La Agencia de Acceso a la Información Pública es el órgano de control.</li>
                            <li><strong class="text-white">Colombia:</strong> Ley 1581 de 2012.</li>
                            <li><strong class="text-white">Perú:</strong> Ley N° 29733.</li>
                            <li><strong class="text-white">Ecuador:</strong> Ley Orgánica de Protección de Datos Personales.</li>
                            <li><strong class="text-white">México:</strong> Ley Federal de Protección de Datos Personales en Posesión de los Particulares.</li>
                            <li><strong class="text-white">España:</strong> Reglamento General de Protección de Datos (UE) 2016/679.</li>
                        </ul>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">10. Cookies y analítica</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <p>Usamos cookies necesarias para iniciar sesión y proteger formularios, y cookies de Google Analytics para medir el uso del sitio. Puedes bloquearlas o borrarlas desde tu navegador; si bloqueas las necesarias, algunas funciones dejarán de operar.</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">11. Seguridad</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <p>Aplicamos medidas técnicas y organizativas razonables, como contraseñas cifradas y control de acceso. Ningún sistema es completamente seguro. Si ocurre una vulneración que afecte tus datos, la informaremos conforme a la ley aplicable.</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">12. Menores de edad</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <p>BigDad es exclusivamente para mayores de 18 años. Eliminamos las cuentas de menores que detectemos.</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pink-400 mb-4">13. Cambios a esta política</h2>
                    <div class="space-y-4 text-gray-300 leading-relaxed">
                        <p>Publicaremos los cambios en esta página y actualizaremos la fecha. Si son relevantes, te avisaremos por correo o en la plataforma.</p>
                    </div>
                </section>

            </div>
        </div>
    </main>

    @include('partials.footer')
</body>

</html>
