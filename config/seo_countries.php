<?php

/*
|--------------------------------------------------------------------------
| Contenido SEO por país
|--------------------------------------------------------------------------
|
| Contenido fijo que se renderiza en el servidor en /sugar-babies/{pais} y
| /sugar-daddies/{pais}, aunque el país tenga 0 perfiles públicos.
|
| La clave de cada país es el slug de la tabla `countries`. Cada país tiene
| una versión `sugar_baby` y otra `sugar_daddy` con:
|   - meta_title        (opcional, por defecto se usa la plantilla estándar)
|   - meta_description  (< 155 caracteres, nunca con contadores)
|   - intro, cities_text, how_it_works, safety  (arrays de párrafos)
|   - faqs              (4-6 preguntas: ['question' => ..., 'answer' => ...])
|
| Los países con `sugar_baby`/`sugar_daddy` en null usan el texto genérico
| de App\Models\Country::seoContent(). Las páginas /sugar-daddies/{pais} sin
| contenido propio se marcan noindex y no entran al sitemap.
|
*/

return [

    // Países destacados en la home y en el blog (enlaces internos).
    'featured' => ['uruguay', 'republica-dominicana', 'colombia', 'argentina', 'chile'],

    'countries' => [

        'uruguay' => [
            'name' => 'Uruguay',
            'cities' => ['Montevideo', 'Punta del Este', 'Colonia del Sacramento', 'Maldonado', 'Salto', 'Paysandú'],

            'sugar_baby' => [
                'meta_description' => 'Sugar Babies en Uruguay: perfiles moderados en Montevideo y Punta del Este, chat solo con match mutuo y total discreción. Crea tu perfil gratis.',
                'intro' => [
                    'Uruguay tiene un ritmo propio: tranquilo, educado y discreto. Esa forma de ser encaja muy bien con el sugar dating, una manera de conocer gente en la que ambas personas dicen desde el principio qué esperan de la relación. En BigDad reunimos a Sugar Babies y Sugar Daddies de todo el país que prefieren la claridad a los juegos de adivinanzas y que valoran la privacidad tanto como la buena conversación.',
                    'Si eres una Sugar Baby en Uruguay, aquí puedes crear un perfil cuidado, mostrar tus intereses y decidir con quién hablas. Si eres un Sugar Daddy, encontrarás personas que buscan compañía, mentoría, viajes o experiencias compartidas, siempre entre adultos y con acuerdos transparentes. Nada se publica sin revisión y nadie puede escribirte si tú no has mostrado interés primero.',
                ],
                'cities_text' => [
                    'Montevideo concentra la mayor parte de la actividad: la Rambla, Pocitos, Carrasco y la Ciudad Vieja son zonas ideales para una primera cita en un café o un restaurante con vista al río. Punta del Este y Maldonado cobran vida en verano, entre diciembre y marzo, cuando llegan viajeros de la región y la agenda social se llena de cenas, eventos y escapadas cortas.',
                    'Colonia del Sacramento, con su barrio histórico declarado Patrimonio de la Humanidad, es perfecta para un plan de fin de semana sin apuro. En el litoral, Salto y Paysandú ofrecen un ambiente más reservado, con termas y paseos junto al río Uruguay. Estés donde estés, puedes indicar tu ciudad en el perfil para que te encuentren personas cercanas.',
                ],
                'how_it_works' => [
                    'Crear tu cuenta es gratis y toma pocos minutos. Eliges tu rol, confirmas que eres mayor de 18 años y subes al menos una foto, que nuestro equipo revisa antes de hacerla pública. Luego completas tu perfil con tus intereses, tu estilo de vida y lo que buscas en una relación.',
                    'Después puedes explorar perfiles y dar Like a quienes te interesen. El chat solo se abre cuando hay un match mutuo, es decir, cuando ambas personas se dieron Like. Así las conversaciones empiezan con interés real y sin mensajes no deseados. Si quieres más visibilidad, existen opciones premium, pero no son necesarias para conocer gente.',
                ],
                'safety' => [
                    'Tu privacidad está en el centro de BigDad. Las fotos y los textos se moderan antes de publicarse, puedes mantener tu perfil en modo privado y nunca mostramos tus datos de contacto. Te recomendamos no compartir tu dirección, tu lugar de trabajo ni datos bancarios en los primeros mensajes.',
                    'Para una primera cita, elige un lugar público y concurrido, avisa a alguien de confianza dónde estarás y usa tu propio medio de transporte. Si alguien te presiona, te pide dinero por adelantado o no respeta tus límites, bloquéalo y repórtalo: revisamos cada denuncia. El sugar dating se basa en el respeto y en acuerdos libres entre adultos.',
                ],
                'faqs' => [
                    ['question' => '¿Es gratis registrarse como Sugar Baby en Uruguay?', 'answer' => 'Sí. Crear tu perfil, subir fotos, explorar y chatear con tus matches es gratis. Las funciones premium son opcionales y solo sirven para ganar visibilidad.'],
                    ['question' => '¿En qué ciudades de Uruguay hay más actividad?', 'answer' => 'Montevideo concentra la mayor parte de los perfiles, seguida de Punta del Este y Maldonado, sobre todo en temporada de verano. También hay usuarios en Colonia, Salto y Paysandú.'],
                    ['question' => '¿Quién puede ver mi perfil?', 'answer' => 'Solo se publica después de que nuestro equipo lo revisa. Además, puedes activar el modo privado para que tu perfil no aparezca en los listados públicos del país.'],
                    ['question' => '¿Me puede escribir cualquier persona?', 'answer' => 'No. El chat se habilita únicamente cuando hay un match mutuo, es decir, cuando ambas personas se dieron Like.'],
                    ['question' => '¿Qué edad mínima se necesita?', 'answer' => 'BigDad es exclusivamente para mayores de 18 años. La edad se valida en el registro y cualquier perfil que no cumpla esta regla se elimina.'],
                ],
            ],

            'sugar_daddy' => [
                'meta_description' => '¿Buscas un Sugar Daddy en Uruguay o eres uno? Conecta en Montevideo y Punta del Este con perfiles moderados y chat privado. Regístrate gratis.',
                'intro' => [
                    'Ser Sugar Daddy en Uruguay significa valorar la discreción. En un país donde casi todos se conocen, pocas personas quieren exponer su vida personal en aplicaciones de citas masivas. BigDad nació para ofrecer otra experiencia: una comunidad moderada, con perfiles revisados y conversaciones que solo empiezan cuando existe interés de ambas partes.',
                    'Aquí puedes conocer Sugar Babies de Montevideo, Punta del Este y el resto del país que buscan una relación clara, con expectativas habladas desde el principio: compañía para cenas y eventos, viajes, mentoría profesional o simplemente buena conversación. Los perfiles de Sugar Daddies son siempre privados, así que solo te ven las personas con las que decides interactuar.',
                ],
                'cities_text' => [
                    'En Montevideo, los barrios de Carrasco, Pocitos y Punta Carretas reúnen restaurantes, hoteles y bares tranquilos donde una primera cita fluye sin miradas indiscretas. Muchos Sugar Daddies que viajan por trabajo coordinan encuentros en la capital entre semana y reservan el fin de semana para planes más largos.',
                    'Punta del Este es el punto de encuentro del verano: cenas en La Barra o José Ignacio, eventos privados y escapadas de pocos días. Colonia del Sacramento, a una hora de ferry de Buenos Aires, es ideal para quienes se mueven entre Uruguay y Argentina. También hay perfiles en Maldonado, Salto y Paysandú para quienes viven o trabajan en el interior.',
                ],
                'how_it_works' => [
                    'Te registras gratis como Sugar Daddy, confirmas tu edad y completas un perfil que no aparece en ningún listado público. Puedes contar a qué te dedicas en términos generales, qué tipo de relación buscas y qué te gusta hacer en tu tiempo libre, sin revelar datos que te identifiquen.',
                    'Luego exploras perfiles de Sugar Babies en tu ciudad y das Like a quienes te interesen. Cuando el interés es mutuo se abre un chat privado para conocerse y acordar expectativas antes del primer encuentro. Las membresías premium te dan más visibilidad y funciones adicionales, pero puedes empezar sin pagar nada.',
                ],
                'safety' => [
                    'Tu reputación importa y la protegemos. Tu perfil nunca se muestra en páginas públicas, las fotos pasan por moderación y los pagos de membresías se procesan de forma segura a través de Mercado Pago, sin guardar los datos de tu tarjeta en BigDad. Puedes bloquear y reportar a cualquier usuario en todo momento.',
                    'Recomendamos acordar con claridad las expectativas antes de conocerse, desconfiar de quien pida dinero antes de una primera cita y reunirse siempre en lugares públicos. Una buena relación sugar se construye con respeto, honestidad y acuerdos libres entre adultos.',
                ],
                'faqs' => [
                    ['question' => '¿Mi perfil de Sugar Daddy es público?', 'answer' => 'No. Los perfiles de Sugar Daddies son siempre privados: no aparecen en listados públicos ni en buscadores. Solo los ven las personas con las que interactúas dentro de la plataforma.'],
                    ['question' => '¿Cuánto cuesta ser Sugar Daddy en BigDad?', 'answer' => 'El registro es gratis. Puedes explorar y chatear con tus matches sin pagar. Las membresías premium son opcionales y agregan visibilidad y funciones adicionales.'],
                    ['question' => '¿Dónde puedo conocer Sugar Babies en Uruguay?', 'answer' => 'La mayor parte de la actividad está en Montevideo y, durante el verano, en Punta del Este. También hay perfiles en Colonia, Maldonado, Salto y Paysandú.'],
                    ['question' => '¿Cómo empiezo una conversación?', 'answer' => 'Das Like a los perfiles que te interesan. Si la otra persona también te da Like, se abre el chat automáticamente.'],
                    ['question' => '¿Cómo se pagan las membresías?', 'answer' => 'A través de Mercado Pago, con los medios de pago habituales en Uruguay. BigDad no almacena los datos de tu tarjeta.'],
                    ['question' => '¿Qué tipo de relación puedo encontrar?', 'answer' => 'Depende de lo que acuerden ambas personas: compañía para cenas y eventos, viajes, mentoría o una relación estable con expectativas claras. Lo importante es hablarlo desde el principio y respetar siempre los límites de la otra persona.'],
                ],
            ],
        ],

        'republica-dominicana' => [
            'name' => 'República Dominicana',
            'cities' => ['Santo Domingo', 'Santiago de los Caballeros', 'Punta Cana', 'La Romana', 'Puerto Plata', 'Samaná'],

            'sugar_baby' => [
                'meta_description' => 'Sugar Babies en República Dominicana: conecta en Santo Domingo, Santiago y Punta Cana con perfiles moderados y chat privado. Únete gratis.',
                'intro' => [
                    'República Dominicana combina una vida urbana intensa con algunos de los destinos más buscados del Caribe. Esa mezcla atrae a personas exitosas, locales y extranjeras, que buscan compañía de calidad sin rodeos. En BigDad, las Sugar Babies dominicanas encuentran un espacio moderado donde pueden presentarse tal como son y decidir con quién conversar.',
                    'El sugar dating es una forma de conocer gente basada en la honestidad: cada persona expresa desde el principio qué busca, ya sea mentoría, apoyo para sus estudios o proyectos, viajes o planes compartidos. Todo ocurre entre adultos, con respeto y con acuerdos que ambas partes aceptan libremente. Nadie puede escribirte si tú no has mostrado interés primero.',
                    'Tanto si vives en la capital como en una zona turística, BigDad te permite conocer personas que valoran la conversación, la puntualidad y el trato respetuoso. Tu perfil habla por ti: una buena foto, una descripción honesta y tus intereses bien definidos son la mejor carta de presentación para atraer a quien realmente encaja contigo.',
                ],
                'cities_text' => [
                    'Santo Domingo es el centro de la actividad. La Zona Colonial, Piantini, Naco y el Malecón ofrecen restaurantes, terrazas y cafés perfectos para una primera cita tranquila. Santiago de los Caballeros, la segunda ciudad del país, tiene una escena social más reservada, con buena gastronomía y planes de fin de semana en la zona del Cibao.',
                    'Punta Cana y La Romana reciben cada año a viajeros que buscan compañía para cenas, eventos o escapadas de varios días. En la costa norte, Puerto Plata y Samaná son ideales para planes de playa y naturaleza. Indica tu ciudad en el perfil para que te encuentren personas que viven cerca o que viajarán a tu zona.',
                ],
                'how_it_works' => [
                    'Te registras gratis, eliges el rol de Sugar Baby, confirmas que eres mayor de 18 años y subes al menos una foto. Nuestro equipo revisa cada foto y cada texto antes de publicarlos, así la comunidad mantiene un estándar de calidad y seriedad.',
                    'Después completas tu perfil con tus intereses y lo que buscas, exploras perfiles y das Like a quienes te llamen la atención. Cuando el Like es mutuo se abre el chat y pueden conocerse con calma antes de acordar un encuentro. Tú decides el ritmo en todo momento.',
                ],
                'safety' => [
                    'Tu seguridad es prioridad. Puedes mantener tu perfil en modo privado, bloquear a cualquier usuario y reportar comportamientos sospechosos. Te recomendamos no compartir tu dirección, tu número de cédula ni datos bancarios, y desconfiar de cualquiera que te pida dinero o códigos de verificación.',
                    'Para la primera cita, elige un lugar público, avisa a una persona de confianza y usa tu propio transporte. Si algo no te hace sentir cómoda, termina la conversación sin dar explicaciones. En BigDad las relaciones se basan en el respeto y en límites claros.',
                ],
                'faqs' => [
                    ['question' => '¿Es gratis ser Sugar Baby en República Dominicana?', 'answer' => 'Sí. El registro, el perfil, la exploración y el chat con tus matches son gratuitos. Las funciones premium son opcionales.'],
                    ['question' => '¿En qué ciudades hay más usuarios?', 'answer' => 'Santo Domingo concentra la mayor parte de la actividad, seguida de Santiago de los Caballeros y de las zonas turísticas de Punta Cana y La Romana.'],
                    ['question' => '¿Puedo ocultar mi perfil?', 'answer' => 'Sí. Puedes activar el modo privado para que tu perfil no aparezca en los listados públicos y solo lo vean tus matches.'],
                    ['question' => '¿Quién puede enviarme mensajes?', 'answer' => 'Solo las personas con las que tienes match mutuo. Si no das Like a alguien, esa persona no puede escribirte.'],
                    ['question' => '¿Cómo reporto un perfil sospechoso?', 'answer' => 'Desde el perfil o el chat puedes bloquear y reportar. Nuestro equipo revisa cada reporte y elimina a quienes no respetan las reglas de la comunidad.'],
                    ['question' => '¿Necesito experiencia previa en sugar dating?', 'answer' => 'No. Muchas personas llegan a BigDad sin experiencia. Lo importante es tener claro qué buscas, expresarlo con honestidad en tu perfil y conversar con calma antes de acordar un encuentro.'],
                ],
            ],

            'sugar_daddy' => [
                'meta_description' => 'Sugar Daddy en República Dominicana: conoce Sugar Babies en Santo Domingo y Punta Cana con perfil privado y chat solo con match. Regístrate gratis.',
                'intro' => [
                    'Muchos Sugar Daddies en República Dominicana son empresarios, profesionales o viajeros frecuentes que valoran su tiempo y su privacidad. Buscan compañía para cenas, eventos o viajes por el Caribe, pero no quieren exponerse en aplicaciones de citas masivas. BigDad ofrece una alternativa discreta, con perfiles moderados y conversaciones que empiezan solo cuando hay interés mutuo.',
                    'Aquí conocerás Sugar Babies de Santo Domingo, Santiago y las zonas turísticas del país que buscan relaciones claras, con expectativas habladas desde el inicio. Tu perfil de Sugar Daddy es siempre privado: no aparece en listados públicos y solo lo ven las personas con las que decides interactuar.',
                    'Tanto si vives en el país como si viajas con frecuencia por negocios o descanso, BigDad te ayuda a coincidir con personas afines antes de llegar. Una descripción sincera sobre lo que buscas y lo que puedes ofrecer en términos de tiempo, experiencias y conversación marca la diferencia al momento de generar un match.',
                ],
                'cities_text' => [
                    'En Santo Domingo, Piantini, Naco y Serrallés concentran hoteles, restaurantes y lounges ideales para una cita discreta después del trabajo. La Zona Colonial ofrece un ambiente más relajado para un paseo o una cena con historia. Santiago de los Caballeros es la opción natural para quienes hacen negocios en el Cibao.',
                    'Punta Cana, Cap Cana y La Romana, con Casa de Campo, son destinos habituales para escapadas de fin de semana y viajes de varios días. En la costa norte, Puerto Plata y Samaná ofrecen playas tranquilas y hoteles boutique. Al explorar puedes enfocarte en la ciudad que te interesa para coincidir con perfiles cercanos.',
                ],
                'how_it_works' => [
                    'Te registras gratis como Sugar Daddy, confirmas tu edad y armas un perfil privado donde cuentas qué tipo de relación buscas y qué te gusta hacer, sin necesidad de revelar datos que te identifiquen. Las fotos pasan por moderación antes de ser visibles para tus matches.',
                    'Exploras perfiles de Sugar Babies en tu zona y das Like a quienes te interesen. Cuando el interés es mutuo se abre un chat privado para conocerse y acordar expectativas antes del primer encuentro. Si quieres más visibilidad y funciones adicionales, puedes activar una membresía premium cuando lo decidas.',
                ],
                'safety' => [
                    'La discreción es la base de BigDad. Tu perfil nunca se publica en páginas abiertas, los pagos de membresías se procesan con Mercado Pago sin guardar los datos de tu tarjeta en la plataforma y puedes bloquear o reportar a cualquier usuario en todo momento.',
                    'Recomendamos verificar que la conversación sea coherente, no enviar dinero antes de conocerse y reunirse siempre en lugares públicos. Acordar expectativas con claridad evita malentendidos y hace que la relación sea positiva para ambas partes. Todo debe ocurrir entre adultos y con total consentimiento.',
                ],
                'faqs' => [
                    ['question' => '¿Mi perfil de Sugar Daddy aparece en Google o en listados públicos?', 'answer' => 'No. Los perfiles de Sugar Daddies son siempre privados y no aparecen en listados públicos ni en buscadores.'],
                    ['question' => '¿Puedo usar BigDad si viajo a Punta Cana o Santo Domingo?', 'answer' => 'Sí. Puedes explorar perfiles de Sugar Babies de la zona y conversar con tus matches antes de tu viaje.'],
                    ['question' => '¿Es gratis registrarse como Sugar Daddy?', 'answer' => 'Sí. El registro y el chat con tus matches son gratuitos. Las membresías premium son opcionales y agregan visibilidad y funciones adicionales.'],
                    ['question' => '¿Cómo se habilita el chat?', 'answer' => 'Solo cuando hay un match mutuo: tú das Like a un perfil y esa persona también te da Like.'],
                    ['question' => '¿Qué hago si alguien me pide dinero antes de conocernos?', 'answer' => 'No envíes dinero y repórtalo desde su perfil. Nuestro equipo revisa cada caso y elimina las cuentas que intentan estafar.'],
                    ['question' => '¿Cómo se pagan las membresías desde República Dominicana?', 'answer' => 'Las membresías se procesan de forma segura a través de Mercado Pago. BigDad no almacena los datos de tu tarjeta y puedes cancelar la renovación cuando quieras.'],
                ],
            ],
        ],

        'chile' => [
            'name' => 'Chile',
            'cities' => ['Santiago', 'Viña del Mar', 'Valparaíso', 'Concepción', 'Antofagasta', 'La Serena'],

            'sugar_baby' => [
                'meta_title' => 'Sugar Baby en Chile: Santiago y Viña del Mar | BigDad',
                'meta_description' => 'Sugar Baby en Chile: conoce Sugar Daddies en Santiago, Viña del Mar y Concepción. Perfiles moderados, chat con match mutuo y solo mayores de 18.',
                'intro' => [
                    'Si buscas qué es un sugar daddy y cómo funciona el sugar dating en Chile, la respuesta corta es esta: una relación entre adultos donde ambas personas dicen con claridad qué esperan, desde la primera conversación. En un país donde el costo de vida en Santiago puede ser exigente y donde muchas personas combinan estudios, trabajo y proyectos propios, cada vez más gente prefiere acuerdos honestos antes que citas llenas de ambigüedad.',
                    'BigDad es una plataforma de citas para mayores de 18 años, con perfiles moderados y comunicación solo entre personas que se han dado Like mutuamente. No es un servicio de acompañantes ni de escorts: aquí se conoce gente con respeto, transparencia y libertad para decir que no. Como Sugar Baby en Chile puedes crear tu perfil, contar tus intereses y decidir con quién conversas, sin presiones ni mensajes no solicitados.',
                    'Quienes buscan un sugar daddy en Chile suelen valorar la mentoría, la buena conversación, los viajes por el país o los planes de fin de semana. Lo importante es que cada acuerdo sea voluntario y que nadie prometa lo que no puede cumplir. Una descripción sincera de ti y de lo que buscas es la mejor forma de atraer a personas compatibles.',
                ],
                'cities_text' => [
                    'Santiago concentra la mayor parte de la actividad. Para una primera cita en un lugar público y tranquilo, funcionan bien los cafés y restaurantes de Providencia, Ñuñoa, Barrio Italia, Lastarria y Vitacura. Los sectores de Las Condes y el barrio El Golf tienen mucho movimiento durante el día, lo que ayuda a sentirte cómoda al conocer a alguien por primera vez.',
                    'En la costa, Viña del Mar y Valparaíso combinan paseos por el borde costero, cerros con miradores y una escena gastronómica muy activa, ideal para planes de fin de semana. Concepción, con su vida universitaria, y Antofagasta, ligada a la minería y los servicios, tienen comunidades más reservadas. En La Serena, el verano y la cercanía al valle del Elqui atraen a visitantes de todo el país. Indica tu ciudad en el perfil para que te encuentren personas cercanas.',
                ],
                'how_it_works' => [
                    'Crear tu cuenta es gratis. Eliges el rol de Sugar Baby, confirmas que eres mayor de 18 años y subes al menos una foto, que nuestro equipo revisa antes de hacerla pública. Luego completas tu perfil con tus intereses, tu estilo de vida y el tipo de relación que te gustaría tener.',
                    'Explora perfiles y da Like a quienes te interesen. El chat solo se abre cuando hay match mutuo, así las conversaciones empiezan con interés real de ambas partes. Si quieres más visibilidad existen funciones premium, pero no son necesarias para conocer gente ni para conversar con tus matches.',
                ],
                'safety' => [
                    'Antes de la primera cita, conversa lo suficiente para sentir confianza y desconfía de quien se niegue a hablar de forma clara o te apure para pasar a otra aplicación. No compartas tu RUT, tu dirección ni datos bancarios, y nunca entregues códigos de verificación que te lleguen por SMS o correo.',
                    'Elige un lugar público y concurrido, avisa a una persona de confianza dónde estarás, usa tu propio transporte o una aplicación de viajes y mantén tu teléfono cargado. Si alguien te pide dinero por adelantado, insiste en que te vayas a un lugar privado o no respeta un límite, bloquéalo y repórtalo: revisamos cada denuncia. BigDad es solo para mayores de 18 años.',
                ],
                'faqs' => [
                    ['question' => '¿Qué es un sugar daddy y qué es una sugar baby?', 'answer' => 'Es un tipo de relación entre adultos en la que ambas personas acuerdan de forma abierta qué esperan: compañía, mentoría, viajes o planes compartidos. Se basa en transparencia y consentimiento. No es un servicio de escorts y BigDad es solo para mayores de 18 años.'],
                    ['question' => '¿Cómo encontrar un sugar daddy en Chile?', 'answer' => 'Crea un perfil honesto en BigDad, sube fotos reales que nuestro equipo revisará y da Like a los perfiles que te interesen. Cuando el interés es mutuo se abre el chat. Conversa con calma y aclara expectativas antes de cualquier encuentro.'],
                    ['question' => '¿Es gratis la app sugar daddy en Chile?', 'answer' => 'Registrarte, crear tu perfil, explorar y chatear con tus matches es gratis. Las funciones premium son opcionales y sirven para ganar visibilidad.'],
                    ['question' => '¿En qué ciudades chilenas hay Sugar Babies?', 'answer' => 'La mayor actividad está en Santiago, seguida de Viña del Mar y Valparaíso. También hay usuarios en Concepción, Antofagasta y La Serena. Puedes indicar tu ciudad en el perfil.'],
                    ['question' => '¿Qué hago si alguien me pide dinero antes de conocernos?', 'answer' => 'No envíes dinero ni compartas códigos de verificación. Bloquea y reporta el perfil desde el chat; nuestro equipo revisa cada reporte y elimina las cuentas que intentan estafar.'],
                ],
            ],

            'sugar_daddy' => [
                'meta_title' => 'Sugar Daddy en Chile: Santiago y Viña del Mar | BigDad',
                'meta_description' => 'Sugar Daddy en Chile: perfil siempre privado, Sugar Babies moderadas en Santiago, Viña del Mar y Concepción, y chat solo con match mutuo. Solo +18.',
                'intro' => [
                    'Ser Sugar Daddy en Chile suele implicar poco tiempo libre y mucha preocupación por la privacidad. Empresarios, profesionales independientes, ejecutivos y viajeros frecuentes prefieren una plataforma donde las reglas estén claras antes de escribir el primer mensaje. En BigDad cada perfil se revisa, el chat solo se activa con match mutuo y la comunidad es exclusivamente para mayores de 18 años.',
                    'Si te preguntas cómo encontrar una Sugar Baby en Chile sin exponerte, esta app sugar daddy está pensada para eso: tu perfil de Sugar Daddy es siempre privado, no aparece en buscadores ni en listados públicos y solo lo ven las personas con las que decides interactuar. BigDad no es un servicio de acompañantes; es un espacio para conocer personas con acuerdos libres, respeto y transparencia.',
                    'Una relación sugar sana parte de hablar con honestidad: cuánto tiempo puedes dedicar, qué tipo de compañía buscas y qué límites son importantes para ti. Eso evita malentendidos y hace que la experiencia sea positiva para ambas partes.',
                ],
                'cities_text' => [
                    'En Santiago, las zonas de Vitacura, Las Condes, Providencia y Lastarria ofrecen restaurantes, cafés y hoteles donde una primera cita fluye con comodidad, y muchos usuarios coordinan encuentros después de la jornada laboral o durante almuerzos de trabajo. Barrio Italia y Ñuñoa son buenas alternativas para quienes prefieren planes más relajados.',
                    'Viña del Mar y Valparaíso son el destino clásico de fin de semana, con cenas frente al mar y paseos por los cerros. Antofagasta atrae a quienes se mueven por la minería y los servicios, y en Concepción y La Serena hay perfiles que combinan vida local con viajes por el país. Al explorar puedes filtrar por la ciudad que te interesa.',
                ],
                'how_it_works' => [
                    'Te registras gratis como Sugar Daddy, confirmas tu edad y armas un perfil privado donde cuentas a qué te dedicas en términos generales, qué buscas y qué disfrutas hacer. No necesitas revelar datos que te identifiquen. Las fotos pasan por moderación antes de ser visibles.',
                    'Exploras perfiles de Sugar Babies y das Like a quienes te interesen. Si el interés es mutuo, se abre un chat privado para conocerse y acordar expectativas. Las membresías premium agregan visibilidad y funciones adicionales, pero puedes empezar sin pagar.',
                ],
                'safety' => [
                    'Tu reputación importa. Tu perfil no se publica en páginas abiertas, puedes bloquear y reportar a cualquier usuario y los pagos de membresías se procesan mediante Mercado Pago, sin que BigDad guarde los datos de tu tarjeta.',
                    'Desconfía de quien pida dinero antes de conocerse, de historias que cambian con frecuencia o de perfiles que evitan una conversación coherente. Reúnete siempre en un lugar público, no compartas información financiera y deja claras tus expectativas desde el inicio. Todo debe ocurrir entre adultos y con consentimiento.',
                ],
                'faqs' => [
                    ['question' => '¿Mi perfil de Sugar Daddy es público en Chile?', 'answer' => 'No. Los perfiles de Sugar Daddies son siempre privados: no aparecen en buscadores ni en listados públicos. Solo los ven las personas con las que interactúas dentro de la plataforma.'],
                    ['question' => '¿Cómo funciona un sugar daddy en BigDad?', 'answer' => 'Creas un perfil, exploras Sugar Babies y das Like. Cuando ambas personas se dan Like se habilita el chat, donde pueden conocerse y acordar expectativas con respeto antes de reunirse.'],
                    ['question' => '¿Cuánto cuesta registrarse?', 'answer' => 'El registro y el chat con tus matches son gratuitos. Las membresías premium son opcionales y agregan visibilidad y funciones adicionales.'],
                    ['question' => '¿Es BigDad un servicio de escorts?', 'answer' => 'No. BigDad es una plataforma de citas para mayores de 18 años. No intermediamos servicios ni pagos entre usuarios; cada relación se basa en acuerdos libres, respeto y transparencia.'],
                    ['question' => '¿Dónde conozco Sugar Babies en Chile?', 'answer' => 'Principalmente en Santiago, Viña del Mar y Valparaíso, con presencia también en Concepción, Antofagasta y La Serena.'],
                ],
            ],
        ],

        'mexico' => [
            'name' => 'México',
            'cities' => ['Ciudad de México', 'Guadalajara', 'Monterrey', 'Cancún', 'Puebla', 'Querétaro'],

            'sugar_baby' => [
                'meta_title' => 'Sugar Baby en México: CDMX, Guadalajara | BigDad',
                'meta_description' => 'Sugar Baby en México: conoce Sugar Daddies en CDMX, Guadalajara, Monterrey y Cancún. Perfiles moderados, chat con match mutuo y solo para mayores de 18.',
                'intro' => [
                    'México es un país enorme y diverso, y el sugar dating se vive distinto en cada región. No es lo mismo moverse por la Ciudad de México que por Monterrey o por la Riviera Maya, pero la idea de fondo es igual: conocer a alguien con acuerdos claros, respeto y sin juegos. En BigDad, las Sugar Babies mexicanas encuentran un espacio moderado, solo para mayores de 18 años, donde ellas deciden con quién conversan.',
                    'Si te preguntas qué es un sugar daddy en México, piensa en una persona adulta con estabilidad que busca compañía, buena conversación y experiencias compartidas, y que lo dice abiertamente. Para muchas jóvenes, estudiar, emprender o pagar una renta en una ciudad cara hace atractiva la idea de conocer personas con quienes puedan hablar de mentoría, viajes o proyectos. Todo es voluntario y puede terminar cuando tú quieras.',
                    'BigDad no es un servicio de escorts ni de acompañantes. Es una plataforma de citas con perfiles revisados por moderación, en la que nadie puede escribirte si tú no has dado Like primero.',
                ],
                'cities_text' => [
                    'En la Ciudad de México, colonias como Roma, Condesa, Polanco, Coyoacán y Juárez tienen cafés, restaurantes y parques concurridos, ideales para una primera cita en un entorno público y de día. Guadalajara, con Providencia, Chapultepec y Zapopan, ofrece una escena social animada y más relajada, y Monterrey, con San Pedro Garza García y Valle Oriente, es un polo de negocios con mucho movimiento ejecutivo.',
                    'Cancún y la Riviera Maya reciben viajeros todo el año, y es común que se organicen planes de fin de semana en hoteles y restaurantes concurridos. Puebla y Querétaro, con centros históricos y vida universitaria, son opciones para quienes prefieren ciudades medianas. Indica tu ciudad en el perfil para que te encuentren personas cercanas.',
                ],
                'how_it_works' => [
                    'Te registras gratis, eliges el rol de Sugar Baby, confirmas que tienes más de 18 años y subes al menos una foto. Nuestro equipo revisa fotos y textos antes de publicarlos para mantener un estándar de calidad. Después completas tu perfil con tus intereses y lo que buscas.',
                    'Explora perfiles y da Like a quienes te llamen la atención. El chat solo se abre con un match mutuo, y tú marcas el ritmo de la conversación. Las funciones premium son opcionales y no son necesarias para conocer gente.',
                ],
                'safety' => [
                    'Cuida tu información: no compartas tu CURP, tu dirección, tus datos bancarios ni códigos de verificación. Desconfía de quien te pida transferencias, depósitos para supuestos trámites o que insista en pasar rápido a otra aplicación; son señales comunes de fraude.',
                    'Para la primera cita elige un lugar público y concurrido, comparte tu ubicación en tiempo real con alguien de confianza y usa tu propio transporte o una aplicación de viaje. Si algo no te da buena espina, puedes irte sin dar explicaciones. Bloquea y reporta cualquier perfil que no respete tus límites; revisamos cada reporte.',
                ],
                'faqs' => [
                    ['question' => '¿Qué es un sugar daddy en México?', 'answer' => 'Es una persona adulta que busca compañía y experiencias compartidas con otra persona adulta, con expectativas habladas desde el principio. Se basa en acuerdos libres y respeto. BigDad no es un servicio de escorts y es solo para mayores de 18 años.'],
                    ['question' => '¿Cómo encontrar un sugar daddy en México?', 'answer' => 'Regístrate en BigDad, completa un perfil honesto con fotos propias y explora perfiles en tu ciudad. Da Like a quienes te interesen y, cuando haya match mutuo, conversa en el chat antes de acordar una cita en un lugar público.'],
                    ['question' => '¿Hay una app sugar daddy gratuita en México?', 'answer' => 'En BigDad puedes registrarte, crear tu perfil, explorar y chatear con tus matches sin costo. Las funciones premium son opcionales.'],
                    ['question' => '¿En qué ciudades hay Sugar Babies en México?', 'answer' => 'Hay perfiles en Ciudad de México, Guadalajara, Monterrey, Cancún, Puebla y Querétaro, entre otras. Puedes indicar tu ciudad para ver personas cercanas.'],
                    ['question' => '¿Es seguro usar BigDad?', 'answer' => 'Moderamos fotos y textos, el chat solo se abre con match mutuo y puedes bloquear o reportar en cualquier momento. Aun así, recomendamos reunirte en lugares públicos y no compartir datos personales o financieros.'],
                    ['question' => '¿Puedo usar BigDad si soy menor de 18 años?', 'answer' => 'No. BigDad es exclusivamente para mayores de 18 años. La edad se valida en el registro y los perfiles que no cumplan esta regla se eliminan.'],
                ],
            ],

            'sugar_daddy' => [
                'meta_title' => 'Sugar Daddy en México: CDMX y Monterrey | BigDad',
                'meta_description' => 'Sugar Daddy en México: perfil siempre privado, Sugar Babies moderadas en CDMX, Monterrey, Guadalajara y Cancún. Chat solo con match mutuo y para +18.',
                'intro' => [
                    'Para un Sugar Daddy en México, el tiempo y la discreción valen tanto como la compatibilidad. Empresarios, directivos, profesionales y viajeros frecuentes buscan conocer personas sin exponer su vida en aplicaciones masivas. BigDad ofrece una comunidad moderada, solo para mayores de 18 años, donde el chat empieza únicamente cuando hay interés de ambas partes.',
                    'Si buscas una app sugar daddy en México, aquí tu perfil es siempre privado: no aparece en buscadores ni en listados públicos y solo lo ven las personas con las que interactúas. Puedes conocer Sugar Babies de la Ciudad de México, Guadalajara, Monterrey, Cancún y otras ciudades que buscan relaciones con expectativas claras, ya sea compañía para cenas y eventos, viajes o mentoría.',
                    'BigDad no es un servicio de acompañantes ni de escorts. Cada relación nace de un acuerdo libre entre adultos, basado en respeto, honestidad y la posibilidad de decir que no en cualquier momento.',
                ],
                'cities_text' => [
                    'En la Ciudad de México, Polanco, Lomas de Chapultepec, Santa Fe, Roma y Condesa concentran restaurantes y hoteles donde una cita discreta resulta natural. Monterrey, con San Pedro Garza García y el área de Valle Oriente, es un punto de encuentro para quienes viajan por negocios, y Guadalajara combina vida corporativa con una escena gastronómica muy fuerte en Providencia y Zapopan.',
                    'Cancún, Playa del Carmen y la Riviera Maya son destinos frecuentes para escapadas de fin de semana, mientras que Querétaro y Puebla ofrecen planes más tranquilos en ciudades históricas. Usa la ciudad en tu perfil para coincidir con personas cerca de donde vives o viajas.',
                ],
                'how_it_works' => [
                    'Te registras gratis como Sugar Daddy, confirmas tu edad y completas un perfil privado con lo que buscas y lo que disfrutas, sin datos que te identifiquen. Las fotos pasan por moderación antes de ser visibles.',
                    'Exploras perfiles de Sugar Babies y das Like a quienes te interesen. Con un match mutuo se abre el chat y pueden conocerse y aclarar expectativas antes de una cita. Las membresías premium son opcionales y agregan visibilidad y funciones adicionales.',
                ],
                'safety' => [
                    'Tu perfil nunca se publica en páginas abiertas, puedes bloquear o reportar a cualquier usuario en todo momento y los pagos de membresías pasan por Mercado Pago, sin que BigDad almacene los datos de tu tarjeta.',
                    'Evita enviar dinero antes de conocerse, desconfía de historias urgentes o de solicitudes de transferencias y cita siempre en un lugar público. Antes de reunirte, confirma que la persona sea coherente en sus mensajes y fotos. Hablar con claridad sobre expectativas protege a ambas partes.',
                ],
                'faqs' => [
                    ['question' => '¿Mi perfil de Sugar Daddy es visible en Google?', 'answer' => 'No. Los perfiles de Sugar Daddies son siempre privados y no aparecen en buscadores ni en listados públicos.'],
                    ['question' => '¿Cómo encontrar una Sugar Baby en México de forma segura?', 'answer' => 'Usa una plataforma con moderación como BigDad, conversa dentro del chat antes de cualquier cita, reúnete en lugares públicos y no envíes dinero antes de conocer a la persona.'],
                    ['question' => '¿Cuánto cuesta ser Sugar Daddy en BigDad?', 'answer' => 'El registro es gratis y puedes chatear con tus matches sin pagar. Las membresías premium son opcionales.'],
                    ['question' => '¿Puedo conocer perfiles si viajo a Cancún o Monterrey?', 'answer' => 'Sí. Puedes explorar perfiles de la ciudad que te interesa y conversar con tus matches antes de tu viaje.'],
                    ['question' => '¿BigDad intermedia pagos entre usuarios?', 'answer' => 'No. BigDad no es un servicio de escorts ni intermedia pagos o servicios entre usuarios. Solo procesa membresías opcionales mediante Mercado Pago.'],
                ],
            ],
        ],

        'colombia' => [
            'name' => 'Colombia',
            'cities' => ['Bogotá', 'Medellín', 'Cali', 'Barranquilla', 'Cartagena'],

            'sugar_baby' => [
                'meta_title' => 'Sugar Baby en Colombia: Bogotá y Medellín | BigDad',
                'meta_description' => 'Sugar Baby en Colombia: conoce Sugar Daddies en Bogotá, Medellín, Cali y Cartagena. Perfiles moderados, chat con match mutuo y solo mayores de 18 años.',
                'intro' => [
                    'Colombia es un país de ciudades con personalidades muy distintas, y eso se nota también en la forma de conocer gente. En BigDad, las Sugar Babies colombianas encuentran un espacio moderado para presentarse con honestidad y decidir con quién conversar. Es una plataforma solo para mayores de 18 años, con perfiles revisados y chat que se activa únicamente cuando hay Like de ambas personas.',
                    'Quien busca información sobre sugar daddy en Colombia suele querer entender primero qué implica. Es un tipo de relación entre adultos en la que se habla de forma abierta de expectativas: compañía, mentoría, viajes o planes compartidos. Para estudiantes, emprendedoras o profesionales jóvenes que viven en ciudades con costos altos, puede ser una forma de conocer personas con experiencia, siempre bajo acuerdos libres y sin obligaciones.',
                    'BigDad no es un servicio de escorts ni de acompañantes y no promete resultados económicos. Lo que ofrece es un entorno cuidado para conocer personas con respeto y transparencia.',
                ],
                'cities_text' => [
                    'En Bogotá, los sectores de Usaquén, Chicó, Zona T, Parque 93 y Chapinero son opciones muy concurridas para una primera cita, con cafés y restaurantes a plena vista. Medellín, con El Poblado, Laureles y Provenza, tiene una vida social activa y clima agradable todo el año, lo que facilita planes al aire libre en lugares abiertos.',
                    'Cali tiene su propio ritmo en barrios como Granada y San Antonio, Barranquilla se mueve entre Alto Prado, el norte de la ciudad y el malecón del río, y Cartagena, con el Centro Histórico, Bocagrande y Getsemaní, recibe visitantes durante todo el año. Indica tu ciudad en el perfil para que te encuentren personas que viven cerca o que viajarán a tu zona.',
                ],
                'how_it_works' => [
                    'Crea tu cuenta gratis, elige el rol de Sugar Baby, confirma que eres mayor de 18 años y sube al menos una foto. Nuestro equipo revisa fotos y textos antes de publicarlos. Después cuenta quién eres, qué te gusta y qué tipo de relación esperas.',
                    'Explora perfiles y da Like a quienes te interesen. Cuando el Like es mutuo se abre el chat y puedes conocer a la otra persona con calma. Nadie puede escribirte si tú no has mostrado interés. Las funciones premium son opcionales.',
                ],
                'safety' => [
                    'Protege tu identidad: no compartas tu número de cédula, tu dirección ni datos bancarios, y no hagas transferencias ni recargas a nadie que conozcas por internet. Desconfía de ofertas demasiado buenas, de quien dice estar de viaje y necesita ayuda con dinero o de quien insiste en llevar la conversación a otra aplicación.',
                    'Para la primera cita escoge un lugar público y con movimiento, avisa a alguien de confianza, comparte tu ubicación y usa tu propio transporte. No aceptes bebidas de desconocidos ni te dejes llevar a lugares privados. Bloquea y reporta lo que te incomode; revisamos cada reporte.',
                ],
                'faqs' => [
                    ['question' => '¿Qué es un sugar daddy en Colombia?', 'answer' => 'Es una persona adulta con estabilidad que busca compañía y experiencias con otra persona adulta, con expectativas claras desde el inicio. Se basa en consentimiento y respeto. BigDad no es un servicio de escorts y es solo para mayores de 18.'],
                    ['question' => '¿Cómo encontrar un sugar daddy en Colombia?', 'answer' => 'Crea un perfil honesto en BigDad, sube fotos reales y da Like a los perfiles que te interesen. Al haber match mutuo se abre el chat. Habla de expectativas antes de cualquier encuentro y cita siempre en lugares públicos.'],
                    ['question' => '¿Es gratis la app sugar daddy en Colombia?', 'answer' => 'Registrarte, explorar y chatear con tus matches no tiene costo. Las funciones premium son opcionales y buscan dar más visibilidad.'],
                    ['question' => '¿Hay Sugar Babies en Medellín, Bogotá y Cartagena?', 'answer' => 'Sí. La comunidad se concentra en Bogotá y Medellín, con presencia en Cali, Barranquilla y Cartagena. Puedes indicar tu ciudad en el perfil.'],
                    ['question' => '¿Cómo reporto a alguien sospechoso?', 'answer' => 'Desde el perfil o el chat puedes bloquear y reportar. Nuestro equipo revisa cada reporte y elimina a quienes incumplen las reglas, por ejemplo al pedir dinero por adelantado.'],
                ],
            ],

            'sugar_daddy' => [
                'meta_title' => 'Sugar Daddy en Colombia: Bogotá y Medellín | BigDad',
                'meta_description' => 'Sugar Daddy en Colombia: perfil siempre privado y Sugar Babies moderadas en Bogotá, Medellín, Cali y Cartagena. Chat solo con match mutuo. Solo mayores de 18.',
                'intro' => [
                    'Muchos Sugar Daddies en Colombia son empresarios, profesionales y ejecutivos que viajan entre Bogotá, Medellín y la costa Caribe, y que valoran su privacidad. BigDad ofrece una comunidad moderada, solo para mayores de 18 años, donde las conversaciones empiezan únicamente cuando hay interés de ambas partes.',
                    'Si buscas una app sugar daddy en Colombia, tu perfil aquí es siempre privado: no aparece en buscadores ni en listados públicos. Podrás conocer Sugar Babies de las principales ciudades del país que buscan relaciones con expectativas claras: compañía para cenas y eventos, viajes por el país o mentoría profesional.',
                    'BigDad no es un servicio de acompañantes ni de escorts. Cada relación se construye con respeto, transparencia y acuerdos libres, y cualquiera de las dos personas puede terminar la conversación cuando quiera.',
                ],
                'cities_text' => [
                    'En Bogotá, Usaquén, el Chicó, Parque 93 y la Zona G ofrecen restaurantes y hoteles donde una cita transcurre con tranquilidad, y es habitual coordinar encuentros después de reuniones de negocios. Medellín, con El Poblado y Laureles, combina vida corporativa y ocio, y la cercanía de municipios como Guatapé o Santa Fe de Antioquia da opciones para escapadas cortas.',
                    'Cartagena y Barranquilla concentran la actividad en la costa Caribe, con planes de fin de semana en el Centro Histórico, Bocagrande o frente al mar. Cali, con su vida gastronómica y su clima cálido, completa el mapa de las ciudades principales. Define tu ciudad en el perfil para coincidir con personas cercanas.',
                ],
                'how_it_works' => [
                    'Te registras gratis como Sugar Daddy, confirmas tu edad y armas un perfil privado donde cuentas qué buscas y qué disfrutas, sin revelar datos que te identifiquen. Las fotos pasan por moderación antes de mostrarse.',
                    'Exploras perfiles de Sugar Babies y das Like a quienes te interesen. Con match mutuo se abre el chat para conocerse y aclarar expectativas. Las membresías premium agregan visibilidad y funciones, y son completamente opcionales.',
                ],
                'safety' => [
                    'Tu perfil no se publica en páginas abiertas, puedes bloquear o reportar a cualquier usuario y los pagos de membresías se procesan con Mercado Pago, sin que BigDad guarde los datos de tu tarjeta.',
                    'No envíes dinero antes de conocer a la persona, desconfía de urgencias inventadas y reúnete en un lugar público. Si algo en la conversación no es coherente, tómate el tiempo que necesites antes de avanzar. Acordar expectativas desde el inicio evita malentendidos y protege a ambas partes.',
                ],
                'faqs' => [
                    ['question' => '¿Mi perfil de Sugar Daddy es público en Colombia?', 'answer' => 'No. Los perfiles de Sugar Daddies son siempre privados y no aparecen en listados públicos ni en buscadores.'],
                    ['question' => '¿Cómo funciona una app sugar daddy como BigDad?', 'answer' => 'Te registras, exploras perfiles moderados y das Like. Cuando hay match mutuo se habilita el chat, donde pueden conocerse y acordar expectativas antes de un encuentro.'],
                    ['question' => '¿Qué costo tiene?', 'answer' => 'Registrarte y chatear con tus matches es gratis. Las membresías premium son opcionales y se pagan mediante Mercado Pago.'],
                    ['question' => '¿Dónde hay más Sugar Babies en Colombia?', 'answer' => 'La mayor actividad está en Bogotá y Medellín, con presencia en Cali, Barranquilla y Cartagena.'],
                    ['question' => '¿Qué hago ante una posible estafa?', 'answer' => 'No envíes dinero ni datos personales, bloquea el perfil y repórtalo desde el chat. Revisamos cada caso y eliminamos las cuentas fraudulentas.'],
                ],
            ],
        ],

        'argentina' => [
            'name' => 'Argentina',
            'cities' => ['Buenos Aires', 'Córdoba', 'Rosario', 'Mendoza'],

            'sugar_baby' => [
                'meta_title' => 'Sugar Baby en Argentina: Buenos Aires | BigDad',
                'meta_description' => 'Sugar Baby en Argentina: conoce Sugar Daddies en Buenos Aires, Córdoba, Rosario y Mendoza. Perfiles moderados, chat con match mutuo y solo mayores de 18.',
                'intro' => [
                    'En Argentina, la inflación y los cambios constantes en el costo de vida hacen que muchas personas jóvenes piensen distinto sobre las relaciones, el trabajo y el futuro. El sugar dating aparece como una forma de conocer a alguien con quien hablar de manera directa: cada persona dice qué espera y qué no. En BigDad, las Sugar Babies argentinas encuentran un espacio moderado, solo para mayores de 18 años, con chat habilitado únicamente tras un match mutuo.',
                    'Si estás buscando un sugar daddy en Argentina, conviene tener en claro que no se trata de un servicio ni de una transacción garantizada, sino de una relación entre adultos basada en acuerdos libres, respeto y transparencia. BigDad no es un servicio de escorts ni de acompañantes, y no promete ingresos ni beneficios económicos.',
                    'Tu perfil es tu presentación: fotos propias, una descripción honesta y tus intereses, desde la música y el estudio hasta los viajes por el país, ayudan a atraer a personas realmente compatibles.',
                ],
                'cities_text' => [
                    'Buenos Aires concentra la mayor parte de la actividad. Palermo, Recoleta, Belgrano, Puerto Madero y San Telmo ofrecen cafés, restaurantes y paseos muy concurridos, ideales para una primera cita en un lugar público y a plena luz del día. También hay perfiles en el Gran Buenos Aires, como Vicente López y San Isidro.',
                    'Córdoba, con su gran población universitaria y barrios como Nueva Córdoba y Cerro de las Rosas, tiene una escena social muy viva. Rosario suma la costanera del Paraná y una oferta gastronómica fuerte, y Mendoza combina bodegas, montañas y una vida tranquila en Chacras de Coria y la zona de la Alameda. Indica tu ciudad en el perfil para que te encuentren personas cercanas.',
                ],
                'how_it_works' => [
                    'Crear tu cuenta es gratis. Eliges el rol de Sugar Baby, confirmas que eres mayor de 18 años y subes al menos una foto que nuestro equipo revisa antes de publicarla. Luego completas tu perfil con tus intereses y el tipo de relación que buscas.',
                    'Explora perfiles y da Like a quienes te interesen. Solo cuando el Like es mutuo se abre el chat, y tú decides el ritmo. Las funciones premium son opcionales, y las membresías se pagan con Mercado Pago, un medio de pago ya familiar en Argentina.',
                ],
                'safety' => [
                    'Cuida tus datos: no compartas tu DNI, tu CBU, tu dirección ni códigos de verificación, y desconfía de quien te pida transferencias, aunque sea un monto pequeño o una supuesta urgencia. Las estafas por transferencia son una de las más comunes en cualquier app de citas.',
                    'Para una primera cita, elige un lugar público con movimiento, avisa a una persona de confianza dónde estarás, comparte tu ubicación y regresa por tus propios medios, ya sea en taxi, aplicación de viajes o transporte público. Si algo te incomoda, tienes derecho a irte. Bloquea y reporta cualquier perfil que no respete tus límites.',
                ],
                'faqs' => [
                    ['question' => '¿Qué es un sugar daddy en Argentina?', 'answer' => 'Es una persona adulta que busca compañía, conversación y experiencias compartidas con otra persona adulta, con expectativas claras. Se basa en el consentimiento y el respeto. BigDad no es un servicio de escorts y es solo para mayores de 18 años.'],
                    ['question' => '¿Cómo encontrar un sugar daddy en Argentina?', 'answer' => 'Armá un perfil sincero en BigDad, con fotos propias, y explorá perfiles de tu ciudad. Al haber match mutuo se abre el chat. Conversá con calma, aclará expectativas y encontrate siempre en un lugar público.'],
                    ['question' => '¿La app sugar daddy es gratis en Argentina?', 'answer' => 'Registrarte, explorar y chatear con tus matches es gratis. Las membresías premium son opcionales.'],
                    ['question' => '¿En qué ciudades argentinas hay Sugar Babies?', 'answer' => 'Hay más actividad en Buenos Aires, con presencia en Córdoba, Rosario y Mendoza. Podés indicar tu ciudad en el perfil.'],
                    ['question' => '¿Puedo mantener mi perfil privado?', 'answer' => 'Sí. Podés activar el modo privado para que tu perfil no aparezca en los listados públicos y solo lo vean tus matches.'],
                ],
            ],

            'sugar_daddy' => [
                'meta_title' => 'Sugar Daddy en Argentina: Buenos Aires | BigDad',
                'meta_description' => 'Sugar Daddy en Argentina: perfil siempre privado y Sugar Babies moderadas en Buenos Aires, Córdoba, Rosario y Mendoza. Chat solo con match mutuo. Solo +18.',
                'intro' => [
                    'Ser Sugar Daddy en Argentina implica, para muchos, equilibrar una agenda profesional exigente con la necesidad de discreción. Empresarios, profesionales independientes y viajeros frecuentes entre Buenos Aires, Córdoba, Rosario o Mendoza buscan una plataforma seria, con reglas claras. BigDad es exclusiva para mayores de 18 años, con perfiles moderados y chat solo tras un match mutuo.',
                    'Si te preguntás cómo encontrar una Sugar Baby en Argentina sin exponer tu vida privada, tu perfil de Sugar Daddy aquí es siempre privado: no aparece en buscadores ni en listados públicos. BigDad no es un servicio de acompañantes ni de escorts; es un espacio para conocer personas con acuerdos libres, respeto y transparencia.',
                    'Una relación sugar bien planteada empieza con una conversación honesta sobre tiempo, expectativas y límites. Eso evita malentendidos y permite que ambas partes disfruten de la experiencia.',
                ],
                'cities_text' => [
                    'En Buenos Aires, Puerto Madero, Recoleta, Palermo y Belgrano reúnen restaurantes, hoteles y bares donde una cita se desarrolla con comodidad. Para quienes viven en zona norte, Vicente López y San Isidro son opciones cercanas. Muchos usuarios coordinan encuentros tras reuniones de negocios o durante visitas a la capital.',
                    'Córdoba y Rosario son polos económicos con vida social activa, y Mendoza suma turismo enológico y escapadas de fin de semana. Colonia del Sacramento, al otro lado del Río de la Plata, también aparece en los planes de quienes se mueven entre Argentina y Uruguay. Elegí la ciudad que te interesa al explorar.',
                ],
                'how_it_works' => [
                    'Te registrás gratis como Sugar Daddy, confirmás tu edad y completás un perfil privado donde contás qué buscás y qué disfrutás, sin datos que te identifiquen. Las fotos se moderan antes de ser visibles.',
                    'Explorás perfiles de Sugar Babies y das Like a quienes te interesan. Con match mutuo se abre el chat para conocerse y aclarar expectativas. Las membresías premium, pagadas con Mercado Pago, son opcionales y agregan visibilidad y funciones.',
                ],
                'safety' => [
                    'Tu perfil no se publica en páginas abiertas, podés bloquear o reportar a cualquier usuario y BigDad no guarda los datos de tu tarjeta, ya que los pagos de membresías se procesan mediante Mercado Pago.',
                    'No transfieras dinero antes de conocer a la persona, desconfiá de pedidos urgentes o de historias que no cierran y encontrate siempre en un lugar público. Dejar claras las expectativas desde el inicio protege a ambas partes y hace que la relación sea respetuosa.',
                ],
                'faqs' => [
                    ['question' => '¿Mi perfil de Sugar Daddy es público en Argentina?', 'answer' => 'No. Los perfiles de Sugar Daddies son siempre privados y no aparecen en buscadores ni en listados públicos.'],
                    ['question' => '¿Cómo funciona BigDad para un Sugar Daddy?', 'answer' => 'Te registrás, explorás perfiles moderados y das Like. Si hay match mutuo se habilita el chat, donde pueden conocerse y acordar expectativas antes de un encuentro.'],
                    ['question' => '¿Cuánto cuesta?', 'answer' => 'Registrarte y chatear con tus matches es gratis. Las membresías premium son opcionales y se pagan con Mercado Pago.'],
                    ['question' => '¿BigDad es un servicio de escorts?', 'answer' => 'No. Es una plataforma de citas para mayores de 18 años. No intermedia servicios ni pagos entre usuarios; las relaciones se basan en acuerdos libres y respeto.'],
                    ['question' => '¿Dónde hay más Sugar Babies en Argentina?', 'answer' => 'La mayor actividad está en Buenos Aires, con presencia en Córdoba, Rosario y Mendoza.'],
                ],
            ],
        ],

        'peru' => [
            'name' => 'Perú',
            'cities' => ['Lima', 'Arequipa', 'Trujillo', 'Cusco'],

            'sugar_baby' => [
                'meta_title' => 'Sugar Baby en Perú: Lima, Arequipa y Cusco | BigDad',
                'meta_description' => 'Sugar Baby en Perú: conoce Sugar Daddies en Lima, Arequipa, Trujillo y Cusco. Perfiles moderados, chat con match mutuo y solo para mayores de 18 años.',
                'intro' => [
                    'Perú combina una capital enorme con ciudades de fuerte identidad regional, y esa diversidad se refleja en cómo se vive el sugar dating. En BigDad, las Sugar Babies peruanas encuentran un espacio moderado, solo para mayores de 18 años, donde pueden presentarse con honestidad y decidir con quién hablan. El chat se habilita únicamente cuando hay Like de ambas personas.',
                    'Si buscas qué es un sugar daddy en Perú, la idea central es una relación entre adultos con expectativas claras desde el inicio: compañía, mentoría, viajes o planes compartidos. Para jóvenes que estudian, emprenden o trabajan en una ciudad con tráfico, distancias largas y costos en aumento, puede ser una forma de conocer personas con experiencia, sin presiones ni compromisos que no deseen.',
                    'BigDad no es un servicio de escorts ni de acompañantes y no promete beneficios económicos. Ofrece perfiles revisados por moderación, privacidad y herramientas para bloquear y reportar.',
                ],
                'cities_text' => [
                    'En Lima, Miraflores, San Isidro, Barranco y Surco tienen cafés, restaurantes y malecones concurridos, perfectos para una primera cita en un entorno público y de día. Dada la distancia entre distritos, conviene escoger un lugar cercano a tu zona y planificar el regreso con anticipación.',
                    'Arequipa, con su centro histórico y barrios como Yanahuara y Cayma, tiene un ambiente más pausado. Trujillo combina vida cultural y cercanía a las playas de Huanchaco, y Cusco recibe viajeros de todo el mundo, con una escena social ligada al turismo. Indica tu ciudad en el perfil para que te encuentren personas cercanas.',
                ],
                'how_it_works' => [
                    'Crea tu cuenta gratis, elige el rol de Sugar Baby, confirma que eres mayor de 18 años y sube al menos una foto. Nuestro equipo revisa fotos y textos antes de publicarlos. Luego completa tu perfil con tus intereses y lo que esperas de una relación.',
                    'Explora perfiles y da Like a quienes te interesen. Cuando el Like es mutuo se abre el chat y puedes conocer a la otra persona a tu ritmo. Las funciones premium son opcionales; no las necesitas para conversar con tus matches.',
                ],
                'safety' => [
                    'Protege tus datos: no compartas tu DNI, tu dirección ni información bancaria, y desconfía de quien te pida depósitos, recargas o claves, incluso con pretextos como un supuesto trámite o una emergencia. Si alguien insiste en pasar de inmediato a otra aplicación, tómalo como una señal de alerta.',
                    'Para la primera cita elige un lugar público y concurrido, avisa a alguien de confianza, comparte tu ubicación y regresa por tus propios medios, preferentemente con una aplicación de transporte confiable. Si algo te incomoda, puedes terminar la cita sin dar explicaciones. Bloquea y reporta lo que no respete tus límites.',
                ],
                'faqs' => [
                    ['question' => '¿Qué es un sugar daddy en Perú?', 'answer' => 'Es una persona adulta que busca compañía y experiencias compartidas con otra persona adulta, con expectativas claras. Se basa en consentimiento y respeto. BigDad no es un servicio de escorts y es solo para mayores de 18 años.'],
                    ['question' => '¿Cómo encontrar un sugar daddy en Perú?', 'answer' => 'Crea un perfil honesto en BigDad con fotos propias y explora perfiles de tu ciudad. Si hay match mutuo se abre el chat. Habla de expectativas antes de reunirte y hazlo siempre en un lugar público.'],
                    ['question' => '¿La app sugar daddy es gratuita en Perú?', 'answer' => 'Registrarte, explorar y chatear con tus matches es gratis. Las funciones premium son opcionales.'],
                    ['question' => '¿Hay Sugar Babies fuera de Lima?', 'answer' => 'Sí. Aunque Lima concentra la mayor actividad, hay perfiles en Arequipa, Trujillo y Cusco. Puedes indicar tu ciudad en el perfil.'],
                    ['question' => '¿Qué hago si un perfil me pide dinero?', 'answer' => 'No envíes dinero ni claves. Bloquea y reporta el perfil desde el chat; nuestro equipo revisa cada reporte y elimina las cuentas fraudulentas.'],
                ],
            ],

            'sugar_daddy' => [
                'meta_title' => 'Sugar Daddy en Perú: Lima, Arequipa y Cusco | BigDad',
                'meta_description' => 'Sugar Daddy en Perú: perfil siempre privado y Sugar Babies moderadas en Lima, Arequipa, Trujillo y Cusco. Chat solo con match mutuo. Plataforma solo para +18.',
                'intro' => [
                    'Muchos Sugar Daddies en Perú son empresarios, ejecutivos y profesionales que se mueven entre Lima, el norte y el sur del país, con poco margen para la improvisación y mucha necesidad de discreción. BigDad es una plataforma solo para mayores de 18 años, con perfiles moderados y chat habilitado únicamente tras un match mutuo.',
                    'Si buscas una app sugar daddy en Perú, tu perfil de Sugar Daddy aquí es siempre privado: no aparece en buscadores ni en listados públicos. Puedes conocer Sugar Babies de Lima y otras ciudades que buscan relaciones con expectativas claras, como compañía para cenas y eventos, viajes por el país o mentoría.',
                    'BigDad no es un servicio de acompañantes ni de escorts. Cada relación debe nacer de un acuerdo libre entre adultos, con respeto, honestidad y la posibilidad de decir que no en cualquier momento.',
                ],
                'cities_text' => [
                    'En Lima, San Isidro, Miraflores, Barranco y Surco concentran hoteles, restaurantes y lounges donde una cita transcurre con comodidad, y es habitual coordinar encuentros cerca del lugar de trabajo para evitar traslados largos. El tráfico influye en la planificación, así que conviene acordar zona y horario con antelación.',
                    'Arequipa y Trujillo son polos regionales con vida empresarial y social propia, y Cusco, por su turismo, es un destino frecuente para escapadas de varios días hacia el Valle Sagrado. Define tu ciudad en el perfil para coincidir con personas cercanas a donde vives o viajas.',
                ],
                'how_it_works' => [
                    'Te registras gratis como Sugar Daddy, confirmas tu edad y completas un perfil privado con lo que buscas y lo que disfrutas, sin revelar datos que te identifiquen. Las fotos pasan por moderación antes de ser visibles.',
                    'Exploras perfiles de Sugar Babies y das Like a quienes te interesen. Con match mutuo se abre el chat para conocerse y aclarar expectativas. Las membresías premium agregan visibilidad y funciones adicionales y son opcionales.',
                ],
                'safety' => [
                    'Tu perfil no se publica en páginas abiertas, puedes bloquear o reportar a cualquier usuario en todo momento y los pagos de membresías se procesan con Mercado Pago, sin que BigDad almacene los datos de tu tarjeta.',
                    'No envíes dinero antes de conocer a la persona, desconfía de urgencias inventadas y reúnete siempre en un lugar público. Hablar con claridad sobre tiempo, expectativas y límites desde el principio evita malentendidos y protege a ambas partes.',
                ],
                'faqs' => [
                    ['question' => '¿Mi perfil de Sugar Daddy es público en Perú?', 'answer' => 'No. Los perfiles de Sugar Daddies son siempre privados y no aparecen en buscadores ni en listados públicos.'],
                    ['question' => '¿Cómo funciona BigDad para un Sugar Daddy?', 'answer' => 'Te registras, exploras perfiles moderados y das Like. Con match mutuo se habilita el chat, donde pueden conocerse y acordar expectativas antes de un encuentro.'],
                    ['question' => '¿Cuánto cuesta registrarse?', 'answer' => 'Registrarte y chatear con tus matches es gratis. Las membresías premium son opcionales y se pagan mediante Mercado Pago.'],
                    ['question' => '¿BigDad es un servicio de escorts?', 'answer' => 'No. Es una plataforma de citas para mayores de 18 años y no intermedia servicios ni pagos entre usuarios. Las relaciones se basan en acuerdos libres y respeto.'],
                    ['question' => '¿Dónde hay más Sugar Babies en Perú?', 'answer' => 'La mayor actividad está en Lima, con presencia en Arequipa, Trujillo y Cusco.'],
                ],
            ],
        ],

        // TODO: escribir contenido único (600-900 palabras por versión) para cada país.
        'bolivia' => ['name' => 'Bolivia', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'costa-rica' => ['name' => 'Costa Rica', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'cuba' => ['name' => 'Cuba', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'ecuador' => ['name' => 'Ecuador', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'el-salvador' => ['name' => 'El Salvador', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'espana' => ['name' => 'España', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'estados-unidos' => ['name' => 'Estados Unidos', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'guatemala' => ['name' => 'Guatemala', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'honduras' => ['name' => 'Honduras', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'nicaragua' => ['name' => 'Nicaragua', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'panama' => ['name' => 'Panamá', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'paraguay' => ['name' => 'Paraguay', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'puerto-rico' => ['name' => 'Puerto Rico', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
        'venezuela' => ['name' => 'Venezuela', 'cities' => [], 'sugar_baby' => null, 'sugar_daddy' => null], // TODO
    ],
];
