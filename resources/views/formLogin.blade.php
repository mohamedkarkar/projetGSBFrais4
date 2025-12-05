<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Authentification</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h1>GSBfrais</h1>
    <h2>Authentification</h2>
    <form method="POST" action="{{ url('/authentifier') }}">
        @csrf
        <div class="mb-3">
            <label for="login" class="form-label">Identifiant</label>
            <input type="text" name="login" id="login" class="form-control" placeholder="votre identifiant" required>
        </div>
        <div class="mb-3">
            <label for="mdp" class="form-label">Mot de passe</label>
            <input type="password" name="mdp" id="mdp" class="form-control" placeholder="votre mot de passe" required>
        </div>
        <button type="submit" class="btn btn-primary">Se connecter</button>
        <a href="#" class="btn btn-secondary">Annuler</a>
        @if(isset($erreur))
            <div class="alert alert-danger" role="alert">{{ $erreur }}</div>
        @endif
    </form>
</div>
</body>
</html>

