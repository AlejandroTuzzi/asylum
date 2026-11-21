<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Client;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\PressItem;
use App\Models\Service;
use App\Models\Work;
use Database\Seeders\Support\Placeholder;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    protected static function t(string $es, string $pt): array
    {
        return ['es' => $es, 'pt' => $pt];
    }

    public function run(): void
    {
        $t = fn ($es, $pt) => self::t($es, $pt);

        /* ───── Servicios (brief 3.1 bloque 4 y 3.4) ───── */
        $services = [
            [
                'key' => 'comerciales',
                'title' => $t('Murales comerciales', 'Murais comerciais'),
                'card_text' => $t('Obras medianas a grandes que conectan tu marca con el público.', 'Obras médias a grandes que conectam sua marca com o público.'),
                'description' => $t(
                    'Murales comerciales y corporativos con simbolismo de marca, pensados para destacar y conectar con el público: locales, oficinas, sucursales y espacios de atención.',
                    'Murais comerciais e corporativos com o simbolismo da marca, pensados para se destacar e se conectar com o público: lojas, escritórios, filiais e espaços de atendimento.',
                ),
                'ideal_for' => $t('Restaurantes, cervecerías, hoteles y pousadas, comercios, shoppings, concesionarias, franquicias y cadenas.', 'Restaurantes, cervejarias, hotéis e pousadas, lojas, shoppings, concessionárias, franquias e redes.'),
                'size' => $t('Mediano a grande', 'Médio a grande'),
                'duration' => $t('5 a 10 días', '5 a 10 dias'),
            ],
            [
                'key' => 'gran-escala',
                'title' => $t('Murales de gran escala', 'Murais de grande escala'),
                'card_text' => $t('De 250 a 500 m² para transformar el entorno.', 'De 250 a 500 m² para transformar o entorno.'),
                'description' => $t(
                    'De 250 a 500 m² que transforman el entorno e integran el arte a la arquitectura, para darle a tu marca un impacto visual con identidad única. Incluye planificación de altura, andamios o grúa y seguros.',
                    'De 250 a 500 m² que transformam o entorno e integram a arte à arquitetura, para dar à sua marca um impacto visual com identidade única. Inclui planejamento de altura, andaimes ou guindaste e seguro.',
                ),
                'ideal_for' => $t('Desarrollos inmobiliarios, constructoras, industrias, bancos, instituciones y municipios.', 'Empreendimentos imobiliários, construtoras, indústrias, bancos, instituições e prefeituras.'),
                'size' => $t('250 a 500 m²', '250 a 500 m²'),
                'duration' => $t('20 a 35 días', '20 a 35 dias'),
            ],
            [
                'key' => 'photo-points',
                'title' => $t('Photo points y murales 3D', 'Photo points e murais 3D'),
                'card_text' => $t('Un gran «cuadro» donde tus clientes posan, comparten y vuelven.', 'Um grande «quadro» onde seus clientes posam, compartilham e voltam.'),
                'description' => $t(
                    'Un gran «cuadro» interactivo donde las personas posan y comparten fotos: publicidad orgánica para tu marca, con tracción en redes. Cuando la idea lo pide, sumamos elementos físicos y juegos de óptica visual para lograr efecto 3D.',
                    'Um grande «quadro» interativo onde as pessoas posam e compartilham fotos: publicidade orgânica para a sua marca, com tração nas redes. Quando a ideia pede, somamos elementos físicos e jogos de ilusão de ótica para criar o efeito 3D.',
                ),
                'ideal_for' => $t('Gastronomía, hoteles, turismo, shoppings y clubes.', 'Gastronomia, hotéis, turismo, shoppings e clubes.'),
                'size' => $t('Pequeño a mediano', 'Pequeno a médio'),
                'duration' => $t('2 a 5 días', '2 a 5 dias'),
            ],
            [
                'key' => 'decorativos',
                'title' => $t('Murales decorativos', 'Murais decorativos'),
                'card_text' => $t('Para casas y oficinas, color y vida para el espacio.', 'Para casas e escritórios, cor e vida para o espaço.'),
                'description' => $t(
                    'Para casas particulares y oficinas: obras de composición más simple, pensadas para armonizar el espacio dándole vida y color.',
                    'Para casas e escritórios: obras de composição mais simples, pensadas para harmonizar o espaço com vida e cor.',
                ),
                'ideal_for' => $t('Casas, habitaciones, oficinas y espacios privados.', 'Casas, quartos, escritórios e espaços privados.'),
                'size' => $t('Pequeño a mediano', 'Pequeno a médio'),
                'duration' => $t('2 a 5 días', '2 a 5 dias'),
                'is_highlighted' => false,
            ],
        ];

        foreach ($services as $i => $data) {
            Service::updateOrCreate(['key' => $data['key']], $data + [
                'sort' => $i + 1,
                'image' => Placeholder::make('services', 30 + $i, 1400, 1800, $data['key']),
            ]);
        }
        $svc = Service::pluck('id', 'key');

        /* ───── Preguntas frecuentes (brief 7.7) ───── */
        $faqs = [
            ['¿Cuánto cuesta un mural?', 'Depende del tamaño, la superficie, la altura y la complejidad. Contanos tu proyecto en el formulario o agendá tu reunión estratégica y te armamos una propuesta a medida.',
                'Quanto custa um mural?', 'Depende do tamanho, da superfície, da altura e da complexidade. Conte sobre o seu projeto no formulário ou agende sua reunião estratégica e montamos uma proposta sob medida.'],
            ['¿Tengo que saber qué mural quiero?', 'No. Empezamos por entender tu marca, tu espacio y tu objetivo, y juntos encontramos qué puede hacer el arte por vos.',
                'Preciso saber qual mural quero?', 'Não. Começamos entendendo sua marca, seu espaço e seu objetivo e, juntos, descobrimos o que a arte pode fazer por você.'],
            ['¿Cuánto tarda?', 'Entre 2 y 10 días para obras pequeñas y medianas, y entre 20 y 35 días para las de gran escala.',
                'Quanto tempo leva?', 'Entre 2 e 10 dias para obras pequenas e médias, e entre 20 e 35 dias para as de grande escala.'],
            ['¿Qué incluye el servicio?', 'Conversación estratégica, planificación y boceto según tu marca y tu lugar, materiales profesionales, andamios o grúa si hace falta, seguros para obras de más de 4 metros y registro en foto y video.',
                'O que o serviço inclui?', 'Conversa estratégica, planejamento e esboço de acordo com sua marca e seu espaço, materiais profissionais, andaimes ou guindaste se necessário, seguro para obras acima de 4 metros e registro em foto e vídeo.'],
            ['¿Qué materiales usan y cuánto dura un mural?', 'Pinturas Sinteplast y Sherwin-Williams. En interiores dura en promedio 10 años; en exteriores, entre 5 y 7, según la superficie y el clima.',
                'Quais materiais vocês usam e quanto dura um mural?', 'Tintas Sinteplast e Sherwin-Williams. Em ambientes internos dura em média 10 anos; em áreas externas, entre 5 e 7, dependendo da superfície e do clima.'],
            ['¿Hacen contrato y facturan?', 'Sí. Firmamos contrato con las empresas y emitimos factura.',
                'Vocês fazem contrato e emitem nota fiscal?', 'Sim. Assinamos contrato com as empresas e emitimos nota fiscal.'],
            ['¿Trabajan fuera de Córdoba?', 'Sí. Tenemos obras en Argentina y en Brasil (Bahía y Santa Catarina) y estamos abiertos a otras provincias y países.',
                'Vocês trabalham fora de Córdoba?', 'Sim. Temos obras na Argentina e no Brasil (Bahia e Santa Catarina) e estamos abertos a outras regiões e países.'],
            ['¿Quién pinta mi mural?', 'Lucas dirige cada obra y está presente en casi todas. Según la escala, suma artistas y profesionales para ganar velocidad sin perder calidad.',
                'Quem pinta o meu mural?', 'Lucas dirige cada obra e está presente em quase todas. Conforme a escala, chama artistas e profissionais para ganhar velocidade sem perder qualidade.'],
            ['¿Hacen murales para casas particulares y oficinas?', 'Sí: son los murales decorativos, de tamaño pequeño a mediano.',
                'Vocês fazem murais para casas e escritórios?', 'Sim: são os murais decorativos, de tamanho pequeno a médio.'],
            ['¿Cómo empiezo?', 'Agendá tu reunión estratégica. Es una hora para entender tu marca y tu objetivo; después te presentamos la propuesta.',
                'Como começo?', 'Agende sua reunião estratégica. É uma hora para entender sua marca e seu objetivo; depois apresentamos a proposta.'],
        ];
        foreach ($faqs as $i => [$qes, $aes, $qpt, $apt]) {
            Faq::updateOrCreate(['sort' => $i + 1], ['question' => $t($qes, $qpt), 'answer' => $t($aes, $apt), 'is_published' => true]);
        }

        /* ───── Prensa (brief 3.6) — titulares y fechas: (CONFIRMAR) ───── */
        $press = [
            ['Expresión Norte', $t('Murales en el hogar y las empresas: la historia de Lucas «Asylum» Bertone', 'Murais em casas e empresas: a história de Lucas «Asylum» Bertone'), 'https://expresionnorte.com.ar/murales-en-el-hogar-y-las-empresas-la-historia-de-lucas-asylum-bertone/', '2023-05-01'],
            ['Circuito Gastronómico', $t('Por qué un restaurante cordobés le rinde homenaje a Peaky Blinders', 'Por que um restaurante de Córdoba homenageia Peaky Blinders'), 'https://circuitogastronomico.com/por-que-un-restaurante-cordobes-le-rinde-homenaje-a-peaky-blinders/', null],
            ['Zona News', $t('La Municipalidad de Piquillín inauguró una nueva pileta en el natatorio municipal', 'A Prefeitura de Piquillín inaugurou uma nova piscina no complexo aquático municipal'), 'https://zonanews.com.ar/la-municipalidad-de-piquillin-inauguro-una-nueva-pileta-en-el-natatorio-municipal/', null],
        ];
        foreach ($press as $i => [$outlet, $title, $url, $date]) {
            PressItem::updateOrCreate(['outlet' => $outlet], ['title' => $title, 'url' => $url, 'published_on' => $date, 'sort' => $i + 1]);
        }

        /* ───── Clientes (brief 3.6) ───── */
        $clients = [
            ['Alianza Francesa de Córdoba', 'institution', true],
            ['BioCórdoba', 'institution', true],
            ['La Quinta', 'institution', true],
            ['Municipalidad de Piquillín', 'institution', true],
            ['Don Bosco', 'social', false],
            ['Refugio Cintia Guadalupe', 'social', false],
            ['Outlet Alvear', 'brand', true],
            ['Duque Hostel', 'brand', false],
            ['El Tazón', 'brand', false],
            ['Backerhaus', 'brand', true],
            ['Bester Koch', 'brand', false],
            ['Don Parrillero', 'brand', true],
            ['Kombi Hostel', 'brand', false],
            ['Rodar', 'brand', false],
            ['Sapiencia', 'brand', false],
        ];
        foreach ($clients as $i => [$name, $kind, $strip]) {
            Client::updateOrCreate(['name' => $name], ['kind' => $kind, 'in_trust_strip' => $strip, 'sort' => $i + 1]);
        }

        /*
         * ───── Obras ─────
         * El brief indica que la planilla de las 10 obras (bloque 5) está vacía (LUCAS).
         * Se cargan casos de muestra SIN cifras inventadas y sin permiso marcado,
         * para ver el diseño. Lucas tiene que completarlos o reemplazarlos.
         */
        $works = [
            [
                'slug' => 'cancha-de-basquet-nueva-cordoba',
                'title' => $t('De estacionamiento a cancha de básquet', 'De estacionamento a quadra de basquete'),
                'subtitle' => $t('Un mural de gran escala que convirtió un antiguo estacionamiento de Nueva Córdoba en un espacio deportivo con identidad propia.', 'Um mural de grande escala que transformou um antigo estacionamento de Nueva Córdoba em um espaço esportivo com identidade própria.'),
                'client' => null, 'city' => 'Nueva Córdoba, Córdoba', 'country' => 'Argentina', 'service' => 'gran-escala', 'segment' => 'grande',
                'challenge' => $t('Convertir un espacio de gran superficie, un antiguo estacionamiento, en una cancha de básquet.', 'Transformar um espaço de grande superfície, um antigo estacionamento, em uma quadra de basquete.'),
                'idea' => $t('Darle identidad visual con jugadores, jugadoras y figuras que la comunidad reconoce.', 'Dar identidade visual com jogadores, jogadoras e figuras que a comunidade reconhece.'),
                'process' => $t('Planificación, diseño, preparación y ejecución.', 'Planejamento, criação, preparação e execução.'),
                'result' => $t('Un espacio deportivo con identidad visual propia.', 'Um espaço esportivo com identidade visual própria.'),
                'featured' => true,
            ],
            [
                'slug' => 'homenaje-peaky-blinders-restaurante',
                'title' => $t('Homenaje a Peaky Blinders', 'Homenagem a Peaky Blinders'),
                'subtitle' => $t('Un mural comercial para un restaurante cordobés que convirtió su salón en un lugar para fotografiar y compartir.', 'Um mural comercial para um restaurante de Córdoba que transformou o salão em um lugar para fotografar e compartilhar.'),
                'client' => null, 'city' => 'Córdoba', 'country' => 'Argentina', 'service' => 'comerciales', 'segment' => 'pyme',
                'challenge' => $t('El restaurante buscaba una identidad que lo distinga y que sus clientes quieran compartir.', 'O restaurante buscava uma identidade que o diferenciasse e que seus clientes quisessem compartilhar.'),
                'idea' => $t('Un homenaje a la serie que conecta con el concepto del lugar.', 'Uma homenagem à série que se conecta com o conceito do lugar.'),
                'featured' => true,
            ],
            [
                'slug' => 'municipalidad-de-piquillin',
                'title' => $t('Natatorio municipal de Piquillín', 'Complexo aquático municipal de Piquillín'),
                'subtitle' => $t('Una obra para un espacio público de la comunidad.', 'Uma obra para um espaço público da comunidade.'),
                'client' => 'Municipalidad de Piquillín', 'city' => 'Piquillín, Córdoba', 'country' => 'Argentina', 'service' => 'gran-escala', 'segment' => 'institucion',
                'featured' => true,
            ],
            [
                'slug' => 'outlet-alvear',
                'title' => $t('Mural para Outlet Alvear', 'Mural para Outlet Alvear'),
                'client' => 'Outlet Alvear', 'city' => 'Córdoba', 'country' => 'Argentina', 'service' => 'comerciales', 'segment' => 'pyme',
                'featured' => true,
            ],
            [
                'slug' => 'photo-point-don-parrillero',
                'title' => $t('Photo point para Don Parrillero', 'Photo point para Don Parrillero'),
                'client' => 'Don Parrillero', 'city' => 'Córdoba', 'country' => 'Argentina', 'service' => 'photo-points', 'segment' => 'pyme',
                'featured' => true,
            ],
            [
                'slug' => 'obra-en-santa-catarina',
                'title' => $t('Obra en Santa Catarina', 'Obra em Santa Catarina'),
                'client' => null, 'city' => 'Santa Catarina', 'country' => 'Brasil', 'service' => 'comerciales', 'segment' => 'grande',
                'featured' => true,
            ],
        ];

        foreach ($works as $i => $w) {
            $process = collect(range(1, 3))->map(fn ($n) => [
                'image' => Placeholder::make('works', 200 + $i * 10 + $n, 1600, 1200, $w['slug'] . '-proceso'),
                'caption' => [['es' => 'Boceto', 'pt' => 'Esboço'], ['es' => 'Pared', 'pt' => 'Parede'], ['es' => 'Obra', 'pt' => 'Obra']][$n - 1],
            ])->all();

            Work::updateOrCreate(['slug' => $w['slug']], [
                'title' => $w['title'],
                'subtitle' => $w['subtitle'] ?? null,
                'client' => $w['client'],
                'city' => $w['city'],
                'country' => $w['country'],
                'service_id' => $svc[$w['service']] ?? null,
                'segment' => $w['segment'],
                'challenge' => $w['challenge'] ?? null,
                'idea' => $w['idea'] ?? null,
                'process' => $w['process'] ?? null,
                'result' => $w['result'] ?? null,
                'cover_image' => Placeholder::make('works', 300 + $i, 2000, 1500, $w['slug']),
                'process_images' => $process,
                'materials' => $t('Sinteplast / Sherwin-Williams', 'Sinteplast / Sherwin-Williams'),
                'credits' => [['name' => 'Lucas «Asylum» Bertone', 'handle' => 'asylum.murales']],
                'is_featured' => $w['featured'],
                'is_published' => true,
                'client_permission' => false,
                'sort' => $i + 1,
            ]);
        }

        /* ───── Galería de muestra (horizontales y verticales) ───── */
        if (GalleryItem::count() === 0) {
            $workIds = Work::orderBy('sort')->pluck('id')->all();
            foreach (range(1, 9) as $n) {
                $vertical = in_array($n, [2, 5, 9], true);
                GalleryItem::create([
                    'type' => 'image',
                    'image' => Placeholder::make('gallery', 400 + $n, $vertical ? 1080 : 1800, $vertical ? 1620 : 1200, 'galeria'),
                    'orientation' => $vertical ? 'vertical' : 'horizontal',
                    'work_id' => $workIds[$n % count($workIds)] ?? null,
                    'service_id' => Work::find($workIds[$n % count($workIds)] ?? 0)?->service_id,
                    'caption' => $t('Mural de Asylum Murales', 'Mural da Asylum Murales'),
                    'sort' => $n,
                ]);
            }
        }

        /* ───── Novedades de ejemplo (solo con información del brief) ───── */
        Article::updateOrCreate(['slug->es' => 'como-trabajamos-de-la-reunion-a-la-obra'], [
            'title' => $t('Murales para empresas: cómo pasamos de la reunión estratégica a la obra terminada', 'Murais para empresas: como passamos da reunião estratégica à obra pronta'),
            'slug' => $t('como-trabajamos-de-la-reunion-a-la-obra', 'como-trabalhamos-da-reuniao-a-obra'),
            'excerpt' => $t('No necesitás saber qué mural querés. Te contamos los cuatro pasos con los que trabajamos cada obra para marcas y espacios.', 'Você não precisa saber qual mural quer. Contamos os quatro passos com que trabalhamos cada obra para marcas e espaços.'),
            'body' => $t(
                '<p>Muchas marcas llegan con una intuición: su espacio podría decir más. Por eso, cuando hablamos de <strong>murales para empresas</strong>, no empezamos por el boceto sino por entender tu marca, tu espacio y tu objetivo.</p>'
                . '<h2>1. Reunión estratégica: entender antes de pintar</h2><p>Es una hora, presencial en Córdoba o por videollamada. Escuchamos tus inquietudes, leemos el lugar y te llevás un diagnóstico.</p>'
                . '<h2>2. Propuesta: boceto, presupuesto y condiciones</h2><p>Vemos las paredes y las medidas y te presentamos el boceto, el presupuesto y los términos para ejecutar todo.</p>'
                . '<h2>3. Producción de murales para empresas con materiales profesionales</h2><p>Trabajamos con pinturas Sinteplast y Sherwin-Williams, andamios o grúa según la obra y seguros para trabajos de más de 4 metros. Lucas dirige cada obra.</p>'
                . '<h2>4. Entrega y contenido</h2><p>Entregamos el espacio transformado con registro en foto y video, para que tu marca y la nuestra ganen visibilidad.</p>'
                . '<p>¿Querés saber qué puede hacer el arte por tu espacio? <a href="/reunion-estrategica">Agendá tu reunión estratégica</a>.</p>',
                '<p>Muitas marcas chegam com uma intuição: seu espaço poderia dizer mais. Por isso, quando falamos de <strong>murais para empresas</strong>, não começamos pelo esboço, e sim entendendo sua marca, seu espaço e seu objetivo.</p>'
                . '<h2>1. Reunião estratégica: entender antes de pintar</h2><p>É uma hora, presencial em Córdoba ou por videochamada. Escutamos suas dúvidas, lemos o lugar e você sai com um diagnóstico.</p>'
                . '<h2>2. Proposta: esboço, orçamento e condições</h2><p>Vemos as paredes e as medidas e apresentamos o esboço, o orçamento e os termos para executar tudo.</p>'
                . '<h2>3. Produção de murais para empresas com materiais profissionais</h2><p>Trabalhamos com tintas Sinteplast e Sherwin-Williams, andaimes ou guindaste conforme a obra e seguro para trabalhos acima de 4 metros. Lucas dirige cada obra.</p>'
                . '<h2>4. Entrega e conteúdo</h2><p>Entregamos o espaço transformado com registro em foto e vídeo, para que a sua marca e a nossa ganhem visibilidade.</p>'
                . '<p>Quer saber o que a arte pode fazer pelo seu espaço? <a href="/pt/reuniao-estrategica">Agende sua reunião estratégica</a>.</p>',
            ),
            'focus_keyword' => 'murales para empresas',
            'keywords' => ['murales para empresas', 'murales en córdoba', 'mural para marcas', 'reunión estratégica', 'muralista córdoba'],
            'hashtags' => ['murales', 'muralescordoba', 'arteurbano', 'muralismo', 'cordobaargentina', 'photopoint', 'asylummurales'],
            'meta_title' => $t('Murales para empresas: de la reunión a la obra', 'Murais para empresas: da reunião à obra'),
            'meta_description' => $t('Cómo trabajamos los murales para empresas en Córdoba y Brasil: reunión estratégica, propuesta, producción profesional y registro en foto y video.', 'Como trabalhamos os murais para empresas em Córdoba e no Brasil: reunião estratégica, proposta, produção profissional e registro em foto e vídeo.'),
            'cover_image' => Placeholder::make('articles', 501, 2000, 1250, 'como-trabajamos'),
            'status' => 'published',
            'published_at' => now()->subDays(3),
        ]);

        Article::updateOrCreate(['slug->es' => 'que-es-un-photo-point'], [
            'title' => $t('Qué es un photo point y por qué hace que tu marca circule en redes', 'O que é um photo point e por que ele faz sua marca circular nas redes'),
            'slug' => $t('que-es-un-photo-point', 'o-que-e-um-photo-point'),
            'excerpt' => $t('Un gran «cuadro» donde tus clientes posan, comparten y vuelven: publicidad orgánica para tu marca.', 'Um grande «quadro» onde seus clientes posam, compartilham e voltam: publicidade orgânica para a sua marca.'),
            'body' => $t(
                '<p>Un <strong>photo point</strong> es un mural pensado para que las personas se saquen fotos con él. Funciona como un gran «cuadro» interactivo: tus clientes posan, publican y tu marca circula en redes.</p>'
                . '<h2>Por qué un photo point funciona para tu marca</h2><p>Cada foto que alguien comparte es publicidad orgánica: tu espacio aparece en redes con la mirada de tus propios clientes.</p>'
                . '<h2>Photo points y murales 3D</h2><p>Cuando la idea lo pide, sumamos elementos físicos y juegos de óptica visual para lograr efecto 3D.</p>'
                . '<h2>Para quién es</h2><ul><li>Gastronomía</li><li>Hoteles y turismo</li><li>Shoppings</li><li>Clubes</li></ul>'
                . '<p>Son obras de tamaño pequeño a mediano y llevan, en promedio, de 2 a 5 días. <a href="/murales-para-marcas#photo-points">Conocé el servicio</a> o <a href="/reunion-estrategica">agendá tu reunión estratégica</a>.</p>',
                '<p>Um <strong>photo point</strong> é um mural pensado para que as pessoas tirem fotos com ele. Funciona como um grande «quadro» interativo: seus clientes posam, publicam e sua marca circula nas redes.</p>'
                . '<h2>Por que um photo point funciona para a sua marca</h2><p>Cada foto que alguém compartilha é publicidade orgânica: o seu espaço aparece nas redes pelo olhar dos seus próprios clientes.</p>'
                . '<h2>Photo points e murais 3D</h2><p>Quando a ideia pede, somamos elementos físicos e jogos de ilusão de ótica para criar o efeito 3D.</p>'
                . '<h2>Para quem é</h2><ul><li>Gastronomia</li><li>Hotéis e turismo</li><li>Shoppings</li><li>Clubes</li></ul>'
                . '<p>São obras de tamanho pequeno a médio e levam, em média, de 2 a 5 dias. <a href="/pt/murais-para-marcas#photo-points">Conheça o serviço</a> ou <a href="/pt/reuniao-estrategica">agende sua reunião estratégica</a>.</p>',
            ),
            'focus_keyword' => 'photo point',
            'keywords' => ['photo point', 'mural 3d', 'mural para restaurante', 'mural instagrameable', 'publicidad orgánica'],
            'hashtags' => ['photopoint', 'mural3d', 'muralesparamarcas', 'restaurantescordoba', 'arteurbano', 'asylummurales'],
            'meta_title' => $t('Qué es un photo point y por qué funciona', 'O que é um photo point e por que funciona'),
            'meta_description' => $t('Un photo point es un mural donde tus clientes posan y comparten: publicidad orgánica para tu marca. Te contamos para quién es y cuánto tarda.', 'Um photo point é um mural onde seus clientes posam e compartilham: publicidade orgânica para a sua marca. Veja para quem é e quanto tempo leva.'),
            'cover_image' => Placeholder::make('articles', 502, 2000, 1250, 'photo-point'),
            'status' => 'published',
            'published_at' => now()->subDays(10),
        ]);
    }
}
