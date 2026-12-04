CREATE TABLE planetas (
    id     INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre TEXT NOT NULL CHECK (char_length(btrim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE bases (
    id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre     TEXT NOT NULL CHECK (char_length(btrim(nombre)) BETWEEN 1 AND 80),
    planeta_id INTEGER NOT NULL REFERENCES planetas (id) ON DELETE RESTRICT
);

CREATE TABLE facciones (
    id     INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre TEXT NOT NULL CHECK (char_length(btrim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE naves (
    id     INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre TEXT NOT NULL CHECK (char_length(btrim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE personajes (
    id     INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre TEXT NOT NULL CHECK (char_length(btrim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE expediciones (
    id           INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre       TEXT NOT NULL CHECK (char_length(btrim(nombre)) BETWEEN 1 AND 80),
    fecha_salida DATE NOT NULL,
    base_id      INTEGER NOT NULL REFERENCES bases (id) ON DELETE RESTRICT,
    faccion_id   INTEGER NOT NULL REFERENCES facciones (id) ON DELETE RESTRICT,
    nave_id      INTEGER NOT NULL REFERENCES naves (id) ON DELETE RESTRICT
);

CREATE TABLE participaciones (
    expedicion_id INTEGER NOT NULL REFERENCES expediciones (id) ON DELETE RESTRICT,
    personaje_id  INTEGER NOT NULL REFERENCES personajes (id) ON DELETE RESTRICT,
    cometido      TEXT NOT NULL CHECK (char_length(btrim(cometido)) BETWEEN 1 AND 80),
    PRIMARY KEY (expedicion_id, personaje_id)
);
