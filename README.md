# Les routines stockées - Les procédures stockées

## Découverte des procédures stockées

### Objectifs

- Comprendre le concept et l’intérêt des procédures stockées.
- Créer, modifier et supprimer des procédures stockées sous MySQL.
- Utiliser des paramètres d’entrée/sortie dans une procédure.
- Intégrer des logiques conditionnelles et des boucles dans une procédure.
- Appliquer les procédures stockées à un cas concret (base de données "Refuge animalier").

### Travail à réaliser : Comprendre le concept des procédures stockées

1. exécuter le Script
   ```bash
     ./database/script/initRout.sh
   ```
2. Ouvrir la page d'accueil du site élevage

   ```
   PORTS-> clic sur adresse site web
   ```

   - naviguez sur les différentes options de l'application

3. lancer l'option _**liste des animaux disponibles à la vente**_ à partir du menu _Procédures stockées_.
4. étudiez les scripts qui permettent d'obtenir ce résultat et expliquer comment et où s'exécute la requête pour récupérer la liste des animaux disponibles.
5. le script de la procédure appelée est la suivante:
   ```
   DELIMITER //
   CREATE PROCEDURE ListerAnimauxDisponibles()
   BEGIN
       SELECT * FROM animal WHERE disponible = TRUE;
   END //
   DELIMITER ;
   ```
6. lancer l'option _**liste des animaux par espèces**_ à partir du menu _Procédures stockées_.
7. étudiez les scripts qui permettent d'obtenir ce résultat et expliquer comment et où s'exécute la requête pour récupérer la liste des animaux disponibles.
8. le script de la procédure appelée est la suivante:
   ```
   DELIMITER //
   CREATE PROCEDURE ListerAnimauxParEspece(IN p_idEspece INT)
   BEGIN
       SELECT * FROM animal WHERE idEspece = p_idEspece;
   END //
   DELIMITER ;
   ```
9. commentez le script _**listeAnimEspece.php**_
10. expliquer pourquoi il est préférable de faire des procédure stockées à la place de requêtes ou de vues

### EXERCICES

Pour chacune des fonctionnalités suivantes, **utiliser une procédure stockées**. Les procédures stockées seront à créer dans le fichier _**routinesStk.sql**_ du dossier _**sourcesSql**_.
Pour mettre à jour la base mySQL exécuter le script suivant:
`      ./database/script/initRout.sh 
   `

Réaliser les fonctionnalités suivantes en ajoutant l'option sur le menu _**headerProcedure.php**_

1. ajouter une nouvelle espèce. Cette fonctionnalité est différente car le traitement du formulaire va se réaliser au niveau du controller _**especeController.class.php**_. On a la méthode suivante:

```
public function addEspece() {
   if (!empty($_POST['libelleEspece'])) {

       $libelle = htmlspecialchars($_POST['libelleEspece']);

       EspeceDAO::addEspece($libelle);

       // Redirection vers la liste
       header("Location: index.php?chx1=procedure&chx2=addEspece");
       exit;
   } else {
       require 'view/v_addEspece.php';
   }
}
```

La vue est la suivante _**v_addEspece.php**_ :

```
<?php include 'view/header.php'; ?>
<h1 class="mb-4">Ajouter une espèce</h1>

<form method="post" action="index.php?chx1=procedure&chx2=addEspece">

  <div class="mb-3">
      <label for="libelle" class="form-label">Libellé de l'espèce</label>
      <input type="text" name="libelleEspece" id="libelle" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-primary">Ajouter</button>
  <a href="index.php?chx1=procedure" class="btn btn-secondary">Annuler</a>

</form>

<?php include 'view/footer.php'; ?>
```

