CREATE TABLE planetas (
    id     INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL
);

CREATE TABLE bases (
    id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre     VARCHAR(80) NOT NULL,
    planeta_id INTEGER NOT NULL REFERENCES planetas (id)
);

CREATE TABLE facciones (
    id     INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL
);

CREATE TABLE naves (
    id     INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL
);

CREATE TABLE personajes (
    id     INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL
);

CREATE TABLE expediciones (
    id           INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
    nombre       VARCHAR(80) NOT NULL,
    fecha_salida DATE NOT NULL,
    base_id      INTEGER NOT NULL,
    faccion_id   INTEGER NOT NULL,
    nave_id      INTEGER NOT NULL,
    CONSTRAINT fk_base FOREIGN KEY (base_id) REFERENCES bases (id),
    CONSTRAINT fk_faccion FOREIGN KEY (faccion_id) REFERENCES facciones (id),
    CONSTRAINT fk_nave FOREIGN KEY (nave_id) REFERENCES naves (id)
);

CREATE TABLE participaciones (
    expedicion_id INTEGER NOT NULL REFERENCES expediciones (id),
    personaje_id  INTEGER NOT NULL REFERENCES personajes (id),
    cometido      VARCHAR(100) NOT NULL,
    PRIMARY KEY (expedicion_id, personaje_id)
);
