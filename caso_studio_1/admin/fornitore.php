<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - Gestione Magazzino</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@100..900&family=Geist:wght@100..900&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    </head>
    <body>
        <div class="container mt-3 mb-3">
            <h1><p class="text-center">Gestione Magazzino</p></h1>

            <?php scriviNavBar(); ?>

            <div class="container text-end mb-2">
                <a class="btn btn-outline-primary" href="fornitore.php?scelta=listaFornitori" role="button">Lista Fornitori</a>
                <a class="btn btn-outline-primary" href="fornitore.php?scelta=formNuovoFornitore" role="button">Nuovo Fornitore</a>
            </div>

            <div class="alert alert-primary"><h1>Gestione Fornitori</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaFornitori":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT partita_iva, ragione_sociale, indirizzo, email, telefono
                                FROM fornitore";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Fornitori presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">Partita IVA</th>
                                    <th scope="col">Ragione sociale</th>
                                    <th scope="col">Indirizzo</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Telefono</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['partita_iva'].'</th>
                                        <td>'.$record['ragione_sociale'].'</td>
                                        <td>'.$record['indirizzo'].'</td>
                                        <td>'.$record['email'].'</td>
                                        <td>'.$record['telefono'].'</td>
                                        <td class="text-center">
                                            <a class="btn btn-outline-primary btn-lg" href="fornitore.php?scelta=formModificaFornitore&amp;partitaIva='.urlencode($record['partita_iva']).'"><i class="bi bi-pencil-fill"></i></a>
                                            <form method="post" action="fornitore.php" class="d-inline" onsubmit="return confirm(\'Eliminare questo fornitore?\');">
                                                <input type="hidden" name="scelta" value="eliminaFornitore">
                                                <input type="hidden" name="partitaIva" value="'.$record['partita_iva'].'">
                                                <button type="submit" class="btn btn-outline-danger btn-lg"><i class="bi bi-trash2-fill"></i></button>
                                            </form>
                                        </td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun fornitore presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }

                    case "formNuovoFornitore":
                    case "formModificaFornitore":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $modifica = ($sc == "formModificaFornitore");
                        $record = array(
                            "partita_iva" => "",
                            "ragione_sociale" => "",
                            "indirizzo" => "",
                            "email" => "",
                            "telefono" => ""
                        );

                        if($modifica){
                            $partitaIva = $_REQUEST['partitaIva'];
                            $sql = "SELECT * FROM fornitore WHERE partita_iva=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("s", $partitaIva);
                            $stmt->execute();
                            $rs = $stmt->get_result();
                            $record = $rs->fetch_assoc();
                            $stmt->close();

                            if(!$record){
                                echo('<div class="alert alert-warning" role="alert"><h4>Fornitore non trovato!</h4></div>');
                                $db->close();
                                break;
                            }
                        }
                        ?>

                        <form method="post" action="fornitore.php">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputPartitaIva" class="form-label">Partita IVA</label>
                                        <input type="text" class="form-control" id="inputPartitaIva" name="inputPartitaIva"
                                               maxlength="16" value="<?php echo $record['partita_iva']; ?>"
                                               <?php echo $modifica ? 'readonly' : 'required'; ?>>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputRagioneSociale" class="form-label">Ragione sociale</label>
                                        <input type="text" class="form-control" id="inputRagioneSociale" name="inputRagioneSociale"
                                               maxlength="100" value="<?php echo $record['ragione_sociale']; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="inputIndirizzo" class="form-label">Indirizzo</label>
                                <input type="text" class="form-control" id="inputIndirizzo" name="inputIndirizzo"
                                       maxlength="200" value="<?php echo $record['indirizzo']; ?>" required>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="inputEmail" name="inputEmail"
                                               maxlength="100" value="<?php echo $record['email']; ?>" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputTelefono" class="form-label">Telefono</label>
                                        <input type="text" class="form-control" id="inputTelefono" name="inputTelefono"
                                               maxlength="15" value="<?php echo $record['telefono']; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="<?php echo $modifica ? 'modificaFornitore' : 'inserisciNuovoFornitore'; ?>">
                                    <button type="submit" class="btn btn-primary"><?php echo $modifica ? 'Salva modifiche' : 'Aggiungi fornitore'; ?></button>
                                </div>
                            </div>
                        </form>

                        <?php
                        $db->close();
                        break;
                    }

                    case "inserisciNuovoFornitore":{
                        $partitaIva = $_REQUEST['inputPartitaIva'];
                        $ragioneSociale = $_REQUEST['inputRagioneSociale'];
                        $indirizzo = $_REQUEST['inputIndirizzo'];
                        $email = $_REQUEST['inputEmail'];
                        $telefono = $_REQUEST['inputTelefono'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "INSERT INTO fornitore(partita_iva, ragione_sociale, indirizzo, email, telefono)
                                VALUES(?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sssss", $partitaIva, $ragioneSociale, $indirizzo, $email, $telefono);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo fornitore inserito correttamente</h3><h5>Verifica in Lista Fornitori</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo fornitore</h3></div>');
                        $stmt->close();
                        $db->close();
                        break;
                    }

                    case "modificaFornitore":{
                        $partitaIva = $_REQUEST['inputPartitaIva'];
                        $ragioneSociale = $_REQUEST['inputRagioneSociale'];
                        $indirizzo = $_REQUEST['inputIndirizzo'];
                        $email = $_REQUEST['inputEmail'];
                        $telefono = $_REQUEST['inputTelefono'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "UPDATE fornitore
                                SET ragione_sociale=?, indirizzo=?, email=?, telefono=?
                                WHERE partita_iva=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sssss", $ragioneSociale, $indirizzo, $email, $telefono, $partitaIva);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Fornitore modificato correttamente</h3><h5>Verifica in Lista Fornitori</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in modifica fornitore</h3></div>');
                        $stmt->close();
                        $db->close();
                        break;
                    }

                    case "eliminaFornitore":{
                        $partitaIva = $_REQUEST['partitaIva'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "DELETE FROM fornitore WHERE partita_iva=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("s", $partitaIva);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Fornitore cancellato</h3><h5>Verifica in Lista Fornitori</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione fornitore</h3></div>');
                        $stmt->close();
                        $db->close();
                        break;
                    }

                    default:{
                        echo('<div class="alert alert-warning" role="alert"><h4>Attenzione scelta non definita!</h4></div>');
                        break;
                    }
                }
            ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
