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
    <style>
        .card {
            min-height: 220px;
        }
    </style>
    <title>Inicio</title>
</head>

<body>
    <!--HEADER -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Shows</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" aria-expanded="false">Dropdown</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">home</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                        </ul>
                    </li>
                </ul>

                <form class="d-flex mt-2 mx-2" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>

                <form class="d-flex mt-2">
                    <a class="btn btn-outline-success me-2" type="button">Main button</a>
                    <a class="btn btn-sm btn-outline-secondary" type="button">Smaller button</a>
                </form>

            </div>
        </div>
    </nav>







    <main class="container py-4">
        <!-- Destaques -->
        <h5 class="border-start border-primary border-3 ps-2 mb-3">Destaques</h5>
        <div class="row g-3 mb-5">
            <div class="col-lg-4">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end">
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
                    <div class="card-img-overlay d-flex flex-column justify-content-end">
                        <span class="badge text-bg-primary align-self-start">Críticas</span>
                        <h6 class="card-title mt-2">Um RPG de Mundo Aberto para Chamar de Seu</h6>
                    </div>
                </div>
                <div class="card text-bg-dark flex-fill">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end">
                        <span class="badge text-bg-info align-self-start">Notícias</span>
                        <h6 class="card-title mt-2">Aventura Medieval Expandida</h6>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end">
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
                    <div class="card-img-overlay d-flex flex-column justify-content-end">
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
                    <div class="card-img-overlay d-flex flex-column justify-content-end">
                        <span class="badge text-bg-primary align-self-start">Críticas</span>
                        <h6 class="card-title mt-2">Black Ops 2: Um show Visual e Sonoro</h6>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end">
                        <span class="badge text-bg-primary align-self-start">Críticas</span>
                        <h6 class="card-title mt-2">Sunken: Uma Expedição Perigosa pelo Gelado</h6>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end">
                        <span class="badge text-bg-primary align-self-start">Críticas</span>
                        <h6 class="card-title mt-2">Ghost Recon: Missões Secretas num Mundo em Guerra</h6>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end">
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