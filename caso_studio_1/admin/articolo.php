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
                <a class="btn btn-outline-primary" href="articolo.php?scelta=listaArticoli" role="button">Lista Articoli</a>
                <a class="btn btn-outline-primary" href="articolo.php?scelta=formNuovoArticolo" role="button">Nuovo Articolo</a>
            </div>

            <div class="alert alert-primary"><h1>Gestione Articoli</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaArticoli":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT a.codice, a.codice_oe, a.prezzo_vendita, a.qta_disponibile,
                                       a.descrizione, a.scorta_minima, a.ripiano, a.scaffale,
                                       a.marca, c.ragione_sociale
                                FROM articolo AS a, cliente AS c
                                WHERE a.codice_cliente=c.codice";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Articoli presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">Codice</th>
                                    <th scope="col">Codice OE</th>
                                    <th scope="col">Descrizione</th>
                                    <th scope="col">Marca</th>
                                    <th scope="col">Prezzo</th>
                                    <th scope="col">Quantita</th>
                                    <th scope="col">Scorta minima</th>
                                    <th scope="col">Ubicazione</th>
                                    <th scope="col">Cliente</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['codice'].'</th>
                                        <td>'.$record['codice_oe'].'</td>
                                        <td>'.$record['descrizione'].'</td>
                                        <td>'.$record['marca'].'</td>
                                        <td>€ '.$record['prezzo_vendita'].'</td>
                                        <td>'.$record['qta_disponibile'].'</td>
                                        <td>'.$record['scorta_minima'].'</td>
                                        <td>'.$record['ripiano'].' - '.$record['scaffale'].'</td>
                                        <td>'.$record['ragione_sociale'].'</td>
                                        <td class="text-center">
                                            <a class="btn btn-outline-primary btn-lg" href="articolo.php?scelta=formModificaArticolo&amp;codice='.$record['codice'].'"><i class="bi bi-pencil-fill"></i></a>
                                            <form method="post" action="articolo.php" class="d-inline" onsubmit="return confirm(\'Eliminare questo articolo?\');">
                                                <input type="hidden" name="scelta" value="eliminaArticolo">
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
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun articolo presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }

                    case "formNuovoArticolo":
                    case "formModificaArticolo":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $modifica = ($sc == "formModificaArticolo");
                        $record = array(
                            "codice" => "",
                            "codice_oe" => "",
                            "prezzo_vendita" => "",
                            "qta_disponibile" => "",
                            "descrizione" => "",
                            "scorta_minima" => "",
                            "ripiano" => "",
                            "scaffale" => "",
                            "marca" => "",
                            "codice_cliente" => ""
                        );

                        if($modifica){
                            $codice = $_REQUEST['codice'];
                            $sql = "SELECT * FROM articolo WHERE codice=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("s", $codice);
                            $stmt->execute();
                            $rs = $stmt->get_result();
                            $record = $rs->fetch_assoc();
                            $stmt->close();

                            if(!$record){
                                echo('<div class="alert alert-warning" role="alert"><h4>Articolo non trovato!</h4></div>');
                                $db->close();
                                break;
                            }
                        }
                        ?>

                        <form method="post" action="articolo.php">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCodice" class="form-label">Codice articolo</label>
                                        <input type="text" class="form-control" id="inputCodice" name="inputCodice"
                                               maxlength="20" value="<?php echo $record['codice']; ?>"
                                               <?php echo $modifica ? 'readonly' : 'required'; ?>>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCodiceOE" class="form-label">Codice OE</label>
                                        <input type="text" class="form-control" id="inputCodiceOE" name="inputCodiceOE"
                                               maxlength="20" value="<?php echo $record['codice_oe']; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="inputDescrizione" class="form-label">Descrizione</label>
                                <textarea class="form-control" id="inputDescrizione" name="inputDescrizione" rows="3"><?php echo $record['descrizione']; ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputPrezzo" class="form-label">Prezzo di vendita</label>
                                        <input type="number" class="form-control" id="inputPrezzo" name="inputPrezzo"
                                               min="0" max="999999.99" step="0.01"
                                               value="<?php echo $record['prezzo_vendita']; ?>">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputQuantita" class="form-label">Quantita disponibile</label>
                                        <input type="number" class="form-control" id="inputQuantita" name="inputQuantita"
                                               min="0" value="<?php echo $record['qta_disponibile']; ?>">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputScorta" class="form-label">Scorta minima</label>
                                        <input type="number" class="form-control" id="inputScorta" name="inputScorta"
                                               min="0" value="<?php echo $record['scorta_minima']; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputRipiano" class="form-label">Ripiano</label>
                                        <input type="text" class="form-control" id="inputRipiano" name="inputRipiano"
                                               maxlength="20" value="<?php echo $record['ripiano']; ?>">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputScaffale" class="form-label">Scaffale</label>
                                        <input type="text" class="form-control" id="inputScaffale" name="inputScaffale"
                                               maxlength="15" value="<?php echo $record['scaffale']; ?>">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputMarca" class="form-label">Marca</label>
                                        <input type="text" class="form-control" id="inputMarca" name="inputMarca"
                                               maxlength="50" value="<?php echo $record['marca']; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="inputCliente" class="form-label">Cliente</label>
                                <select class="form-select" id="inputCliente" name="inputCliente" aria-label="Selezione del cliente" required>
                                    <?php
                                        $sql = "SELECT codice, ragione_sociale
                                                FROM cliente
                                                ORDER BY ragione_sociale";
                                        $rs = $db->query($sql);
                                        while($cliente = $rs->fetch_assoc()){
                                            echo('<option value="'.$cliente['codice'].'"');
                                            if($record['codice_cliente'] == $cliente['codice'])
                                                echo(' selected');
                                            echo('>'.$cliente['ragione_sociale'].'</option>');
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="<?php echo $modifica ? 'modificaArticolo' : 'inserisciNuovoArticolo'; ?>">
                                    <button type="submit" class="btn btn-primary"><?php echo $modifica ? 'Salva modifiche' : 'Aggiungi articolo'; ?></button>
                                </div>
                            </div>
                        </form>

                        <?php
                        $db->close();
                        break;
                    }

                    case "inserisciNuovoArticolo":{
                        $codice = $_REQUEST['inputCodice'];
                        $codiceOE = $_REQUEST['inputCodiceOE'];
                        $prezzo = $_REQUEST['inputPrezzo'];
                        $quantita = $_REQUEST['inputQuantita'];
                        $descrizione = $_REQUEST['inputDescrizione'];
                        $scorta = $_REQUEST['inputScorta'];
                        $ripiano = $_REQUEST['inputRipiano'];
                        $scaffale = $_REQUEST['inputScaffale'];
                        $marca = $_REQUEST['inputMarca'];
                        $codiceCliente = $_REQUEST['inputCliente'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "INSERT INTO articolo(codice, codice_oe, prezzo_vendita, qta_disponibile,
                                                     descrizione, scorta_minima, ripiano, scaffale,
                                                     marca, codice_cliente)
                                VALUES(?,?,?,?,?,?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ssdisissss", $codice, $codiceOE, $prezzo, $quantita, $descrizione,
                                          $scorta, $ripiano, $scaffale, $marca, $codiceCliente);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo articolo inserito correttamente</h3><h5>Verifica in Lista Articoli</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo articolo</h3></div>');
                        $stmt->close();
                        $db->close();
                        break;
                    }

                    case "modificaArticolo":{
                        $codice = $_REQUEST['inputCodice'];
                        $codiceOE = $_REQUEST['inputCodiceOE'];
                        $prezzo = $_REQUEST['inputPrezzo'];
                        $quantita = $_REQUEST['inputQuantita'];
                        $descrizione = $_REQUEST['inputDescrizione'];
                        $scorta = $_REQUEST['inputScorta'];
                        $ripiano = $_REQUEST['inputRipiano'];
                        $scaffale = $_REQUEST['inputScaffale'];
                        $marca = $_REQUEST['inputMarca'];
                        $codiceCliente = $_REQUEST['inputCliente'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "UPDATE articolo
                                SET codice_oe=?, prezzo_vendita=?, qta_disponibile=?, descrizione=?,
                                    scorta_minima=?, ripiano=?, scaffale=?, marca=?, codice_cliente=?
                                WHERE codice=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sdisisssss", $codiceOE, $prezzo, $quantita, $descrizione,
                                          $scorta, $ripiano, $scaffale, $marca, $codiceCliente, $codice);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Articolo modificato correttamente</h3><h5>Verifica in Lista Articoli</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in modifica articolo</h3></div>');
                        $stmt->close();
                        $db->close();
                        break;
                    }

                    case "eliminaArticolo":{
                        $codice = $_REQUEST['codice'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "DELETE FROM articolo WHERE codice=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("s", $codice);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Articolo cancellato</h3><h5>Verifica in Lista Articoli</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione articolo</h3></div>');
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
