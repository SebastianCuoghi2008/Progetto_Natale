CREATE TABLE IF NOT EXISTS  articolo(
    codice VARCHAR(20) PRIMARY KEY,
    codice_oe VARCHAR(20) not NULL UNIQUE,
    prezzo_vendita decimal(6,2),
    descrizione TEXT,
    scorta_minima SMALLINT,
    ripiano VARCHAR(20),
    scaffale VARCHAR(15),
    marca VARCHAR(50) NOT NULL,
    tipo VARCHAR(50) NOT NULL;
    FOREIGN KEY(tipo) REFERENCES categoria(tipo)
);

CREATE TABLE IF NOT EXISTS categoria(
    tipo VARCHAR(50) PRIMARY KEY,
    descrizione TEXT
);

CREATE TABLE IF NOT EXISTS fornitore(
    partita_iva VARCHAR(16) PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    telefono VARCHAR(15) NOT NULL UNIQUE,
    indirizzo VARCHAR(200) NOT NULL,
    regione_sociale VARCHAR(100), -- dopo vedo sepuo essere not null
);
CREATE TABLE IF NOT EXISTS ordine(
    numero int AUTO_INCREMENT PRIMARY KEY,
    data_emisione DATE NOT NULL,
    stato VARCHAR(50) NOT NULL,
    partita_iva VARCHAR(16) NOT NULL,
    FOREIGN KEY(partita_iva) REFERENCES fornitore(partita_iva)
    FOREIGN KEY(codice) REFERENCES articolo(codice)
);

CREATE TABLE IF NOT EXISTS rifornisce(
    codice VARCHAR(20) NOT NULL,
    partita_iva VARCHAR(16) NOT NULL,
    prezzo_unitario DECIMAL(6.2),--forse not nULL
    tempo_in_giorni SMALLINT, 
    FOREIGN KEY(partita_iva) REFERENCES fornitore(partita_iva)
    FOREIGN KEY(codice) REFERENCES articolo(codice)
);

CREATE TABLE IF NOT EXISTS cliente(
    codice VARCHAR(20) PRIMARY KEY,
    tipo_cliente VARCHAR(30) NOT NULL,
    telefono VARCHAR(15) NOT NULL UNIQUE,
    regione_sociale VARCHAR(25) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    sconto_appicato int NOT NULL;
    partita_iva VARCHAR(16) NOT NULL UNIQUE;
    indirizzo VARCHAR(200) NOT NULL,
    codice_fiscale CHAR(16)
);

CREATE TABLE IF NOT EXISTS fattura(
    numero_anno int AUTO_INCREMENT PRIMARY KEY,
    data_emisione DATE NOT NULL,
    FOREIGN KEY(codice) REFERENCES cliente(coidce)
    FOREIGN KEY(codice) REFERENCES articolo(codice)
)