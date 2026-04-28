CREATE DATABASE bdescolar;

USE bdescolar;

CREATE TABLE aluno(
    
    rm INT PRIMARY KEY AUTO_INCREMENT,
    nomeAluno VARCHAR(128),
    telAluno VARCHAR(32),
    emailAluno VARCHAR(128),
    nascAluno VARCHAR(32),
    created_at DATETIME DEFAULT NOW()
);

CREATE TABLE professor(
    idProf INT PRIMARY KEY AUTO_INCREMENT,
    nomeProf VARCHAR(128),
    telProf VARCHAR(32),
    created_at DATETIME DEFAULT NOW()
);

CREATE TABLE disciplina(
    idDisciplina INT PRIMARY KEY AUTO_INCREMENT,
    nomeDisciplina VARCHAR(128),
    created_at DATETIME DEFAULT NOW()
);

CREATE TABLE discprof(
    id INT PRIMARY KEY AUTO_INCREMENT,
    idProf INT,
    idDisc INT
);

ALTER TABLE `discprof` ADD `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `idDisc`;

ALTER TABLE discprof
ADD CONSTRAINT fkDisc
FOREIGN KEY (idDisc) REFERENCES disciplina(idDisciplina);

ALTER TABLE discprof
ADD CONSTRAINT fkProf
FOREIGN KEY (idProf) REFERENCES professor(idProf);
