DROP DATABASE IF EXISTS veillehub;
CREATE DATABASE veillehub;
USE veillehub;

CREATE TABLE formateurs(
    id int AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(20) not null,
    prenom VARCHAR(20) not null,
    Email VARCHAR(100) UNIQUE not null
);

CREATE TABLE sujets(
    id int AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) not null,
    categorie varchar(20) CHECK(categorie IN ('front','back','bdd', 'outils', 'soft_skills')),
    difficulte INT CHECK(difficulte>0 AND difficulte<=3),
    description_sujet TEXT,
    date_sujet date DEFAULT(CURRENT_date),
    formateurs_id INT NOT NULL,
    Foreign Key (formateurs_id) REFERENCES formateurs(id)
);

CREATE TABLE apprenants(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(20) NOT NULL,
    prenom VARCHAR(20) not null,
    email VARCHAR(100) unique not null,
    classe VARCHAR(30) DEFAULT('A1')    
);

CREATE TABLE presentations(
    id int AUTO_INCREMENT PRIMARY KEY,
    sujet_id int not null,
    apprenant_id int not null,
    date_presentation date not null,
    note int check(note>=0 AND note<=20),
    Feedback text,
    foreign key (sujet_id) references sujets(id),
    foreign key (apprenant_id) references apprenants(id)
);

show tables;