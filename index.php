
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
        integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq"
        crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style/footer.css">
    <link rel="stylesheet" href="style/style.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .card {
            min-height: 220px;
        }
    </style>
    <title>Inicio</title>
</head>

<body>
    
<?php include_once "componentes/header.php"?>







    <main class="container py-4 dark">
        <!-- Destaques -->
        <h5 class="border-start border-primary border-3 ps-2 mb-3">Destaques</h5>
        <div class="row g-3 mb-5">
            <div class="col-lg-4">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end cardinho">
                        <span class="badge text-bg-danger align-self-start">Artigos</span>
                        <h5 class="card-title mt-2">A Arte Conceitual dos Jogos</h5>
                        <small>Anita Gonçalves</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 d-flex flex-column gap-3">
                <div class="card text-bg-dark flex-fill">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end cardinho">
                        <span class="badge text-bg-primary align-self-start">Críticas</span>
                        <h6 class="card-title mt-2">Um RPG de Mundo Aberto para Chamar de Seu</h6>
                    </div>
                </div>
                <div class="card text-bg-dark flex-fill">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end cardinho">
                        <span class="badge text-bg-info align-self-start">Notícias</span>
                        <h6 class="card-title mt-2">Aventura Medieval Expandida</h6>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end cardinho">
                        <span class="badge text-bg-secondary align-self-start">Guias</span>
                        <h5 class="card-title mt-2">Truques Avançados: Leve Seu Jogo para o Próximo Nível</h5>
                        <small>Anita Gonçalves</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guias em alta -->
        <h5 class="border-start border-primary border-3 ps-2 mb-3">Guias em alta</h5>
        <div class="row g-3 mb-5">
            <div class="col-lg-7">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end cardinho">
                        <span class="badge text-bg-secondary align-self-start">Guias</span>
                        <h5 class="card-title mt-2">Construindo um Império em Elysian Rift</h5>
                        <small>Alves Jacob</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action d-flex gap-3 bg-transparent">
                        <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif" width="90"
                            height="66" class="object-fit-cover rounded" alt="">
                        <span>Mais do que um Jogo: Uma Comunidade Apaixonada</span>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action d-flex gap-3 bg-transparent">
                        <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif" width="90"
                            height="66" class="object-fit-cover rounded" alt="">
                        <span>Sobrevivência nas Ruas Neoniana</span>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action d-flex gap-3 bg-transparent">
                        <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif" width="90"
                            height="66" class="object-fit-cover rounded" alt="">
                        <span>Flux - Guia para Jogadores em Grupo</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Visões críticas -->
        <h5 class="border-start border-primary border-3 ps-2 mb-3">Visões críticas</h5>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end cardinho">
                        <span class="badge text-bg-primary align-self-start">Críticas</span>
                        <h6 class="card-title mt-2">Black Ops 2: Um show Visual e Sonoro</h6>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end cardinho">
                        <span class="badge text-bg-primary align-self-start">Críticas</span>
                        <h6 class="card-title mt-2">Sunken: Uma Expedição Perigosa pelo Gelado</h6>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end cardinho">
                        <span class="badge text-bg-primary align-self-start">Críticas</span>
                        <h6 class="card-title mt-2">Ghost Recon: Missões Secretas num Mundo em Guerra</h6>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end cardinho">
                        <span class="badge text-bg-primary align-self-start">Críticas</span>
                        <h6 class="card-title mt-2">The Eldoria Grimoire: Domine os Terrenos Mais Desafiadores</h6>
                    </div>
                </div>
            </div>
        </div>

    </main>






<?php include_once "componentes/footer.php"?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
