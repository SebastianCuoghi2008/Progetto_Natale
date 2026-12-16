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
                <a class="btn btn-outline-primary" href="ordine.php?scelta=listaOrdini" role="button">Lista Ordini</a>
                <a class="btn btn-outline-primary" href="ordine.php?scelta=formNuovoOrdine" role="button">Nuovo Ordine</a>
            </div>

            <div class="alert alert-primary"><h1>Gestione Ordini</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaOrdini":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT o.numero, o.data_emissione, o.stato,
                                       f.partita_iva, f.ragione_sociale
                                FROM ordine AS o, fornitore AS f
                                WHERE o.partita_iva=f.partita_iva";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Ordini presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">Numero</th>
                                    <th scope="col">Data emissione</th>
                                    <th scope="col">Stato</th>
                                    <th scope="col">Fornitore</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['numero'].'</th>
                                        <td>'.$record['data_emissione'].'</td>
                                        <td>'.$record['stato'].'</td>
                                        <td>'.$record['ragione_sociale'].'<br>'.$record['partita_iva'].'</td>
                                        <td class="text-center">
                                            <a class="btn btn-outline-primary btn-lg" href="ordine.php?scelta=formModificaOrdine&amp;numero='.$record['numero'].'"><i class="bi bi-pencil-fill"></i></a>
                                            <form method="post" action="ordine.php" class="d-inline" onsubmit="return confirm(\'Eliminare questo ordine?\');">
                                                <input type="hidden" name="scelta" value="eliminaOrdine">
                                                <input type="hidden" name="numero" value="'.$record['numero'].'">
                                                <button type="submit" class="btn btn-outline-danger btn-lg"><i class="bi bi-trash2-fill"></i></button>
                                            </form>
                                        </td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun ordine presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }

                    case "formNuovoOrdine":
                    case "formModificaOrdine":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $modifica = ($sc == "formModificaOrdine");
                        $record = array(
                            "numero" => "",
                            "data_emissione" => "",
                            "stato" => "",
                            "partita_iva" => ""
                        );

                        if($modifica){
                            $numero = $_REQUEST['numero'];
                            $sql = "SELECT * FROM ordine WHERE numero=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("i", $numero);
                            $stmt->execute();
                            $rs = $stmt->get_result();
                            $record = $rs->fetch_assoc();
                            $stmt->close();

                            if(!$record){
                                echo('<div class="alert alert-warning" role="alert"><h4>Ordine non trovato!</h4></div>');
                                $db->close();
                                break;
                            }
                        }
                        ?>

                        <form method="post" action="ordine.php">
                            <?php if($modifica){ ?>
                                <div class="mb-3">
                                    <label for="inputNumero" class="form-label">Numero</label>
                                    <input type="number" class="form-control" id="inputNumero" name="inputNumero"
                                           value="<?php echo $record['numero']; ?>" readonly>
                                </div>
                            <?php } ?>

                            <div class="mb-3">
                                <label for="inputDataEmissione" class="form-label">Data emissione</label>
                                <input type="date" class="form-control" id="inputDataEmissione" name="inputDataEmissione"
                                       value="<?php echo $record['data_emissione']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="inputStato" class="form-label">Stato</label>
                                <input type="text" class="form-control" id="inputStato" name="inputStato"
                                       maxlength="50" value="<?php echo $record['stato']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="inputPartitaIva" class="form-label">Fornitore</label>
                                <select class="form-select" id="inputPartitaIva" name="inputPartitaIva" aria-label="Selezione del fornitore" required>
                                    <option value="">Seleziona un fornitore</option>
                                    <?php
                                        $sql = "SELECT partita_iva, ragione_sociale
                                                FROM fornitore
                                                ORDER BY ragione_sociale";
                                        $rs = $db->query($sql);
                                        while($fornitore = $rs->fetch_assoc()){
                                            echo('<option value="'.$fornitore['partita_iva'].'"');
                                            if($record['partita_iva'] == $fornitore['partita_iva'])
                                                echo(' selected');
                                            echo('>'.$fornitore['ragione_sociale'].' - '.$fornitore['partita_iva'].'</option>');
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="<?php echo $modifica ? 'modificaOrdine' : 'inserisciNuovoOrdine'; ?>">
                                    <button type="submit" class="btn btn-primary"><?php echo $modifica ? 'Salva modifiche' : 'Aggiungi ordine'; ?></button>
                                </div>
                            </div>
                        </form>

                        <?php
                        $db->close();
                        break;
                    }

                    case "inserisciNuovoOrdine":{
                        $dataEmissione = $_REQUEST['inputDataEmissione'];
                        $stato = $_REQUEST['inputStato'];
                        $partitaIva = $_REQUEST['inputPartitaIva'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "INSERT INTO ordine(data_emissione, stato, partita_iva)
                                VALUES(?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sss", $dataEmissione, $stato, $partitaIva);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo ordine inserito correttamente</h3><h5>Verifica in Lista Ordini</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo ordine</h3></div>');
                        $stmt->close();
                        $db->close();
                        break;
                    }

                    case "modificaOrdine":{
                        $numero = $_REQUEST['inputNumero'];
                        $dataEmissione = $_REQUEST['inputDataEmissione'];
                        $stato = $_REQUEST['inputStato'];
                        $partitaIva = $_REQUEST['inputPartitaIva'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "UPDATE ordine
                                SET data_emissione=?, stato=?, partita_iva=?
                                WHERE numero=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sssi", $dataEmissione, $stato, $partitaIva, $numero);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Ordine modificato correttamente</h3><h5>Verifica in Lista Ordini</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in modifica ordine</h3></div>');
                        $stmt->close();
                        $db->close();
                        break;
                    }

                    case "eliminaOrdine":{
                        $numero = $_REQUEST['numero'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $db->begin_transaction();

                        $sqlContiene = "DELETE FROM contiene WHERE numero=?";
                        $stmtContiene = $db->prepare($sqlContiene);
                        $stmtContiene->bind_param("i", $numero);
                        $primaOperazione = $stmtContiene->execute();
                        $stmtContiene->close();

                        $sql = "DELETE FROM ordine WHERE numero=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $numero);
                        $secondaOperazione = $stmt->execute();
                        $stmt->close();

                        if($primaOperazione && $secondaOperazione){
                            $db->commit();
                            echo('<div class="alert alert-success text-center"><h3>Ordine cancellato</h3><h5>Verifica in Lista Ordini</h5></div>');
                        }
                        else{
                            $db->rollback();
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione ordine</h3></div>');
                        }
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
