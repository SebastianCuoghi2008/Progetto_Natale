CREATE DATABASE IF NOT EXISTS magazzino;

CREATE TABLE IF NOT EXISTS articolo(
    codice VARCHAR(20) PRIMARY KEY,
    codice_oe VARCHAR(20) NOT NULL UNIQUE,
    prezzo_vendita DECIMAL(6,2),
    qta_disponibile SMALLINT,
    descrizione TEXT,
    scorta_minima SMALLINT,
    ripiano VARCHAR(20),
    scaffale VARCHAR(15),
    marca VARCHAR(50) NOT NULL,
    codice_cliente VARCHAR(20) NOT NULL,
    FOREIGN KEY(codice_cliente) REFERENCES cliente(codice)
);

CREATE TABLE IF NOT EXISTS fornitore(
    partita_iva VARCHAR(16) PRIMARY KEY,
    ragione_sociale VARCHAR(100),
    indirizzo VARCHAR(200) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telefono VARCHAR(15) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS cliente(
    codice VARCHAR(20) PRIMARY KEY,
    tipo_cliente VARCHAR(30) NOT NULL,
    telefono VARCHAR(15) NOT NULL UNIQUE,
    ragione_sociale VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    sconto_applicato INT NOT NULL,
    partita_iva VARCHAR(16) NOT NULL UNIQUE,
    indirizzo VARCHAR(200) NOT NULL,
    cf CHAR(16)
);


CREATE TABLE IF NOT EXISTS rifornisce(
    codice VARCHAR(20) NOT NULL,
    partita_iva VARCHAR(16) NOT NULL,
    prezzo_unitario DECIMAL(6,2),
    tempo_in_giorni SMALLINT,
    PRIMARY KEY(codice, partita_iva),
    FOREIGN KEY(codice) REFERENCES articolo(codice),
    FOREIGN KEY(partita_iva)  REFERENCES fornitore(partita_iva)
);



CREATE TABLE IF NOT EXISTS ordine(
    numero INT AUTO_INCREMENT PRIMARY KEY,
    data_emissione DATE NOT NULL,
    stato VARCHAR(50) NOT null,
    partita_iva VARCHAR(16) NOT NULL,
    FOREIGN KEY(partita_iva) REFERENCES fornitore(partita_iva)
);



CREATE TABLE IF NOT EXISTS contiene(
    numero INT NOT NULL,
    codice varchar(20) NOT NULL,
    quantita SMALLINT NOT NULL,
    prezzo_unitario DECIMAL(6,2),
    PRIMARY KEY(numero, codice),
    FOREIGN KEY(numero) REFERENCES ordine(numero),
    FOREIGN KEY(codice) REFERENCES articolo(codice)
);

