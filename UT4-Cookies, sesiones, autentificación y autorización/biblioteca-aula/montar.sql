CREATE TABLE
    IF NOT EXISTS catalogo_aula (
        id integer PRIMARY KEY CHECK (id > 0),
        titulo text NOT NULL CHECK (trim (titulo) <> '')
    );

INSERT INTO
    catalogo_aula (id, titulo)
VALUES
    (1, 'Dune'),
    (2, 'El hobbit'),
    (3, 'IT');