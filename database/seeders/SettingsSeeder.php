<?php

namespace Database\Seeders;

use App\Support\Settings;
use Database\Seeders\Support\Placeholder;
use Illuminate\Database\Seeder;

/**
 * Textos del «Brief web final» (15/11/2026). Español tal cual el brief;
 * portugués: lo que trae el brief (sección 8) y el resto como borrador
 * para que lo revise una persona nativa de Brasil antes de publicar.
 */
class SettingsSeeder extends Seeder
{
    protected static function t(string $es, string $pt): array
    {
        return ['es' => $es, 'pt' => $pt];
    }

    protected static function list(array $items): array
    {
        return array_map(fn ($pair) => ['text' => self::t($pair[0], $pair[1])], $items);
    }

    protected static function options(array $items): array
    {
        return array_map(fn ($pair) => ['label' => self::t($pair[0], $pair[1])], $items);
    }

    public function run(): void
    {
        $s = app(Settings::class);
        $t = fn ($es, $pt) => self::t($es, $pt);

        $s->put('general', [
            'tagline' => $t('Estudio de murales. Córdoba, Argentina y Brasil.', 'Estúdio de murais. Córdoba, Argentina e Brasil.'),
            'whatsapp' => '', // (CONFIRMAR) número de WhatsApp
            'email' => 'hola@asylummurales.com', // (crear)
            'notify_email' => '',
            'floating_whatsapp' => true,
            'whatsapp_message' => $t(
                'Hola Lucas, vi la web de Asylum Murales y quiero consultar por un mural. Mi espacio es: ',
                'Olá, Lucas! Vi o site da Asylum Murales e quero saber mais sobre um mural. Meu espaço é: ',
            ),
            'hours' => $t('8 a 18 h', '8h às 18h'),
            'service_area' => $t(
                'Trabajamos en toda la provincia de Córdoba, en Argentina, y en Brasil.',
                'Trabalhamos em toda a província de Córdoba, na Argentina, e no Brasil.',
            ),
            'cities' => ['Córdoba', 'Cosquín', 'Villa Carlos Paz', 'La Cumbre', 'Bialet Massé'],
            'instagram' => 'https://www.instagram.com/asylum.murales/',
            'behance' => '',
            'calendly_url' => '',
            'calendly_color' => 'e8452c',
            'cookie_banner' => true,
        ]);

        $s->put('form', [
            'show_budget' => true,
            'budget_ranges' => self::options([
                ['Menos de $2 millones', 'Menos de ARS 2 milhões'],
                ['Entre $2 y $5 millones', 'Entre ARS 2 e 5 milhões'],
                ['Más de $5 millones', 'Mais de ARS 5 milhões'],
                ['Todavía no lo sé', 'Ainda não sei'],
            ]),
            'space_types' => self::options([
                ['Restaurante, bar o cafetería', 'Restaurante, bar ou café'],
                ['Hotel, pousada u hostel', 'Hotel, pousada ou hostel'],
                ['Local comercial o shopping', 'Loja ou shopping'],
                ['Oficina o empresa', 'Escritório ou empresa'],
                ['Desarrollo inmobiliario o edificio', 'Empreendimento imobiliário ou prédio'],
                ['Institución o municipio', 'Instituição ou prefeitura'],
                ['Gimnasio o club', 'Academia ou clube'],
                ['Casa particular', 'Casa particular'],
                ['Otro', 'Outro'],
            ]),
            'deadlines' => self::options([
                ['Lo antes posible', 'O quanto antes'],
                ['En el próximo mes', 'No próximo mês'],
                ['En 1 a 3 meses', 'Em 1 a 3 meses'],
                ['En más de 3 meses', 'Em mais de 3 meses'],
                ['Sin fecha definida', 'Sem data definida'],
            ]),
            'sources' => self::options([
                ['Instagram', 'Instagram'],
                ['Google', 'Google'],
                ['Recomendación', 'Indicação'],
                ['Vi una obra de Asylum', 'Vi uma obra da Asylum'],
                ['Prensa', 'Imprensa'],
                ['Otro', 'Outro'],
            ]),
        ]);

        $s->put('hero', [
            'mode' => 'slider',
            'slides' => collect(range(1, 3))->map(fn ($i) => [
                'image' => Placeholder::make('hero', 100 + $i, 2400, 1500, 'portada'),
                'alt' => $t('Mural de Asylum Murales', 'Mural da Asylum Murales'),
            ])->all(),
            'slider_interval' => 6,
            'slider_effect' => 'zoom',
            'video_on_mobile' => false,
            'show_text' => true,
            'eyebrow' => $t('Estudio de murales · Córdoba, Argentina y Brasil', 'Estúdio de murais · Córdoba, Argentina e Brasil'),
            'title' => $t('Murales que hacen que tus clientes recuerden tu marca.', 'Murais que fazem seus clientes lembrarem da sua marca.'),
            'subtitle' => $t(
                'Transformamos y mejoramos la experiencia de las marcas con sus clientes a través del arte. Dirige Lucas «Asylum» Bertone.',
                'Transformamos e melhoramos a experiência das marcas com seus clientes por meio da arte. Direção de Lucas «Asylum» Bertone.',
            ),
            'show_buttons' => true,
            'primary_label' => $t('Agendá tu reunión estratégica', 'Agende sua reunião estratégica'),
            'secondary_label' => $t('Ver obras', 'Ver obras'),
            'align' => 'left',
            'overlay' => 45,
            'height' => 'full',
        ]);

        $s->put('home', [
            'sections' => collect(['trust', 'benefits', 'services', 'process', 'works', 'stats', 'lucas', 'press', 'testimonials', 'news', 'closing'])
                ->map(fn ($k) => ['key' => $k, 'enabled' => true])->all(),
            'trust_eyebrow' => $t('Desde 2019 · Lucas, más de 12 años pintando', 'Desde 2019 · Lucas, mais de 12 anos pintando'),
            'trust_intro' => $t('Trabajamos con', 'Trabalhamos com'),
            'benefits' => [
                ['icon' => 'connect', 'title' => $t('Conectan tu marca con tus clientes.', 'Conectam sua marca com seus clientes.'), 'text' => $t('Una obra que cuenta quién sos y por qué te eligen.', 'Uma obra que conta quem você é e por que escolhem você.')],
                ['icon' => 'camera', 'title' => $t('Se vuelven un lugar para fotografiar y compartir.', 'Viram um lugar para fotografar e compartilhar.'), 'text' => $t('Tus clientes posan, publican y tu marca circula en redes.', 'Seus clientes posam, publicam e sua marca circula nas redes.')],
                ['icon' => 'transform', 'title' => $t('Transforman tu espacio.', 'Transformam seu espaço.'), 'text' => $t('Una pared vacía pasa a ser la razón por la que te recuerdan.', 'Uma parede vazia passa a ser o motivo pelo qual lembram de você.')],
            ],
            'services_title' => $t('¿Qué necesita tu espacio?', 'Do que o seu espaço precisa?'),
            'process_title' => $t('No necesitás saber qué mural querés.', 'Você não precisa saber qual mural quer.'),
            'process_text' => $t(
                'Empezamos entendiendo tu marca, tu espacio y tu objetivo. Después, juntos, encontramos qué puede hacer el arte por vos.',
                'Começamos entendendo sua marca, seu espaço e seu objetivo. Depois, juntos, descobrimos o que a arte pode fazer por você.',
            ),
            'process_link' => $t('Ver cómo trabajamos', 'Ver como trabalhamos'),
            'works_title' => $t('Obras que ya trabajan para sus marcas.', 'Obras que já trabalham para suas marcas.'),
            'works_link' => $t('Ver todas las obras', 'Ver todas as obras'),
            'works_count' => 6,
            // (CONFIRMAR) el brief marca 340 murales y 3.000 m² entre paréntesis, y dice 12 y 13 años en distintos lugares.
            'stats' => [
                ['value' => '+13', 'label' => $t('años pintando', 'anos pintando')],
                ['value' => '+340', 'label' => $t('murales', 'murais')],
                ['value' => '+3.000', 'label' => $t('m² pintados', 'm² pintados')],
                ['value' => 'AR · BR', 'label' => $t('Argentina y Brasil', 'Argentina e Brasil')],
            ],
            'stats_confirmed' => false,
            'lucas_image' => Placeholder::make('lucas', 7, 1200, 1500, 'lucas'),
            'lucas_title' => $t('Detrás de cada obra hay un artista que lo da todo.', 'Atrás de cada obra há um artista que dá tudo de si.'),
            'lucas_text' => $t(
                'Soy Lucas «Asylum» Bertone. Dibujo desde los seis años y desde 2019 dirijo Asylum Murales. Estoy presente en casi todas las obras y, cuando el proyecto lo pide, sumo artistas y profesionales para ganar velocidad sin perder calidad.',
                'Sou Lucas «Asylum» Bertone. Desenho desde os seis anos e, desde 2019, dirijo a Asylum Murales. Estou presente em quase todas as obras e, quando o projeto pede, chamo artistas e profissionais para ganhar velocidade sem perder qualidade.',
            ),
            'lucas_link' => $t('Conocé a Lucas', 'Conheça o Lucas'),
            'press_title' => $t('Hablaron de nosotros', 'Falaram de nós'),
            'testimonials_title' => $t('Lo que dicen las marcas', 'O que as marcas dizem'),
            'news_title' => $t('Novedades', 'Novidades'),
            'news_count' => 3,
            'closing_title' => $t('Contanos qué querés lograr.', 'Conte o que você quer alcançar.'),
            'closing_text' => $t('Analizamos juntos qué puede hacer el arte por tu espacio o tu marca.', 'Analisamos juntos o que a arte pode fazer pelo seu espaço ou pela sua marca.'),
            'closing_image' => Placeholder::make('home', 8, 2400, 1400, 'cierre'),
        ]);

        $s->put('process', [
            'title' => $t('No necesitás saber qué mural querés.', 'Você não precisa saber qual mural quer.'),
            'intro' => $t(
                'Muchas marcas llegan con una intuición: su espacio podría decir más. Empezamos por ahí: escuchamos, leemos el lugar y recién después definimos si hace falta un mural o una intervención artística.',
                'Muitas marcas chegam com uma intuição: seu espaço poderia dizer mais. Começamos por aí: escutamos, lemos o lugar e só depois definimos se é preciso um mural ou uma intervenção artística.',
            ),
            'steps' => [
                [
                    'title' => $t('Reunión estratégica', 'Reunião estratégica'),
                    'text' => $t(
                        'Una hora, presencial en Córdoba o por videollamada. Entendemos tu marca, tu espacio y tu objetivo comercial, escuchamos tus inquietudes y vemos si podemos trabajar juntos. Te entregamos un diagnóstico.',
                        'Uma hora, presencial em Córdoba ou por videochamada. Entendemos sua marca, seu espaço e seu objetivo comercial, escutamos suas dúvidas e vemos se podemos trabalhar juntos. Entregamos um diagnóstico.',
                    ),
                    'image' => Placeholder::make('process', 21, 1400, 1000, 'reunion'),
                ],
                [
                    'title' => $t('Propuesta', 'Proposta'),
                    'text' => $t(
                        'Dos horas, sin costo. Vemos las paredes y las medidas, y te presentamos presupuesto, boceto y términos y condiciones para ejecutar todo.',
                        'Duas horas, sem custo. Vemos as paredes e as medidas e apresentamos orçamento, esboço e termos e condições para executar tudo.',
                    ),
                    'image' => Placeholder::make('process', 22, 1400, 1000, 'propuesta'),
                ],
                [
                    'title' => $t('Producción', 'Produção'),
                    'text' => $t(
                        'Planificamos y ejecutamos con materiales profesionales, andamios o grúa según la obra y seguros para trabajos de más de 4 metros. Lucas dirige cada obra.',
                        'Planejamos e executamos com materiais profissionais, andaimes ou guindaste conforme a obra e seguro para trabalhos acima de 4 metros. Lucas dirige cada obra.',
                    ),
                    'image' => Placeholder::make('process', 23, 1400, 1000, 'produccion'),
                ],
                [
                    'title' => $t('Entrega y contenido', 'Entrega e conteúdo'),
                    'text' => $t(
                        'Entregamos el espacio transformado con registro en foto y video, para que tu marca y la nuestra ganen visibilidad.',
                        'Entregamos o espaço transformado com registro em foto e vídeo, para que a sua marca e a nossa ganhem visibilidade.',
                    ),
                    'image' => Placeholder::make('process', 24, 1400, 1000, 'entrega'),
                ],
            ],
            'note' => $t(
                'La primera reunión tiene un valor simbólico que se informa al agendar y se descuenta del proyecto cuando avanzamos.',
                'A primeira reunião tem um valor simbólico, informado no agendamento, que é descontado do projeto quando seguimos em frente.',
            ),
            'times_title' => $t('Tiempos típicos', 'Prazos típicos'),
            'times' => [
                ['label' => $t('Obras pequeñas y medianas', 'Obras pequenas e médias'), 'value' => $t('2 a 10 días', '2 a 10 dias')],
                ['label' => $t('Gran escala', 'Grande escala'), 'value' => $t('20 a 35 días', '20 a 35 dias')],
            ],
            'payment_title' => $t('Pago y contrato', 'Pagamento e contrato'),
            'payment' => $t(
                'Pago por transferencia o efectivo, con cuotas según la complejidad de la obra. Se firma contrato y se factura.',
                'Pagamento por transferência ou em dinheiro, com parcelas conforme a complexidade da obra. Assinamos contrato e emitimos nota fiscal.',
            ),
            'closing_title' => $t('¿Listo para empezar?', 'Pronto para começar?'),
        ]);

        $s->put('brands', [
            'title' => $t('Murales para marcas y espacios.', 'Murais para marcas e espaços.'),
            'intro' => $t(
                'Cada espacio necesita algo distinto. Estos son los cuatro tipos de obra con los que trabajamos.',
                'Cada espaço precisa de algo diferente. Estes são os quatro tipos de obra com que trabalhamos.',
            ),
            'includes_title' => $t('Qué incluye siempre', 'O que está sempre incluído'),
            'includes' => self::list([
                ['Conversación estratégica', 'Conversa estratégica'],
                ['Planificación y boceto según tu marca y tu lugar', 'Planejamento e esboço de acordo com sua marca e seu espaço'],
                ['Materiales profesionales', 'Materiais profissionais'],
                ['Andamios o grúa según la obra', 'Andaimes ou guindaste conforme a obra'],
                ['Seguros para trabajos de más de 4 metros', 'Seguro para trabalhos acima de 4 metros'],
                ['Registro en foto y video para que tu marca y la nuestra ganen visibilidad', 'Registro em foto e vídeo para que a sua marca e a nossa ganhem visibilidade'],
            ]),
            'materials_title' => $t('Materiales y durabilidad', 'Materiais e durabilidade'),
            'materials' => $t(
                'Trabajamos con pinturas Sinteplast y Sherwin-Williams. En interiores, un mural dura en promedio 10 años; en exteriores, entre 5 y 7, según la superficie y el clima.',
                'Trabalhamos com tintas Sinteplast e Sherwin-Williams. Em ambientes internos, um mural dura em média 10 anos; em áreas externas, entre 5 e 7, dependendo da superfície e do clima.',
            ),
            'reasons_title' => $t('Por qué Asylum', 'Por que a Asylum'),
            'reasons' => [
                ['icon' => 'strategy', 'title' => $t('Primero la estrategia', 'Primeiro a estratégia'), 'text' => $t('Empezamos por entender el problema de tu marca, no por el boceto.', 'Começamos entendendo o problema da sua marca, não pelo esboço.')],
                ['icon' => 'measure', 'title' => $t('Una obra a tu medida', 'Uma obra sob medida'), 'text' => $t('Cada mural se crea para tu marca y tu lugar.', 'Cada mural é criado para a sua marca e o seu espaço.')],
                ['icon' => 'business', 'title' => $t('Visión de negocio', 'Visão de negócio'), 'text' => $t('Un mural tiene que funcionar dentro de tu negocio, no solo verse bien.', 'Um mural precisa funcionar dentro do seu negócio, não só ficar bonito.')],
                ['icon' => 'globe', 'title' => $t('Experiencia real', 'Experiência real'), 'text' => $t('Obras en Argentina y Brasil para marcas, comercios e instituciones.', 'Obras na Argentina e no Brasil para marcas, comércios e instituições.')],
                ['icon' => 'team', 'title' => $t('Capacidad para crecer con la obra', 'Capacidade para crescer com a obra'), 'text' => $t('Lucas dirige y, según la escala, suma artistas y profesionales.', 'Lucas dirige e, conforme a escala, chama artistas e profissionais.')],
                ['icon' => 'video', 'title' => $t('Más que una pared terminada', 'Mais que uma parede pronta'), 'text' => $t('Filmamos todo el proceso y cada obra también es contenido para tu marca.', 'Filmamos todo o processo e cada obra também vira conteúdo para a sua marca.')],
            ],
            'payment_title' => $t('Pago y contrato', 'Pagamento e contrato'),
            'payment' => $t(
                'Pago por transferencia o efectivo, con plan de cuotas según la obra. Los proyectos más grandes se presupuestan en dólares. Firmamos contrato con las empresas y emitimos factura.',
                'Pagamento por transferência ou em dinheiro, com parcelamento conforme a obra. Os projetos maiores são orçados em dólares. Assinamos contrato com as empresas e emitimos nota fiscal.',
            ),
            'closing_title' => $t('Contanos qué querés lograr y armamos la propuesta.', 'Conte o que você quer alcançar e montamos a proposta.'),
        ]);

        $s->put('about', [
            'portrait' => Placeholder::make('lucas', 9, 1200, 1500, 'retrato'),
            'title' => $t('Un artista que lo da todo en cada obra.', 'Um artista que dá tudo de si em cada obra.'),
            'story' => $t(
                '<p>Soy Lucas «Asylum» Bertone, artista y muralista de Córdoba, Argentina. Dibujo desde los seis años y me formé de manera autodidacta, con clases de ilustradores y pintores profesionales. Entendí temprano que la mejor comunicación es a través del arte.</p>'
                . '<p>Hace más de trece años que vivo de mi arte. En 2019 creé Asylum Murales para trabajar con marcas y espacios que quieren algo más que una pared pintada. Desde entonces pinté en Córdoba, en otras provincias y en Brasil (Santa Catarina y Bahía).</p>'
                . '<p>Estoy presente en casi todas las obras y, cuando el proyecto lo pide, invito a otros artistas y profesionales a sumarse para ganar velocidad sin perder calidad. Filmo todo el proceso para que cada mural también sea contenido para tu marca.</p>'
                . '<p><strong>Mi meta es ser el mejor socio de marca a marca.</strong></p>',
                '<p>Sou Lucas «Asylum» Bertone, artista e muralista de Córdoba, Argentina. Desenho desde os seis anos e me formei de forma autodidata, com aulas de ilustradores e pintores profissionais. Entendi cedo que a melhor comunicação é por meio da arte.</p>'
                . '<p>Há mais de treze anos vivo da minha arte. Em 2019 criei a Asylum Murales para trabalhar com marcas e espaços que querem algo mais do que uma parede pintada. Desde então pintei em Córdoba, em outras províncias e no Brasil (Santa Catarina e Bahia).</p>'
                . '<p>Estou presente em quase todas as obras e, quando o projeto pede, convido outros artistas e profissionais para ganhar velocidade sem perder qualidade. Filmo todo o processo para que cada mural também seja conteúdo para a sua marca.</p>'
                . '<p><strong>Minha meta é ser o melhor parceiro de marca para marca.</strong></p>',
            ),
            'collaborators_title' => $t('Artistas que suman a las obras', 'Artistas que somam às obras'),
            'collaborators' => $t('Lucas dirige cada obra e invita a artistas colaboradores según el proyecto.', 'Lucas dirige cada obra e convida artistas colaboradores de acordo com o projeto.'),
            'press_title' => $t('Prensa', 'Imprensa'),
            'clients_title' => $t('Clientes e instituciones', 'Clientes e instituições'),
            'social_title' => $t('Proyectos de impacto social', 'Projetos de impacto social'),
            'closing_title' => $t('Contanos qué querés lograr.', 'Conte o que você quer alcançar.'),
        ]);

        $s->put('meeting', [
            'title' => $t('Agendá tu reunión estratégica.', 'Agende sua reunião estratégica.'),
            'intro' => $t(
                'Una hora para entender tu marca, tu espacio y tu objetivo. Después vemos juntos qué tipo de mural es la respuesta.',
                'Uma hora para entender sua marca, seu espaço e seu objetivo. Depois vemos juntos que tipo de mural é a resposta.',
            ),
            'happens_title' => $t('Qué pasa en la reunión', 'O que acontece na reunião'),
            'happens' => self::list([
                ['Entendemos tu marca y tu objetivo comercial.', 'Entendemos sua marca e seu objetivo comercial.'],
                ['Escuchamos tus inquietudes y leemos tu espacio.', 'Escutamos suas dúvidas e lemos o seu espaço.'],
                ['Te llevás un diagnóstico y vemos cómo podemos trabajar juntos.', 'Você sai com um diagnóstico e vemos como podemos trabalhar juntos.'],
            ]),
            'bring_title' => $t('Qué conviene tener a mano', 'O que é bom ter em mãos'),
            'bring' => self::list([
                ['Fotos del espacio', 'Fotos do espaço'],
                ['Medidas aproximadas (alto y ancho)', 'Medidas aproximadas (altura e largura)'],
                ['Qué querés lograr', 'O que você quer alcançar'],
            ]),
            'calendar_title' => $t('Elegí día y horario', 'Escolha dia e horário'),
            'calendar_note' => $t(
                'La reunión tiene un valor simbólico que se informa al agendar y se descuenta del proyecto si avanzamos.',
                'A reunião tem um valor simbólico, informado no agendamento, que é descontado do projeto se seguirmos em frente.',
            ),
            'whatsapp_title' => $t('¿Preferís escribirnos?', 'Prefere escrever para a gente?'),
            'form_title' => $t('Contanos tu proyecto', 'Conte sobre o seu projeto'),
            'form_intro' => $t(
                'Si todavía no querés agendar, dejanos los datos y te contactamos para coordinar.',
                'Se ainda não quiser agendar, deixe seus dados e entramos em contato para combinar.',
            ),
            'confirmation' => $t(
                'Gracias, :name. Recibimos tu consulta y te respondemos en horario de 8 a 18 h.',
                'Obrigado, :name. Recebemos sua mensagem e respondemos das 8h às 18h.',
            ),
        ]);

        $s->put('works', [
            'title' => $t('Obras', 'Obras'),
            'intro' => $t(
                'Murales comerciales, de gran escala, photo points y decorativos en Argentina y Brasil. Cada obra es una historia de marca.',
                'Murais comerciais, de grande escala, photo points e decorativos na Argentina e no Brasil. Cada obra é uma história de marca.',
            ),
            'closing_title' => $t('¿Tu espacio puede ser la próxima?', 'O seu espaço pode ser o próximo?'),
            'case_closing' => $t('¿Querés una obra así?', 'Quer uma obra assim?'),
            'gallery_title' => $t('Galería', 'Galeria'),
            'gallery_intro' => $t(
                'Fotos y videos de obras terminadas y del proceso: boceto, pared y obra.',
                'Fotos e vídeos de obras prontas e do processo: esboço, parede e obra.',
            ),
        ]);

        $s->put('legal', [
            'notfound_title' => $t('Esta pared todavía está en blanco.', 'Esta parede ainda está em branco.'),
            'notfound_text' => $t('La página que buscás no existe o cambió de lugar.', 'A página que você procura não existe ou mudou de lugar.'),
            // Borrador base: revisar con asesoría legal antes de publicar.
            'privacy' => $t(
                '<p><strong>Asylum Murales</strong> (Lucas «Asylum» Bertone, Córdoba, Argentina) es responsable de los datos que nos dejás en este sitio.</p>'
                . '<h2>Qué datos usamos</h2><p>Los que completás en el formulario «Contanos tu proyecto» (nombre, empresa, email, WhatsApp, ciudad y datos de tu espacio) y, si lo aceptás, datos de navegación anónimos para medir visitas.</p>'
                . '<h2>Para qué</h2><p>Solo para responder tu consulta, coordinar la reunión estratégica y, si avanzamos, preparar la propuesta. No vendemos ni cedemos tus datos.</p>'
                . '<h2>Agenda</h2><p>Las reuniones se agendan con Calendly, que procesa los datos según su propia política de privacidad.</p>'
                . '<h2>Tus derechos</h2><p>Podés pedir acceso, corrección o eliminación de tus datos escribiendo a hola@asylummurales.com. Argentina: Ley 25.326 de Protección de Datos Personales. Brasil: Lei Geral de Proteção de Dados (LGPD).</p>',
                '<p>A <strong>Asylum Murales</strong> (Lucas «Asylum» Bertone, Córdoba, Argentina) é responsável pelos dados que você deixa neste site.</p>'
                . '<h2>Quais dados usamos</h2><p>Os que você preenche no formulário «Conte sobre o seu projeto» (nome, empresa, e-mail, WhatsApp, cidade e dados do seu espaço) e, se você aceitar, dados de navegação anônimos para medir visitas.</p>'
                . '<h2>Para quê</h2><p>Somente para responder sua mensagem, combinar a reunião estratégica e, se seguirmos, preparar a proposta. Não vendemos nem cedemos seus dados.</p>'
                . '<h2>Agenda</h2><p>As reuniões são agendadas pelo Calendly, que trata os dados conforme sua própria política de privacidade.</p>'
                . '<h2>Seus direitos</h2><p>Você pode pedir acesso, correção ou exclusão dos seus dados escrevendo para hola@asylummurales.com. Brasil: Lei Geral de Proteção de Dados (LGPD). Argentina: Lei 25.326.</p>',
            ),
        ]);

        $s->put('seo', [
            'indexable' => true,
            'canonical' => $t(
                'Asylum Murales es un estudio de murales dirigido por el artista Lucas «Asylum» Bertone, con base en Córdoba, Argentina, y obras en Argentina y Brasil. Creamos murales comerciales, de gran escala, decorativos y photo points para marcas, comercios y espacios. Trabajamos con una reunión estratégica previa, boceto y presupuesto, producción con materiales profesionales y registro en foto y video.',
                'A Asylum Murales é um estúdio de murais dirigido pelo artista Lucas «Asylum» Bertone, com base em Córdoba, Argentina, e obras na Argentina e no Brasil. Criamos murais comerciais, de grande escala, decorativos e photo points para marcas, comércios e espaços. Trabalhamos com uma reunião estratégica prévia, esboço e orçamento, produção com materiais profissionais e registro em foto e vídeo.',
            ),
            'pages' => [
                'home' => [
                    'title' => $t('Asylum Murales – Estudio de murales para marcas', 'Asylum Murales – Estúdio de murais para marcas'),
                    'description' => $t('Estudio de murales dirigido por Lucas «Asylum» Bertone. Murales comerciales, de gran escala y photo points en Córdoba, Argentina y Brasil.', 'Estúdio de murais dirigido por Lucas «Asylum» Bertone. Murais comerciais, de grande escala e photo points em Córdoba, Argentina e Brasil.'),
                ],
                'brands' => [
                    'title' => $t('Murales para marcas y empresas – Asylum Murales', 'Murais para marcas e empresas – Asylum Murales'),
                    'description' => $t('Murales comerciales, de gran escala, photo points y decorativos. Boceto, materiales profesionales, seguros y registro en foto y video.', 'Murais comerciais, de grande escala, photo points e decorativos. Esboço, materiais profissionais, seguro e registro em foto e vídeo.'),
                ],
                'works' => [
                    'title' => $t('Obras: murales en Córdoba y Brasil – Asylum Murales', 'Obras: murais em Córdoba e no Brasil – Asylum Murales'),
                    'description' => $t('Casos de murales para restaurantes, hoteles, empresas e instituciones en Argentina y Brasil. Mirá el proceso y el resultado.', 'Casos de murais para restaurantes, hotéis, empresas e instituições na Argentina e no Brasil. Veja o processo e o resultado.'),
                ],
                'gallery' => [
                    'title' => $t('Galería de murales – Asylum Murales', 'Galeria de murais – Asylum Murales'),
                    'description' => $t('Fotos y videos de murales para marcas, photo points y obras de gran escala en Argentina y Brasil.', 'Fotos e vídeos de murais para marcas, photo points e obras de grande escala na Argentina e no Brasil.'),
                ],
                'process' => [
                    'title' => $t('Cómo trabajamos – Asylum Murales', 'Como trabalhamos – Asylum Murales'),
                    'description' => $t('De la reunión estratégica a la obra terminada: propuesta, boceto, producción y registro. Así trabaja Asylum.', 'Da reunião estratégica à obra pronta: proposta, esboço, produção e registro. É assim que a Asylum trabalha.'),
                ],
                'about' => [
                    'title' => $t('Lucas «Asylum» Bertone, muralista – Asylum Murales', 'Lucas «Asylum» Bertone, muralista – Asylum Murales'),
                    'description' => $t('Conocé a Lucas: más de 12 años pintando, murales para marcas en Argentina y Brasil, prensa y artistas invitados.', 'Conheça o Lucas: mais de 12 anos pintando, murais para marcas na Argentina e no Brasil, imprensa e artistas convidados.'),
                ],
                'faq' => [
                    'title' => $t('Preguntas frecuentes sobre murales – Asylum Murales', 'Perguntas frequentes sobre murais – Asylum Murales'),
                    'description' => $t('Cuánto tarda, qué materiales usamos, cómo se paga y qué incluye un mural para tu marca.', 'Quanto tempo leva, quais materiais usamos, como se paga e o que inclui um mural para a sua marca.'),
                ],
                'news' => [
                    'title' => $t('Novedades – Asylum Murales', 'Novidades – Asylum Murales'),
                    'description' => $t('Obras nuevas, procesos y consejos para que tu espacio y tu marca se recuerden a través del arte.', 'Obras novas, processos e dicas para que o seu espaço e a sua marca sejam lembrados por meio da arte.'),
                ],
                'meeting' => [
                    'title' => $t('Agendá tu reunión estratégica – Asylum Murales', 'Agende sua reunião estratégica – Asylum Murales'),
                    'description' => $t('Una hora para entender tu marca y tu objetivo. Elegí día y horario o contanos tu proyecto.', 'Uma hora para entender sua marca e seu objetivo. Escolha dia e horário ou conte sobre o seu projeto.'),
                ],
                'privacy' => [
                    'title' => $t('Privacidad – Asylum Murales', 'Privacidade – Asylum Murales'),
                    'description' => $t('Cómo usamos los datos que nos dejás en el sitio.', 'Como usamos os dados que você deixa no site.'),
                ],
            ],
        ]);

        $s->put('ai', [
            'model' => 'gpt-5-mini',
            'extra_instructions' => '',
        ]);
    }
}
