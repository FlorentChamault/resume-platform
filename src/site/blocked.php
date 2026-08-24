<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Accès refusé</title>
<meta name="robots" content="noindex, nofollow">
<style>
    :root { color-scheme: dark; }
    html, body {
        height: 100%;
        margin: 0;
        background: #0b0d12;
        color: #e7e9ee;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        overflow: hidden;
    }
    .wrap {
        max-width: 560px;
        margin: 10vh auto 0;
        padding: 0 24px;
        text-align: center;
    }
    h1 { font-size: 1.6rem; margin-bottom: 12px; }
    p { color: #9aa1b0; line-height: 1.6; }
    #cv-button {
        position: fixed;
        padding: 14px 28px;
        border-radius: 8px;
        border: none;
        background: #2563eb;
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: top 0.15s ease, left 0.15s ease;
    }
    #cv-button:focus {
        outline: 3px solid #5b9dff;
        outline-offset: 2px;
    }
    .hint { margin-top: 60px; font-size: 0.8rem; color: #565d6d; }
</style>
</head>
<body>

<div class="wrap">
    <h1>🚫 Accès non autorisé</h1>
    <p>Votre adresse a été identifiée comme suspecte et n'est pas autorisée
    à consulter ce CV. Si vous pensez qu'il s'agit d'une erreur, tant pis.</p>
    <p class="hint">(le bouton ci-dessous fonctionne, mais il ne va pas vous
    faciliter la tâche)</p>
</div>

<button id="cv-button" type="button">Accéder au CV</button>

<script>
(function () {
    var btn = document.getElementById('cv-button');
    var fleeDistance = 120;
    var margin = 20;

    function place(x, y) {
        var w = btn.offsetWidth || 160;
        var h = btn.offsetHeight || 48;
        x = Math.max(margin, Math.min(window.innerWidth - w - margin, x));
        y = Math.max(margin, Math.min(window.innerHeight - h - margin, y));
        btn.style.left = x + 'px';
        btn.style.top = y + 'px';
    }

    function randomPlace() {
        place(Math.random() * window.innerWidth, Math.random() * window.innerHeight);
    }

    randomPlace();

    document.addEventListener('mousemove', function (e) {
        var rect = btn.getBoundingClientRect();
        var cx = rect.left + rect.width / 2;
        var cy = rect.top + rect.height / 2;
        var dist = Math.hypot(e.clientX - cx, e.clientY - cy);
        if (dist < fleeDistance) {
            randomPlace();
        }
    });

    window.addEventListener('resize', randomPlace);

    btn.addEventListener('click', function () {
        window.location.href = 'game.php';
    });
})();
</script>

</body>
</html>
