DROP DATABASE IF EXISTS veillehub;
CREATE DATABASE veillehub;
SHOW DATABASES;
use veillehub;
create table formateur(
   id int AUTO_INCREMENT primary key,
  Nom varchar(100) not null,
  Email varchar(150) not null unique
);

CREATE Table sujets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  Titre VARCHAR(150) ,
  categorie ENUM('front','back','bdd','outils','soft_skills'),
  dificulte ENUM('1','2','3'),
  Description TEXT,
  date_creation DATE DEFAULT (current_date),
  formateur_id INT NOT NULL,
  FOREIGN KEY (formateur_id) REFERENCES formateur(id) 
);
ALTER table sujets 
add difficulte ENUM('1','2','3');
create Table apprenants (
  id int AUTO_INCREMENT primary key,
  Nom varchar(150),
  Email VARCHAR(150) not null unique,
  classe varchar(100) default 'A1'
);


 CREATE Table presentation (
  id int AUTO_INCREMENT primary key,
  apprenant_id int not null ,
  sujet_id int not null,
  date_presentation date not null,
  note int not null,
  feedback text,
  Foreign Key (apprenant_id) REFERENCES apprenants(id) ON DELETE CASCADE,
  Foreign Key (sujet_id) REFERENCES sujets(id)  
);
ALTER table presentation
add Foreign Key (sujet_id) REFERENCES sujets(id) on delete RESTRICT;
show CREATE Table presentation;




