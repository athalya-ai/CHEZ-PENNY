
<?php

$conn = new mysqli("localhost", "root", "", "gestion_vente");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['password2'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    if (empty($name) || empty($email) || empty($password) || empty($password2)) {
        $message = "Tous les champs sont obligatoires.";
        $success = false;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
    $message = "L'email doit être au format nom.@gmail.com";
    $success = false;
}
// Vérifie si email existe déjà
    $check = $conn->prepare("SELECT idUser FROM user WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "Cet email est déjà utilisé.";
        $success = false;
    }

    if ($password !== $password2) {
        $message = "Les mots de passe ne correspondent pas.";
        $success = false;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $role_id = 5; // ID pour le rôle "user"
    $sql = "INSERT INTO user (name, email, password, Role_idRole) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $email, $hashedPassword, $role_id);

    if ($stmt->execute()) {
        $message = "Inscription réussie !";
        $success = true;
    } else {
        $message = "Erreur : " . $stmt->error;
        $success = false;
    }

    $stmt->close();
    $conn->close();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Add your custom styles here */
       body{
    display: flex;
    justify-content: center;
    align-items: center; /* ← il manquait ça */
    height: 100vh;       /* ← OBLIGATOIRE sinon ça marche pas */
    margin: 0;
}
.formulaire{
    width: 100%;          /* prend toute la place dispo */
    max-width: 500px;
    padding: 20px;        /* un peu plus d’air */
    border: 2px solid #ccc;
    border-radius: 5px;

 
}

/* Chaque groupe label + input */
.form-group {
  display: flex;
  flex-direction: column;    /* Label au-dessus */
  margin-bottom: 18px;       /* Espacement vertical entre les champs */
}

/* Style général des inputs / select / textarea */
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;               /* Tous les champs font la même largeur */
  padding: 10px;             /* Espace intérieur agréable */
  box-sizing: border-box;    /* Évite que les bordures élargissent le champ */
  font-size: 15px;
}  
.formulaire button{
    display: block;
     width: 100%;        /* plein largeur → propre */
    padding: 12px;
    border-radius: 16px;
    cursor: pointer;
    border: 1px solid #141414;
    margin-top: 10px;   /* espace au-dessus */
    padding: 12px 36px;
    cursor: pointer;
}
.formulaire button:hover{
    color: #141414;
    border: 3px solid whitesmoke;
    background: linear-gradient(
        135deg,
        #C9A24D,
        #f5f0b3,
        #b8aa45
    );
    box-shadow:
    inset 0 1px 2px
    rgba(255,255,255,0.6),
    inset 0 -2px 4px rgba(0,0,0,0.25),
    0 8px 20px rgba(0,0,0,0.2);
}
.register h2{
    text-align: center;
    justify-content: center;
} 
    </style>
</head>
<body>
    <main>
        <section class="register">
            <div>
               <h2>Formulaire d'inscription</h2> 
                            
            </div>
            <form action="register.php" method="POST" class="formulaire">
                <div class="message"> <?php if(!empty($message)): ?> 
                    <p style="color: <?= isset($success) && $success ? 'green' : 'red'; ?>; text-align:center;"> <?= $message ?> </p> <?php endif; ?> 
                </div>
            <div class="form-group">
              <label for="name"> Nom</label>
              <input type="text" id="name" name="name" placeholder="Elie NTOUTOUME" style="font-style: oblique;" required>
            </div>
             <div class="form-group">
              <label for="email">Adresse Email</label>
              <input type="email" id="email" name="email" placeholder="elie.ntoutoume@gmail.com" style="font-style: oblique;" required>
            </div>
            <div class="form-group">
              <label for="password">Mot de Passe</label>
              <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
            </div>
             <div class="form-group">
              <label for="password2">Confirmer le Mot de Passe</label>
              <input type="password" id="password2" name="password2" placeholder="Confirmez votre mot de passe" required>
            </div>
            <button type="submit">S'inscrire</button>
            <p style="text-align: center;">Déjà inscrit? <a href="login.php">Connectez-vous ici</a></p>
        </form>
            </div>
        </section>
       
    </main>
    <script>
function togglePassword() {
  const password = document.getElementById("password");
  const icon = document.querySelectorAll(".toggle-password")[0];

  if (password.type === "password") {
    password.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    password.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}

function togglePassword2() {
  const password = document.getElementById("password2");
  const icon = document.querySelectorAll(".toggle-password")[1];

  if (password.type === "password") {
    password.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    password.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}
</script>
</body>
</html>