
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
        .news-page {
            min-height: 220px;
        }
        .card {
            overflow: hidden;
        }
        .card img {
            object-fit: cover;
        }
        @media (max-width: 576px) {
            .card-title {
                font-size: 0.9rem;
            }
        }
    </style>
    <title>Notícias</title>
</head>

<body>
    <?php include_once "componentes/header.php"?>

    <main class="container py-4 dark">

        <h4 class="border-start border-primary border-3 ps-2 mb-2">🎮 Notícias de Games</h4>
        <p class="text-secondary mb-4">Fique por dentro de tudo o que acontece no mundo dos games.</p>

        <div class="row g-3 mb-5">

            <div class="col-lg-7">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img h-100 object-fit-cover" alt="">
                    <div class="card-img-overlay d-flex flex-column justify-content-end cardinho">
                        <span class="badge text-bg-primary align-self-start">Notícia</span>
                        <h5 class="card-title mt-2">A indústria dos games está passando por uma nova revolução</h5>
                        <small>Anita Gonçalves</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-flex flex-column gap-3">

                <div class="card text-bg-dark flex-fill">
                    <div class="row g-0 h-100">
                        <div class="col-4">
                            <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                                class="img-fluid h-100 object-fit-cover" alt="">
                        </div>
                        <div class="col-8">
                            <div class="card-body">
                                <span class="badge text-bg-primary">Notícia</span>
                                <h6 class="card-title mt-2">Novidades prometem transformar o mercado gamer</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card text-bg-dark flex-fill">
                    <div class="row g-0 h-100">
                        <div class="col-4">
                            <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                                class="img-fluid h-100 object-fit-cover" alt="">
                        </div>
                        <div class="col-8">
                            <div class="card-body">
                                <span class="badge text-bg-primary">Notícia</span>
                                <h6 class="card-title mt-2">Grandes empresas anunciam novos projetos</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card text-bg-dark flex-fill">
                    <div class="row g-0 h-100">
                        <div class="col-4">
                            <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                                class="img-fluid h-100 object-fit-cover" alt="">
                        </div>
                        <div class="col-8">
                            <div class="card-body">
                                <span class="badge text-bg-primary">Notícia</span>
                                <h6 class="card-title mt-2">Os jogos mais aguardados pelos jogadores</h6>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <h4 class="border-start border-primary border-3 ps-2 mb-3">Mais Notícias</h4>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 mb-5">

            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img-top" alt="">
                    <div class="card-body">
                        <span class="badge text-bg-primary">Notícia</span>
                        <h6 class="card-title mt-2">Novos jogos chegam ao mercado neste mês</h6>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img-top" alt="">
                    <div class="card-body">
                        <span class="badge text-bg-primary">Notícia</span>
                        <h6 class="card-title mt-2">Tecnologia promete melhorar os games</h6>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img-top" alt="">
                    <div class="card-body">
                        <span class="badge text-bg-primary">Notícia</span>
                        <h6 class="card-title mt-2">Atualizações trazem novidades para jogadores</h6>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card text-bg-dark h-100">
                    <img src="img/cadeira-gamer-com-luzes-neon-multicoloridas_52683-99749.avif"
                        class="card-img-top" alt="">
                    <div class="card-body">
                        <span class="badge text-bg-primary">Notícia</span>
                        <h6 class="card-title mt-2">Comunidade gamer continua crescendo</h6>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include_once "componentes/footer.php"?>
</body>
</html>