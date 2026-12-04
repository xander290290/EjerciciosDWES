
BEGIN;
SET LOCAL client_encoding = 'UTF8';

CREATE TABLE IF NOT EXISTS generos (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre text NOT NULL UNIQUE CHECK (btrim(nombre) <> '')
);

CREATE TABLE IF NOT EXISTS autores (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre text NOT NULL UNIQUE CHECK (btrim(nombre) <> '')
);

CREATE TABLE IF NOT EXISTS libros (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    titulo text NOT NULL UNIQUE CHECK (btrim(titulo) <> ''),
    autor_id integer NOT NULL REFERENCES autores (id),
    genero_id integer NOT NULL REFERENCES generos (id),
    paginas integer NOT NULL CHECK (paginas > 0),
    disponible boolean NOT NULL DEFAULT true
);

CREATE TABLE IF NOT EXISTS prestamos (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    libro_id integer NOT NULL REFERENCES libros (id),
    lector text NOT NULL,
    fecha date NOT NULL DEFAULT current_date
);

INSERT INTO generos (nombre) VALUES ('narrativa'), ('ciencia')
ON CONFLICT (nombre) DO NOTHING;

INSERT INTO autores (nombre) VALUES ('Inés Ríos'), ('Tomás Vela')
ON CONFLICT (nombre) DO NOTHING;

INSERT INTO libros (titulo, autor_id, genero_id, paginas, disponible)
VALUES ('Faro del mar', 1, 1, 212, true),
       ('Átomos cotidianos', 2, 2, 148, true),
       ('La casa de las mareas', 1, 1, 330, false),
       ('Mapas del cielo', 2, 2, 175, true)
ON CONFLICT (titulo) DO NOTHING;

INSERT INTO prestamos (libro_id, lector)
SELECT 2, 'pepe@correo.com'
WHERE NOT EXISTS (SELECT 1 FROM prestamos WHERE libro_id = 2);

COMMIT;
