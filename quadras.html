<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorar Quadras - MAP 4 PLAY</title>
    <link rel="icon" href="imagens/fevicon.png" type="image/png">
    
    <!-- Tailwind CSS & Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        brand: {
                            orange: '#f6815e',
                            orangeHover: '#e06844',
                            navy: '#0B192C',
                            slate: '#1E293B'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        #map { height: calc(100vh - 148px); min-height: 500px; z-index: 1; }
        .custom-pin {
            display: flex; align-items: center; justify-content: center;
            width: 36px; height: 36px; border-radius: 50% 50% 50% 0;
            background: #f6815e; transform: rotate(-45deg);
            border: 3px solid #ffffff; box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        .custom-pin i { transform: rotate(45deg); color: white; font-size: 14px; }
        .leaflet-popup-content-wrapper { border-radius: 12px; padding: 0; overflow: hidden; }
        .leaflet-popup-content { margin: 0; width: 260px !important; }
    </style>
</head>
<body class="bg-slate-50 text-brand-navy flex flex-col min-h-screen">

    <!-- NAVBAR -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="index.html" class="flex items-center gap-2">
                <img src="imagens/LOGO_BUSSOLA.png" alt="MAP 4 PLAY" class="h-10 w-auto">
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="index.html" class="text-slate-600 hover:text-brand-orange transition">Início</a>
                <a href="about.html" class="text-slate-600 hover:text-brand-orange transition">Sobre</a>
                <a href="services_pg.php" class="text-brand-orange font-semibold">Quadras</a>
                <a href="client.html" class="text-slate-600 hover:text-brand-orange transition">Avaliações</a>
                <a href="duvidas.html" class="text-slate-600 hover:text-brand-orange transition">Dúvidas</a>
                <a href="contact.html" class="text-slate-600 hover:text-brand-orange transition">Contato</a>
            </nav>
            <a href="adicionar_quadra.html" class="bg-brand-orange hover:bg-brand-orangeHover text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm transition flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> <span class="hidden sm:inline">Cadastrar Quadra</span>
            </a>
        </div>
    </header>

    <!-- BARRA DE FILTROS -->
    <div class="bg-white border-b border-slate-200 py-3 px-4 shadow-sm z-40">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" id="filtroBusca" placeholder="Buscar por nome, parque ou bairro..." 
                    class="w-full pl-9 pr-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-brand-orange">
            </div>

            <select id="filtroZona" class="text-sm border border-slate-200 rounded-lg px-3 py-2 bg-white focus:outline-none focus:border-brand-orange">
                <option value="">Todas as Zonas</option>
                <option value="Zona Sul">Zona Sul</option>
                <option value="Zona Oeste">Zona Oeste</option>
                <option value="Zona Leste">Zona Leste</option>
                <option value="Zona Norte">Zona Norte</option>
                <option value="Centro">Centro</option>
            </select>

            <select id="filtroEsporte" class="text-sm border border-slate-200 rounded-lg px-3 py-2 bg-white focus:outline-none focus:border-brand-orange">
                <option value="">Todos os Esportes</option>
                <option value="Basquete">Basquete</option>
                <option value="Futebol">Futebol</option>
                <option value="Futsal">Futsal</option>
                <option value="Vôlei">Vôlei</option>
                <option value="Tênis">Tênis</option>
                <option value="Poliesportiva">Poliesportiva</option>
            </select>

            <label class="inline-flex items-center gap-2 text-sm text-slate-700 bg-slate-100 px-3 py-2 rounded-lg cursor-pointer hover:bg-slate-200 transition">
                <input type="checkbox" id="filtroPcd" class="accent-brand-orange rounded">
                <i class="fa-solid fa-wheelchair text-blue-600"></i> Acessível PcD
            </label>

            <label class="inline-flex items-center gap-2 text-sm text-slate-700 bg-slate-100 px-3 py-2 rounded-lg cursor-pointer hover:bg-slate-200 transition">
                <input type="checkbox" id="filtroLuz" class="accent-brand-orange rounded">
                <i class="fa-solid fa-lightbulb text-amber-500"></i> Iluminação
            </label>

            <button onclick="localizarUsuario()" class="text-sm bg-brand-navy hover:bg-brand-slate text-white px-3.5 py-2 rounded-lg font-medium transition flex items-center gap-2">
                <i class="fa-solid fa-location-crosshairs text-brand-orange"></i> Perto de mim
            </button>
        </div>
    </div>

    <!-- ÁREA PRINCIPAL: LISTA + MAPA -->
    <div class="flex-1 grid grid-cols-1 lg:grid-cols-12">
        <!-- Lista Lateral -->
        <aside class="lg:col-span-4 xl:col-span-3 bg-white border-r border-slate-200 overflow-y-auto p-4 space-y-3" style="max-height: calc(100vh - 148px);">
            <div class="flex items-center justify-between text-xs text-slate-500 pb-2 border-b border-slate-100">
                <span id="contadorQuadras">Carregando quadras...</span>
                <button onclick="limparFiltros()" class="text-brand-orange hover:underline font-medium">Limpar filtros</button>
            </div>
            <div id="listaQuadras" class="space-y-3"></div>
        </aside>

        <!-- Mapa Interativo -->
        <main class="lg:col-span-8 xl:col-span-9 relative">
            <div id="map"></div>
        </main>
    </div>

    <script>
        // Inicializa o Mapa centrado em São Paulo
        const map = L.map('map').setView([-23.5614, -46.6559], 12);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap &copy; CARTO',
            maxZoom: 19
        }).addTo(map);

        let todasQuadras = [];
        let markersLayer = L.layerGroup().addTo(map);
        let markersMap = {};

        const iconesEsporte = {
            'Basquete': 'fa-basketball',
            'Futebol': 'fa-futbol',
            'Futsal': 'fa-futbol',
            'Vôlei': 'fa-volleyball',
            'Tênis': 'fa-table-tennis-paddle-ball',
            'Poliesportiva': 'fa-medal'
        };

        function criarIcone(esporte) {
            const icone = iconesEsporte[esporte] || 'fa-location-dot';
            return L.divIcon({
                className: 'bg-transparent',
                html: `<div class="custom-pin"><i class="fa-solid ${icone}"></i></div>`,
                iconSize: [36, 36],
                iconAnchor: [18, 36],
                popupAnchor: [0, -34]
            });
        }

        // Busca quadras da API PostgreSQL
        async function carregarQuadras(url = 'api_quadras_pg.php?limite=50') {
            try {
                const res = await fetch(url);
                const data = await res.json();
                if (data.sucesso && data.quadras.length > 0) {
                    todasQuadras = data.quadras;
                } else {
                    usarDadosExemplo();
                }
            } catch (e) {
                usarDadosExemplo();
            }
            aplicarFiltros();
        }

        function usarDadosExemplo() {
            todasQuadras = [
                { id: 1, nome_quadra: 'Quadras Parque Ibirapuera', tipo_esporte: 'Basquete', zona: 'Zona Sul', bairro: 'Vila Mariana', endereco: 'Av. Pedro Álvares Cabral, s/n', latitude: -23.5874, longitude: -46.6576, acessivel: true, tem_iluminacao: true, tem_vestiario: true },
                { id: 2, nome_quadra: 'Complexo Parque Villa-Lobos', tipo_esporte: 'Poliesportiva', zona: 'Zona Oeste', bairro: 'Alto de Pinheiros', endereco: 'Av. Prof. Fonseca Rodrigues, 2001', latitude: -23.5469, longitude: -46.7235, acessivel: true, tem_iluminacao: false, tem_vestiario: true },
                { id: 3, nome_quadra: 'Quadra Parque CERET', tipo_esporte: 'Vôlei', zona: 'Zona Leste', bairro: 'Jardim Anália Franco', endereco: 'Rua Canuto Abreu, s/n', latitude: -23.5567, longitude: -46.5594, acessivel: true, tem_iluminacao: true, tem_vestiario: true },
                { id: 4, nome_quadra: 'Arena Parque da Juventude', tipo_esporte: 'Futsal', zona: 'Zona Norte', bairro: 'Santana', endereco: 'Av. Cruzeiro do Sul, 2630', latitude: -23.5082, longitude: -46.6219, acessivel: true, tem_iluminacao: true, tem_vestiario: false }
            ];
        }

        function aplicarFiltros() {
            const busca = document.getElementById('filtroBusca').value.toLowerCase();
            const zona = document.getElementById('filtroZona').value;
            const esporte = document.getElementById('filtroEsporte').value;
            const pcd = document.getElementById('filtroPcd').checked;
            const luz = document.getElementById('filtroLuz').checked;

            const filtradas = todasQuadras.filter(q => {
                const matchBusca = !busca || 
                    q.nome_quadra.toLowerCase().includes(busca) || 
                    (q.bairro && q.bairro.toLowerCase().includes(busca)) ||
                    (q.endereco && q.endereco.toLowerCase().includes(busca));
                const matchZona = !zona || q.zona === zona;
                const matchEsporte = !esporte || q.tipo_esporte === esporte;
                const matchPcd = !pcd || q.acessivel;
                const matchLuz = !luz || q.tem_iluminacao;
                return matchBusca && matchZona && matchEsporte && matchPcd && matchLuz;
            });

            renderizarMapaELista(filtradas);
        }

        function renderizarMapaELista(quadras) {
            markersLayer.clearLayers();
            markersMap = {};
            const listaEl = document.getElementById('listaQuadras');
            listaEl.innerHTML = '';
            document.getElementById('contadorQuadras').textContent = `${quadras.length} quadra(s) encontrada(s)`;

            if (quadras.length === 0) {
                listaEl.innerHTML = `<div class="text-center py-8 text-slate-400 text-sm">Nenhuma quadra corresponde aos filtros selecionados.</div>`;
                return;
            }

            quadras.forEach(q => {
                const lat = parseFloat(q.latitude);
                const lng = parseFloat(q.longitude);

                // Cria Marcador
                const marker = L.marker([lat, lng], { icon: criarIcone(q.tipo_esporte) }).addTo(markersLayer);
                const popupHTML = `
                    <div class="p-3.5 font-sans">
                        <span class="inline-block bg-orange-100 text-brand-orange text-[11px] font-bold px-2 py-0.5 rounded-full mb-1">${q.tipo_esporte}</span>
                        <h3 class="font-bold text-sm text-brand-navy leading-snug">${q.nome_quadra}</h3>
                        <p class="text-xs text-slate-500 mt-1"><i class="fa-solid fa-location-dot text-brand-orange mr-1"></i>${q.endereco}</p>
                        <div class="flex flex-wrap gap-1.5 mt-2.5">
                            ${q.acessivel ? '<span class="text-[11px] bg-blue-50 text-blue-700 px-2 py-0.5 rounded font-medium"><i class="fa-solid fa-wheelchair mr-1"></i>PcD</span>' : ''}
                            ${q.tem_iluminacao ? '<span class="text-[11px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded font-medium"><i class="fa-solid fa-lightbulb mr-1"></i>Luz</span>' : ''}
                            ${q.tem_vestiario ? '<span class="text-[11px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded font-medium"><i class="fa-solid fa-shirt mr-1"></i>Vestiário</span>' : ''}
                        </div>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}" target="_blank" 
                           class="mt-3 block text-center bg-brand-navy hover:bg-brand-slate text-white text-xs font-semibold py-2 rounded-lg transition">
                           <i class="fa-solid fa-diamond-turn-right mr-1"></i> Traçar Rota
                        </a>
                    </div>
                `;
                marker.bindPopup(popupHTML);
                markersMap[q.id] = marker;

                // Cria Card na Lista Lateral
                const card = document.createElement('div');
                card.className = 'p-3.5 rounded-xl border border-slate-200 hover:border-brand-orange bg-slate-50/50 hover:bg-white cursor-pointer transition shadow-sm';
                card.innerHTML = `
                    <div class="flex justify-between items-start gap-2">
                        <span class="text-[11px] font-semibold text-brand-orange bg-orange-50 px-2 py-0.5 rounded">${q.tipo_esporte}</span>
                        <span class="text-[11px] text-slate-400">${q.zona || ''}</span>
                    </div>
                    <h4 class="font-semibold text-sm text-brand-navy mt-1.5">${q.nome_quadra}</h4>
                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">${q.bairro ? q.bairro + ' • ' : ''}${q.endereco}</p>
                    <div class="flex items-center gap-2 mt-2.5 text-xs text-slate-500">
                        ${q.acessivel ? '<span title="Acessível PcD" class="text-blue-600"><i class="fa-solid fa-wheelchair"></i></span>' : ''}
                        ${q.tem_iluminacao ? '<span title="Iluminação Noturna" class="text-amber-500"><i class="fa-solid fa-lightbulb"></i></span>' : ''}
                        ${q.tem_vestiario ? '<span title="Vestiário" class="text-emerald-600"><i class="fa-solid fa-shirt"></i></span>' : ''}
                        ${q.distancia_metros ? `<span class="ml-auto font-semibold text-brand-navy">${(q.distancia_metros / 1000).toFixed(1)} km</span>` : ''}
                    </div>
                `;
                card.onclick = () => {
                    map.flyTo([lat, lng], 16, { duration: 1.2 });
                    marker.openPopup();
                };
                listaEl.appendChild(card);
            });
        }

        function localizarUsuario() {
            if (!navigator.geolocation) {
                alert('Seu navegador não suporta geolocalização.');
                return;
            }
            navigator.geolocation.getCurrentPosition(pos => {
                const { latitude, longitude } = pos.coords;
                map.flyTo([latitude, longitude], 14);
                L.circleMarker([latitude, longitude], {
                    radius: 8, fillColor: '#2563EB', color: '#fff', weight: 3, fillOpacity: 1
                }).addTo(map).bindPopup('Você está aqui').openPopup();

                carregarQuadras(`api_quadras_pg.php?lat=${latitude}&lng=${longitude}&raio=10000&limite=20`);
            }, () => {
                alert('Não foi possível obter sua localização. Verifique as permissões do navegador.');
            });
        }

        function limparFiltros() {
            document.getElementById('filtroBusca').value = '';
            document.getElementById('filtroZona').value = '';
            document.getElementById('filtroEsporte').value = '';
            document.getElementById('filtroPcd').checked = false;
            document.getElementById('filtroLuz').checked = false;
            aplicarFiltros();
        }

        ['filtroBusca', 'filtroZona', 'filtroEsporte'].forEach(id => {
            document.getElementById(id).addEventListener('input', aplicarFiltros);
        });
        ['filtroPcd', 'filtroLuz'].forEach(id => {
            document.getElementById(id).addEventListener('change', aplicarFiltros);
        });

        carregarQuadras();
    </script>
</body>
</html>