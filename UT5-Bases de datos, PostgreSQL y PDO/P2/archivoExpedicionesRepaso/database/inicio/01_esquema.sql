CREATE TABLE planeta (
    id INTEGER GENERATED ALWAYS PRIMARY KEY,
    nombre VARCHAR(50)
);

CREATE TABLE facciones (
    id INTEGER PRIMARY KEY,
    nombre VARCHAR(50)
);

CREATE TABLE naves (
    id INTEGER PRIMARY KEY,
    nombre VARCHAR(50)
);

CREATE TABLE personajes (
    id INTEGER PRIMARY KEY,
    nombre VARCHAR(50)
);

CREATE TABLE bases (
    id INTEGER PRIMARY KEY,
    nombre VARCHAR(50),
    planeta_id REFERENCES planetas (id)
);

CREATE TABLE expediciones (
    id INTEGER PRIMARY KEY,
    nombre VARCHAR(50),
    fecha_salida DATE,
    base_id REFERENCES bases (id),
    faccion_id REFERENCES facciones (id),
    nave_id REFERENCES naves (id)
);

CREATE TABLE participaciones (
    expedicion_id REFERENCES expediciones (id),
    personaje_id REFERENCES personajes (id),
    cometido VARCHAR(80),
    PRIMARY KEY (expedicion_id, personaje_id)
);