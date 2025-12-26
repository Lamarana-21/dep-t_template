<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #007bff, #6610f2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
    </style>
</head>

<body>

<div class="col-lg-5">
    <div class="card p-4">
        <h3 class="text-center">Réinitialiser le mot de passe</h3>
        <p class="text-muted small text-center mb-4">
            Entrez votre email. Nous vous enverrons un lien.
        </p>

        <form id="passwordForm" onsubmit="sendReset(event)">
            <div class="form-floating mb-3">
                <input type="email" id="resetEmail" class="form-control" placeholder="Email" required>
                <label for="resetEmail">Adresse email</label>
            </div>

            <button class="btn btn-primary w-100">Envoyer</button>
        </form>

        <div class="text-center mt-3">
            <a href="login.html">Retour à la connexion</a>
        </div>
    </div>
</div>

<script>
async function sendReset(event) {
    event.preventDefault();
    const email = document.getElementById("resetEmail").value.trim();

    const data = new FormData();
    data.append("email", email);

    const response = await fetch("reset_password.php", {
        method: "POST",
        body: data
    });

    const result = await response.json();

    if (result.status === "success") {
        alert("✔️ Un lien de réinitialisation a été envoyé !");
    } else {
        alert("❌ " + result.message);
    }
}
</script>

</body>
</html>
