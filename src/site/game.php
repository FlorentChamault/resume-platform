<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>T-Rex Runner</title>
<meta name="robots" content="noindex, nofollow">
<style>
    :root { color-scheme: dark; }
    html, body {
        margin: 0;
        min-height: 100%;
        background: #0b0d12;
        color: #e7e9ee;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 40px 16px;
    }
    h1 { font-size: 1.3rem; margin: 0 0 4px; }
    p.sub { color: #9aa1b0; margin: 0 0 20px; font-size: 0.9rem; }
    #game-wrap { position: relative; }
    canvas {
        background: #12151c;
        border: 1px solid #232733;
        border-radius: 8px;
        display: block;
        touch-action: manipulation;
    }
    #score-hud {
        position: absolute;
        top: 10px;
        right: 16px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.9rem;
        color: #9aa1b0;
    }
    #overlay {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: rgba(11, 13, 18, 0.85);
        border-radius: 8px;
        text-align: center;
        padding: 16px;
    }
    #overlay.hidden { display: none; }
    #overlay input {
        padding: 8px 10px;
        border-radius: 6px;
        border: 1px solid #232733;
        background: #06070a;
        color: #e7e9ee;
        text-align: center;
    }
    #overlay button {
        padding: 8px 18px;
        border-radius: 6px;
        border: none;
        background: #2563eb;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }
    table#leaderboard { margin-top: 24px; border-collapse: collapse; width: 320px; max-width: 90vw; }
    table#leaderboard th, table#leaderboard td {
        padding: 6px 10px;
        border-bottom: 1px solid #232733;
        font-size: 0.9rem;
        text-align: left;
    }
    table#leaderboard th { color: #9aa1b0; font-weight: 600; }
</style>
</head>
<body>

<h1>🦖 T-Rex Runner</h1>
<p class="sub">Espace / clic / tap pour sauter</p>

<div id="game-wrap">
    <canvas id="game" width="600" height="200"></canvas>
    <div id="score-hud">Score: <span id="score-value">0</span></div>
    <div id="overlay">
        <div id="overlay-title">Cliquez ou appuyez sur Espace pour commencer</div>
        <div id="game-over-form" class="hidden">
            <input id="player-name" type="text" placeholder="Votre pseudo" maxlength="20">
            <button id="submit-score">Envoyer le score</button>
        </div>
    </div>
</div>

<table id="leaderboard">
    <thead>
        <tr><th>#</th><th>Pseudo</th><th>Score</th></tr>
    </thead>
    <tbody id="leaderboard-body">
        <tr><td colspan="3">Chargement...</td></tr>
    </tbody>
</table>

