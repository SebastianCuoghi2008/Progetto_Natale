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
                <a class="btn btn-outline-primary" href="cliente.php?scelta=listaClienti" role="button">Lista Clienti</a>
                <a class="btn btn-outline-primary" href="cliente.php?scelta=formNuovoCliente" role="button">Nuovo Cliente</a>
            </div>

            <div class="alert alert-primary"><h1>Gestione Clienti</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaClienti":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT codice, tipo_cliente, telefono, ragione_sociale, email,
                                       sconto_applicato, partita_iva, indirizzo, cf
                                FROM cliente";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Clienti presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">Codice</th>
                                    <th scope="col">Tipo</th>
                                    <th scope="col">Ragione sociale</th>
                                    <th scope="col">Telefono</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Sconto</th>
                                    <th scope="col">Partita IVA</th>
                                    <th scope="col">Indirizzo</th>
                                    <th scope="col">Codice fiscale</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['codice'].'</th>
                                        <td>'.$record['tipo_cliente'].'</td>
                                        <td>'.$record['ragione_sociale'].'</td>
                                        <td>'.$record['telefono'].'</td>
                                        <td>'.$record['email'].'</td>
                                        <td>'.$record['sconto_applicato'].'%</td>
                                        <td>'.$record['partita_iva'].'</td>
                                        <td>'.$record['indirizzo'].'</td>
                                        <td>'.$record['cf'].'</td>
                                        <td class="text-center">
                                            <a class="btn btn-outline-primary btn-lg" href="cliente.php?scelta=formModificaCliente&amp;codice='.urlencode($record['codice']).'"><i class="bi bi-pencil-fill"></i></a>
                                            <form method="post" action="cliente.php" class="d-inline" onsubmit="return confirm(\'Eliminare questo cliente?\');">
                                                <input type="hidden" name="scelta" value="eliminaCliente">
                                                <input type="hidden" name="codice" value="'.$record['codice'].'">
                                                <button type="submit" class="btn btn-outline-danger btn-lg"><i class="bi bi-trash2-fill"></i></button>
                                            </form>
                                        </td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun cliente presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }

                    case "formNuovoCliente":
                    case "formModificaCliente":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $modifica = ($sc == "formModificaCliente");
                        $record = array(
                            "codice" => "",
                            "tipo_cliente" => "",
                            "telefono" => "",
                            "ragione_sociale" => "",
                            "email" => "",
                            "sconto_applicato" => "",
                            "partita_iva" => "",
                            "indirizzo" => "",
                            "cf" => ""
                        );

                        if($modifica){
                            $codice = $_REQUEST['codice'];
                            $sql = "SELECT * FROM cliente WHERE codice=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("s", $codice);
                            $stmt->execute();
                            $rs = $stmt->get_result();
                            $record = $rs->fetch_assoc();
                            $stmt->close();

                            if(!$record){
                                echo('<div class="alert alert-warning" role="alert"><h4>Cliente non trovato!</h4></div>');
                                $db->close();
                                break;
                            }
                        }
                        ?>

                        <form method="post" action="cliente.php">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCodice" class="form-label">Codice cliente</label>
                                        <input type="text" class="form-control" id="inputCodice" name="inputCodice"
                                               maxlength="20" value="<?php echo $record['codice']; ?>"
                                               <?php echo $modifica ? 'readonly' : 'required'; ?>>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputTipoCliente" class="form-label">Tipo cliente</label>
                                        <input type="text" class="form-control" id="inputTipoCliente" name="inputTipoCliente"
                                               maxlength="30" value="<?php echo $record['tipo_cliente']; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputRagioneSociale" class="form-label">Ragione sociale</label>
                                        <input type="text" class="form-control" id="inputRagioneSociale" name="inputRagioneSociale"
                                               maxlength="100" value="<?php echo $record['ragione_sociale']; ?>" required>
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
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="inputEmail" name="inputEmail"
                                               maxlength="100" value="<?php echo $record['email']; ?>" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputSconto" class="form-label">Sconto applicato</label>
                                        <input type="number" class="form-control" id="inputSconto" name="inputSconto"
                                               min="0" value="<?php echo $record['sconto_applicato']; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputPartitaIva" class="form-label">Partita IVA</label>
                                        <input type="text" class="form-control" id="inputPartitaIva" name="inputPartitaIva"
                                               maxlength="16" value="<?php echo $record['partita_iva']; ?>" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCF" class="form-label">Codice fiscale</label>
                                        <input type="text" class="form-control" id="inputCF" name="inputCF"
                                               maxlength="16" value="<?php echo $record['cf']; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="inputIndirizzo" class="form-label">Indirizzo</label>
                                <input type="text" class="form-control" id="inputIndirizzo" name="inputIndirizzo"
                                       maxlength="200" value="<?php echo $record['indirizzo']; ?>" required>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="<?php echo $modifica ? 'modificaCliente' : 'inserisciNuovoCliente'; ?>">
                                    <button type="submit" class="btn btn-primary"><?php echo $modifica ? 'Salva modifiche' : 'Aggiungi cliente'; ?></button>
                                </div>
                            </div>
                        </form>

                        <?php
                        $db->close();
                        break;
                    }

                    case "inserisciNuovoCliente":{
                        $codice = $_REQUEST['inputCodice'];
                        $tipoCliente = $_REQUEST['inputTipoCliente'];
                        $telefono = $_REQUEST['inputTelefono'];
                        $ragioneSociale = $_REQUEST['inputRagioneSociale'];
                        $email = $_REQUEST['inputEmail'];
                        $sconto = $_REQUEST['inputSconto'];
                        $partitaIva = $_REQUEST['inputPartitaIva'];
                        $indirizzo = $_REQUEST['inputIndirizzo'];
                        $cf = $_REQUEST['inputCF'];
                        if($cf == "") $cf = null;

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "INSERT INTO cliente(codice, tipo_cliente, telefono, ragione_sociale,
                                                    email, sconto_applicato, partita_iva, indirizzo, cf)
                                VALUES(?,?,?,?,?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sssssisss", $codice, $tipoCliente, $telefono, $ragioneSociale,
                                          $email, $sconto, $partitaIva, $indirizzo, $cf);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo cliente inserito correttamente</h3><h5>Verifica in Lista Clienti</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo cliente</h3></div>');
                        $stmt->close();
                        $db->close();
                        break;
                    }

                    case "modificaCliente":{
                        $codice = $_REQUEST['inputCodice'];
                        $tipoCliente = $_REQUEST['inputTipoCliente'];
                        $telefono = $_REQUEST['inputTelefono'];
                        $ragioneSociale = $_REQUEST['inputRagioneSociale'];
                        $email = $_REQUEST['inputEmail'];
                        $sconto = $_REQUEST['inputSconto'];
                        $partitaIva = $_REQUEST['inputPartitaIva'];
                        $indirizzo = $_REQUEST['inputIndirizzo'];
                        $cf = $_REQUEST['inputCF'];
                        if($cf == "") $cf = null;

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "UPDATE cliente
                                SET tipo_cliente=?, telefono=?, ragione_sociale=?, email=?,
                                    sconto_applicato=?, partita_iva=?, indirizzo=?, cf=?
                                WHERE codice=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ssssissss", $tipoCliente, $telefono, $ragioneSociale, $email,
                                          $sconto, $partitaIva, $indirizzo, $cf, $codice);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Cliente modificato correttamente</h3><h5>Verifica in Lista Clienti</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in modifica cliente</h3></div>');
                        $stmt->close();
                        $db->close();
                        break;
                    }

                    case "eliminaCliente":{
                        $codice = $_REQUEST['codice'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "DELETE FROM cliente WHERE codice=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("s", $codice);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Cliente cancellato</h3><h5>Verifica in Lista Clienti</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione cliente</h3></div>');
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
