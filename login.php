
<?php
session_start();
$message = '';

$conn = new mysqli("localhost", "root", "", "gestion_vente");
if ($conn->connect_error) die("Connexion échouée : " . $conn->connect_error);

if(isset($_POST['email'], $_POST['password'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT PassWord, name, Role_idRole FROM user WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        $dbPassword = $user['PassWord'];

        // IMPORTANT : gérer les anciens ET nouveaux comptes
        if(password_verify($password, $dbPassword) || $password === $dbPassword){

            $_SESSION['email'] = $email;
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['Role_idRole'];

            header("Location: index.php");
            exit();

        } else {
            $message = "Mot de passe incorrect";
        }

    } else {
        $message = "Email inconnu";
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
    <title>Login</title>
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
.login h2{
    text-align: center;
    justify-content: center;
} 
    </style>
</head>
<body>
    <main>
        <section class="login">
            <div>
               <h2>Connexion à votre compte</h2> 
                            
            </div>
            <form action="login.php" method="POST" class="formulaire">
                <div class="message"> <?php if(!empty($message)): ?> 
                    <p style="color: <?= isset($success) && $success ? 'green' : 'red'; ?>; text-align:center;"> <?= $message ?> </p> <?php endif; ?> 
                </div>
             <div class="form-group">
              <label for="email">Adresse Email</label>
              <input type="email" id="email" name="email" placeholder="elie.ntoutoume@gmail.com" style="font-style: oblique;" required>
            </div>
            <div class="form-group">
              <label for="password">Mot de Passe</label>
              <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
            </div>
               <button type="submit">Se connecter</button> 
            <p style="text-align: center;">Pas encore inscrit? <a href="register.php">Inscrivez-vous ici</a></p>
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

