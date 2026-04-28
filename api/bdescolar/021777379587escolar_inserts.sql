INSERT INTO `aluno`(`nomeAluno`, `telAluno`, `emailAluno`, `nascAluno`) 
VALUES ('Rovilson','912121212','rovs@rovs.com','20-04-2005'),
('Maria','(21) 99876-5432','marias@maria.com','24-05-2007'),
('João Silva', '(11) 91234-5678', 'joao@email.com', '08-08-2004');

INSERT INTO `disciplina`(`nomeDisciplina`) 
VALUES ('Dispositivos Móveis'),
('Banco de dados'),
('Engenharia de Software'),
('Cálculo'),
('Estruturas de dados'),
('Algoritimos e Estruturas de dados'),
('Gestão de Projetos');

INSERT INTO `professor`(`nomeProf`, `telProf`)
VALUES ('Carioca', '(61) 2729-7588'),
('Fabricio', '(28) 2680-3687'),
('Aline', '(83) 2414-2261'),
('Neiva', '(83) 2826-5261'),
('Jacinto Soldado', '(19) 3711-3226'),
('Maia', '(95) 2733-6031'),
('Rovilson','(87) 2556-6268');

INSERT INTO `discprof`(`idProf`, `idDisc`) VALUES 
(1, 2),
(2, 3),
(3, 7),
(4, 4),
(5, 5),
(6, 6),
(7, 1),
(4, 5),
(7, 1)
(5, 5), 
(5, 6);