<script>
(function () {
    var canvas = document.getElementById('game');
    var ctx = canvas.getContext('2d');
    var overlay = document.getElementById('overlay');
    var overlayTitle = document.getElementById('overlay-title');
    var gameOverForm = document.getElementById('game-over-form');
    var scoreValueEl = document.getElementById('score-value');
    var W = canvas.width, H = canvas.height;
    var GROUND_Y = H - 30;

    var state = 'idle'; // idle | running | over
    var dino, obstacles, speed, score, lastSpawn, animFrame;

    function reset() {
        dino = { x: 40, y: GROUND_Y - 30, w: 26, h: 30, vy: 0, jumping: false };
        obstacles = [];
        speed = 5;
        score = 0;
        lastSpawn = 0;
        scoreValueEl.textContent = '0';
    }

    function jump() {
        if (state === 'idle') { startGame(); return; }
        if (state === 'over') return;
        if (!dino.jumping) {
            dino.vy = -10.5;
            dino.jumping = true;
        }
    }

    function startGame() {
        reset();
        state = 'running';
        overlay.classList.add('hidden');
        lastTime = performance.now();
        animFrame = requestAnimationFrame(loop);
    }

    function endGame() {
        state = 'over';
        cancelAnimationFrame(animFrame);
        overlay.classList.remove('hidden');
        overlayTitle.textContent = 'Perdu ! Score : ' + Math.floor(score);
        gameOverForm.classList.remove('hidden');
    }

    var lastTime = 0;
    function loop(now) {
        var dt = Math.min(32, now - lastTime);
        lastTime = now;

        update(dt);
        draw();

        if (state === 'running') {
            animFrame = requestAnimationFrame(loop);
        }
    }

    function update(dt) {
        score += dt * 0.01;
        scoreValueEl.textContent = Math.floor(score);
        speed = 5 + Math.floor(score / 40) * 0.6;

        dino.vy += 0.55;
        dino.y += dino.vy;
        if (dino.y >= GROUND_Y - dino.h) {
            dino.y = GROUND_Y - dino.h;
            dino.vy = 0;
            dino.jumping = false;
        }

        lastSpawn += dt;
        var spawnEvery = Math.max(700, 1400 - score);
        if (lastSpawn > spawnEvery) {
            lastSpawn = 0;
            var h = 20 + Math.random() * 20;
            obstacles.push({ x: W, y: GROUND_Y - h, w: 14 + Math.random() * 10, h: h });
        }

        for (var i = obstacles.length - 1; i >= 0; i--) {
            obstacles[i].x -= speed;
            if (obstacles[i].x + obstacles[i].w < 0) {
                obstacles.splice(i, 1);
                continue;
            }
            if (collide(dino, obstacles[i])) {
                endGame();
                return;
            }
        }
    }

    function collide(a, b) {
        return a.x < b.x + b.w && a.x + a.w > b.x && a.y < b.y + b.h && a.y + a.h > b.y;
    }

    function draw() {
        ctx.clearRect(0, 0, W, H);

        ctx.strokeStyle = '#232733';
        ctx.beginPath();
        ctx.moveTo(0, GROUND_Y);
        ctx.lineTo(W, GROUND_Y);
        ctx.stroke();

        ctx.fillStyle = '#5b9dff';
        ctx.fillRect(dino.x, dino.y, dino.w, dino.h);

        ctx.fillStyle = '#e7e9ee';
        obstacles.forEach(function (o) {
            ctx.fillRect(o.x, o.y, o.w, o.h);
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.code === 'Space' || e.code === 'ArrowUp') {
            e.preventDefault();
            jump();
        }
    });
    canvas.addEventListener('mousedown', jump);
    canvas.addEventListener('touchstart', function (e) { e.preventDefault(); jump(); });
    overlay.addEventListener('click', function (e) {
        if (state === 'idle' && e.target === overlay) startGame();
    });

    reset();
    draw();

    function loadLeaderboard() {
        fetch('scores.php')
            .then(function (r) { return r.json(); })
            .then(function (rows) {
                var body = document.getElementById('leaderboard-body');
                if (!rows.length) {
                    body.innerHTML = '<tr><td colspan="3">Aucun score pour le moment.</td></tr>';
                    return;
                }
                body.innerHTML = rows.map(function (row, i) {
                    return '<tr><td>' + (i + 1) + '</td><td>' + escapeHtml(row.player_name) + '</td><td>' + row.score + '</td></tr>';
                }).join('');
            });
    }

    function escapeHtml(s) {
        var div = document.createElement('div');
        div.textContent = s;
        return div.innerHTML;
    }

    document.getElementById('submit-score').addEventListener('click', function () {
        var name = document.getElementById('player-name').value.trim() || 'Anonyme';
        fetch('submit_score.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'player_name=' + encodeURIComponent(name) + '&score=' + Math.floor(score)
        }).then(function () {
            gameOverForm.classList.add('hidden');
            overlayTitle.textContent = 'Score envoyé ! Cliquez pour rejouer.';
            state = 'idle';
            loadLeaderboard();
        });
    });

    loadLeaderboard();
})();
</script>

</body>
</html>
