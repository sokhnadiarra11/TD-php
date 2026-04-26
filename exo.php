<?php
// Interface Authentifiable
interface Authentifiable {
    public function seConnecter($motDePasse);
}

// Interface Affichable
interface Affichable {
    public function afficher();
}

// Classe de base : Personne
class Personne {
    protected $id;
    protected $nom;
    protected $email;

    // Constructeur
    public function __construct($id, $nom, $email) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getNom() { return $this->nom; }
    public function getEmail() { return $this->email; }

    // Setters
    public function setNom($nom) { $this->nom = $nom; }
    public function setEmail($email) { $this->email = $email; }

    // Méthode afficher
    public function afficherInfos() {
        return "ID: {$this->id}, Nom: {$this->nom}, Email: {$this->email}";
    }
}

// Classe abstraite Utilisateur
abstract class Utilisateur extends Personne implements Authentifiable, Affichable {
    protected $login;
    protected $motDePasse;

    // Attribut statique
    public static $nombreUtilisateurs = 0;

    // Constructeur
    public function __construct($id, $nom, $email, $login, $motDePasse) {
        parent::__construct($id, $nom, $email);
        $this->login = $login;

        // Sécurisation du mot de passe
        $this->motDePasse = password_hash($motDePasse, PASSWORD_DEFAULT);

        self::$nombreUtilisateurs++;
    }

    // Vérification mot de passe
    public function verifierMotDePasse($mot) {
        return password_verify($mot, $this->motDePasse);
    }

    // Authentification
    public function seConnecter($motDePasse) {
        if ($this->verifierMotDePasse($motDePasse)) {
            return "Connexion réussie pour {$this->login}";
        }
        return "Mot de passe incorrect pour {$this->login}";
    }

    // Méthode statique
    public static function afficherNombre() {
        return "Nombre total d'utilisateurs : " . self::$nombreUtilisateurs;
    }

    // Méthode abstraite
    abstract public function afficherRole();
}

// Classe Client
class Client extends Utilisateur {
    private $typeClient;

    // Constantes
    const TAUX_SIMPLE = 0.05;
    const TAUX_PREMIUM = 0.15;

    public function __construct($id, $nom, $email, $login, $motDePasse, $typeClient) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->typeClient = $typeClient;
    }

    // Calcul réduction
    public function calculerReduction($montant) {
        if ($this->typeClient === "premium") {
            return $montant * self::TAUX_PREMIUM;
        } else {
            return $montant * self::TAUX_SIMPLE;
        }
    }

    // Redéfinition afficherInfos
    public function afficherInfos() {
        return parent::afficherInfos() . ", Type: {$this->typeClient}";
    }

    // Implémentation rôle
    public function afficherRole() {
        return "Je suis un client";
    }

    // Interface Affichable
    public function afficher() {
        return $this->afficherInfos();
    }
}

// Classe Employe
class Employe extends Utilisateur {
    private $salaire;

    public function __construct($id, $nom, $email, $login, $motDePasse, $salaire) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->salaire = $salaire;
    }

    public function calculerSalaireAnnuel() {
        return $this->salaire * 12;
    }

    public function afficherRole() {
        return "Je suis un employé";
    }

    public function afficher() {
        return $this->afficherInfos() . ", Salaire: {$this->salaire}";
    }
}

// Classe Administrateur
class Administrateur extends Utilisateur {

    public function supprimerUtilisateur() {
        return "Utilisateur supprimé";
    }

    public function afficherRole() {
        return "Je suis un administrateur";
    }

    public function afficher() {
        return $this->afficherInfos();
    }
}

// Fonction polymorphisme
function afficherUtilisateur(Affichable $u) {
    echo $u->afficher() . "<br>";
}


// Création objets
$client = new Client(1, "Ali", "ali@mail.com", "ali123", "pass", "premium");
$employe = new Employe(2, "Fatou", "fatou@mail.com", "fatou123", "pass", 200000);
$admin = new Administrateur(3, "Admin", "admin@mail.com", "admin123", "pass");

// Affichage
echo $client->afficher() . "<br>";
echo $employe->afficher() . "<br>";
echo $admin->afficher() . "<br>";

// Test connexion
echo $client->seConnecter("pass") . "<br>";   // correct
echo $client->seConnecter("faux") . "<br>";   // incorrect

// Calculs
echo "Réduction client : " . $client->calculerReduction(10000) . "<br>";
echo "Salaire annuel : " . $employe->calculerSalaireAnnuel() . "<br>";

// Polymorphisme
afficherUtilisateur($client);
afficherUtilisateur($employe);
afficherUtilisateur($admin);

// Statique
echo Utilisateur::afficherNombre();

?>