2. Mettre à jour le statut de paiement d'une adoption (payé ou non)
3. lister les adoptions pour un client sélectionné
4. Supprimer une adoption (et rendre l'animal disponible à nouveau)

## Les paramètres IN OUT INOUT

### exemple 1 - on souhaite afficher le nombre d'adoption pour chaque animal

**1. analyse de la procédure stockée :**

```
DELIMITER //
CREATE PROCEDURE nbAdoptionsAnimal(
    IN p_idAnimal INT,
    OUT p_nbAdoptions INT
)
BEGIN
    SELECT COUNT(*) INTO p_nbAdoptions
    FROM adoption
    WHERE idAnimal = p_idAnimal;
END //
DELIMITER ;
```

Dans cet exemple on ne récupère pas des enregistrements mais une valeur bien précise.
Le mot clé **INTO** va permettre de transférer le résultat de la projection (nombre d'adoption->count(\*)) dans la variable **p_nbAdoptions**

**2. Utilisation de la procédure en PHP :**

- Modification de la classe _**c_animal.class.php**_
  il est indispensable d'ajouter une propriété au niveau de la classe et donc de modifier le constructeur at ajouter le getter et setter.
  ```
    private $nbAdoptions;  // ajout attribut
    ...
    $this->nbAdoptions =0; // constructeur
    ...
    public function getNbAdoptions() { return $this->nbAdoptions; } //getter
    ...
    public function setNbAdoptions($nbAdoptions) { $this->nbAdoptions = $nbAdoptions; } //stter
  ```
- ajouter la méthode _**getNbAdoptions()**_ dans la classe animalDAO. Cette méthode exécutera la procédure et récupèrera le résultat

  ```
    // Méthode pour obtenir le nombre d'adoptions pour un animal donné
    public static function getNbAdoptions($idAnimal) {
        $pdo = Connexion::getConnexion();

        // initialiser l'OUT
        $pdo->query("SET @nb = 0;");

        // appel procédure
        $stmt = $pdo->prepare("CALL nbAdoptionsAnimal(:idAnimal, @nb)");
        $stmt->bindParam(":idAnimal", $idAnimal, PDO::PARAM_INT);
        $stmt->execute();
        $stmt->closeCursor(); // important de fermer le curseur après chaque appel de procédure

        // lire le OUT
        $res = $pdo->query("SELECT @nb AS nb")->fetch(PDO::FETCH_ASSOC);


        return $res["nb"];
    }
  ```

  - Modifier la méthode qui va rechercher les animaux disponibles _**listerAnimauxDisponibles()**_

```
 // Méthode pour lister les animaux disponibles
    public static function listerAnimauxDisponibles(): array {
        $pdo = Connexion::getConnexion();
        $animaux = [];
        try {
            $sql = "CALL ListerAnimauxDisponibles()";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $stmt->closeCursor();

            $animaux = [];

            foreach ($resultats as $row) {
                $animal = new Animal(
                $row['id'],
                $row['nomAnim'],
                $row['sexeAnim'],
                $row['dateNaisAnim'],
                $row['commentaire'],
                $row['idEspece'],
                $row['idRace'],
                $row['idMere'],
                $row['idPere'],
                $row['disponible']                );

                  //Appel de la procédure pour chaque animal afin de récupérer le nb d'adoption
                $animal->setNbAdoptions(
                self::getNbAdoptions($animal->getId())
            );
                $animaux[] = $animal;
            }
        } catch (PDOException $e) {
            die("Erreur lors de la récupération des animaux disponibles : " . $e->getMessage());
        }
        return $animaux;
    }
```

**3. effectuer les modifications et tester le résultat**

### Utilisation des paramètres

- **IN** : on donne une valeur à la procédure (entrée uniquement).

- **OUT** : la procédure calcule et renvoie une valeur (sortie uniquement).

- **INOUT** : on donne une valeur et la procédure la modifie, puis la renvoie.

### Exercices

écrire les procédures stockées ci-dessous dans le fichier _**routinesStk.sql**_ puis mettre à jour la base en exécutant la commande suivante:

```
./databas/script/initRout.sh
```

**Test des procédures**

1. Se connecter sur phpmyAdmin
2. sélectionner la base de données
3. onglet procédure stockées
4. cliquer sur exécuter. En fonction des paramètres vous saisirez les valeurs d'entrée

**Les procédures stockées sont :**

1. Procédure qui permet de vérifier qu'un client a payé son adoption
2. Procédure qui permet de mettre à jour le prix d'une race en ajoutant 10% d'augmentation et retourne le nouveau prix

# Manipuler les structures de contrôle dans MySQL

Dans MySQL, les structures de contrôle permettent d’ajouter de la logique dans les :

- procédures stockées
- fonctions stockées
- triggers/déclencheurs

Elles permettent de :

- tester des conditions
- exécuter du code en boucle
- prendre des décisions
- contrôler un flux de traitement complexe

## structure IF

```
IF condition THEN
    instructions;
ELSEIF condition2 THEN
    instructions;
ELSE
    instructions;
END IF;
```

## CASE : alternative au IF

```
CASE variable
    WHEN valeur1 THEN instructions;
    WHEN valeur2 THEN instructions;
    ELSE instructions;
END CASE;
```

## Les boucles

### LOOP / LEAVE

Boucle infinie jusqu'à LEAVE

```
myLoop: LOOP
    instruction;

    IF condition_sortie THEN
        LEAVE myLoop;
    END IF;
END LOOP myLoop;
```

### WHILE

S’exécute tant que la condition est vraie

```
WHILE condition DO
    instructions;
END WHILE;
```

### REPEAT

S’exécute au moins une fois, puis continue jusqu’à ce que la condition devienne vraie.

```
REPEAT
    instructions;
UNTIL condition_sortie
END REPEAT;
```

## Exemple

```
DELIMITER //

CREATE PROCEDURE totalPayeClient(
    IN p_idClient INT,
    OUT p_total DECIMAL(8,2)
)
BEGIN
    DECLARE fini INT DEFAULT 0;
    DECLARE montant DECIMAL(8,2);
    DECLARE total DECIMAL(8,2) DEFAULT 0;

    -- curseur
    DECLARE cur CURSOR FOR
        SELECT prix FROM adoption WHERE idClient = p_idClient AND paye = 1;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET fini = 1;

    OPEN cur;

    boucle: LOOP
        FETCH cur INTO montant;
        IF fini = 1 THEN
            LEAVE boucle;
        END IF;
        SET total = total + montant;
    END LOOP boucle;

    CLOSE cur;

    SET p_total = total;
END //

DELIMITER ;
```

#### Les instructions

- DECLARE : permet de déclarer une variable. Elle doit se situer tout au début du bloc d’instruction

```
    DECLARE fini INT DEFAULT 0; // variable fini de type entier et qui prend la valeur 0 à l'initialisation
```

- SET : permet d'affecter une valeur à une variable

```
Set nom_variable=valeur
```

#### La gestion des curseurs

Il est possible d’exploiter le résultat d’une requête en utilisant SELECT ... INTO. Cependant cette instruction ne peut être utilisée que pour des requêtes qui ne ramènent qu'une seule ligne de résultats. Lorsqu’une requête retourne plusieurs lignes il faut donc utiliser le concept de curseur qui va permettre de parcourir un jeu de résultats d'une requête SELECT, quel que soit le nombre de lignes récupérées, et d'en exploiter les valeurs.
Quatre étapes sont nécessaires pour utiliser un curseur.

1. **Déclaration du curseur** : avec une instruction DECLARE.
2. **Ouverture du curseur** : on exécute la requête SELECT du curseur et on stocke le résultat dans celui-ci.
3. **Parcours du curseur** : on parcourt une à une les lignes : Une fois que le curseur a été ouvert et le jeu de résultats récupéré, le curseur place un pointeur sur la première ligne de résultats. Avec la commande FETCH, on récupère la ligne sur laquelle pointe le curseur, et on fait avancer le pointeur vers la ligne de résultats suivante.
4. **Fermeture du curseur**

#### La gestion des erreurs

```
DECLARE CONTINUE HANDLER FOR NOT FOUND SET fini = 1;
```

1. **DECLARE … HANDLER**
   Sert à définir un gestionnaire d’événement (un peu comme un catch en programmation).
   Ici, on déclare un gestionnaire pour la condition _NOT FOUND_.

2. **FOR NOT FOUND**
   La condition NOT FOUND se déclenche lorsqu’une instruction FETCH (dans une boucle de curseur) n’a plus de ligne à retourner, quand on arrive à la fin des résultats d’un curseur.
3. **CONTINUE**
   Indique que, lorsqu’on rencontre cette condition, la procédure continue son exécution au lieu de s’arrêter avec une erreur.
   Il est possible aussi d'utiliser _EXIT HANDLER_ qui stoppera alors la procédure.
4. **SET fini = 1;**
   Action à exécuter quand la condition est rencontrée.
   Ici, on met la variable _fini_ à 1 pour signaler que la boucle est terminée.

### Exercices

1. **Catégoriser un client selon son nombre d’adoptions** : Procédure _categorieClient_ qui pour un client retournera la catégorie en fonction des critères suivants:

   0 adoption → "Nouveau client"

   1 adoption → "Client occasionnel"

   2–4 → "Client fidèle"

   ≥ 5 → "VIP"

2. **Vérifier la cohérence des animaux (parents)** : Créer verifierCohérenceParents()

   par rapport à un id d'un animal, cette procédure va vérifier les points suivants:

   - idMere pointe bien vers une femelle
   - idPere pointe vers un mâle
   - les dates de naissance des parents < enfant

   En cas d’erreur renvoyer un texte qui explique la où les erreurs

3. **augmenter le tarif d'une race si il y a eu plus de 2 adoptions** : Créer augmenterPrixRaces()

   Modifier de 15% le tarif d'une race, si il y a eu plus de deux adoptions
