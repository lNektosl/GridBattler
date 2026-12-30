<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GridBattler</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/terminal.css">
</head>

<body>
    <main class="container-fluid py-3">

        <div class="card bg-transparent panel mb-3">
            <div class="card-body">
                <div class="row align-items-center">

                    <aside class="col-12 col-md-3 offset-md-1 order-2 order-md-1">
                        <ul class="list-unstyled mb-0" id="leftList"></ul>
                    </aside>

                    <section class="col-12 col-md-7 offset-md-1 order-1 order-md-2">
                        <div id="home">
                            <pre class="banner">
  ________        .__     .___                       
 /  _____/_______ |__|  __| _/                       
/   \  ___\_  __ \|  | / __ |                        
\    \_\  \|  | \/|  |/ /_/ |                        
 \______  /|__|   |__|\____ |                        
        \/                 \/                        
                                                     
__________          __     __   .__                  
\______   \_____  _/  |_ _/  |_ |  |    ____ _______ 
 |    |  _/\__  \ \   __\\   __\|  |  _/ __ \\_  __ \
 |    |   \ / __ \_|  |   |  |  |  |__\  ___/ |  | \/
 |______  /(____  /|__|   |__|  |____/ \___  >|__|   
        \/      \/                         \/        
</pre>
                            <p class="mb-0"><?= htmlspecialchars($motd, ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <h1 class="h4 panel-title d-none" id="menuTitle"></h1>
                    </section>

                </div>
            </div>
        </div>

        <div class="card bg-transparent panel output-box mb-3">
            <div class="output h-100 overflow-auto p-2" id="output"></div>
        </div>

        <div class="input-group panel rounded p-2">
            <input class="form-control command-input" id="command" placeholder="Enter command" autocomplete="off">
            <div class="input-group-append">
                <button class="btn btn-accent text-uppercase" id="submit">Submit</button>
            </div>
        </div>

    </main>
    <script>
        const username = <?= json_encode($_SESSION['username'] ?? null, JSON_HEX_TAG) ?>;
    </script>

    <script src="/js/common.js"></script>
    <script src="/js/config.js"></script>
    <script src="/js/messages.js"></script>
    <script src="/js/history.js"></script>
    <script src="/js/menu.js"></script>
    <script src="/js/parser.js"></script>
    <script src="/js/main.js"></script>
</body>

</html>