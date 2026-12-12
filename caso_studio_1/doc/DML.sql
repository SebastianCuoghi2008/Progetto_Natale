INSERT INTO fornitore(partita_iva, ragione_sociale, indirizzo, email, telefono)
VALUES ('01234567890', 'TechDistribuzione S.r.l.', 'via Emilia, 120, Bologna', 'ordini@techdistribuzione.it', '051123456'),
        ('02345678901', 'Informatica Nord S.p.A.', 'via Roma, 45, Milano', 'vendite@informaticanord.it', '02765432'),
        ('03456789012', 'Hardware italia S.r.l.', 'via Garibaldi, 8, Modena', 'info@hardwareitalia.it', '059345678');

INSERT INTO cliente(codice, tipo_cliente, telefono, ragione_sociale, email, sconto_applicato, partita_iva, indirizzo, cf)
VALUES ('CL001', 'Azienda', '051987654', 'Rossi Informatica S.r.l.', 'amministrazione@rossiinformatica.it', 10, '06789012345', 'via Indipendenza, 20, Bologna', NULL),
        ('CL002', 'Privato', '3331234567', 'Mirko Alessandrini', 'mirko.alessandrini@email.it', 0, '08901234567', 'via Roma, 5, Forlì', 'RSSMRA85M01A944X'),
        ('CL003', 'Azienda', '059223344', 'Scuola Media Marconi', 'segreteria@scuolamarconi.it', 15, '10123456789', 'via Marconi, 1, Modena', NULL);

INSERT INTO articolo(codice, codice_oe, prezzo_vendita, qta_disponibile, descrizione, scorta_minima, ripiano, scaffale, marca, codice_cliente)
VALUES ('ART001', 'OE-SSD-1001', 270.00, 25, 'SSD interno 1TB SATA ', 5, 'A1', 'S01', 'Samsung', 'CL001'),
        ('ART002', 'OE-RAM-2002', 110.00, 40, 'Memoria RAM DDR4 16GB 3200MHz', 10, 'A2', 'S01', 'Corsair', 'CL002'),
        ('ART003', 'OE-MOU-3003', 7200.00, 60, 'Scheda video RTX 5090', 15, 'B1', 'S02', 'NVIDIA', NULL),
        ('ART004', 'OE-MON-4004', 189.00, 12, 'Monitor 24 pollici Full HD IPS', 4, 'C1', 'S03', 'Dell', 'CL003'),
        ('ART005', 'OE-ROU-5005', 570.00, 20, 'processore Ryzen 9 9950x3d', 5, 'D1', 'S04', 'AMD', NULL);

INSERT INTO rifornisce(codice, partita_iva, prezzo_unitario, tempo_in_giorni)
VALUES ('ART001', '01234567890', 65.00, 3),
        ('ART002', '01234567890', 38.00, 3),
        ('ART003', '03456789012', 11.00, 4),
        ('ART004', '02345678901', 140.00, 6),
        ('ART005', '03456789012', 42.00, 3);

INSERT INTO ordine(data_emissione, stato, partita_iva)
VALUES ('2026-10-05', 'Consegnato', '01234567890'),
        ('2026-11-08', 'In transito', '03456789012'),
        ('2026-12-03', 'Inviato', '02345678901');

INSERT INTO contiene(numero, codice, quantita, prezzo_unitario)

VALUES (1, 'ART001', 20, 65.00),
        (1, 'ART002', 30, 38.00),
        (2, 'ART003', 50, 11.00),
        (2, 'ART005', 15, 42.00),
        (3, 'ART004', 10, 140.00);