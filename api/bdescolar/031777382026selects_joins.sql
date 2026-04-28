SELECT p.nomeProf, d.nomeDisciplina from discprof dip 
INNER JOIN professor p ON dip.idProf = p.idProf 
INNER JOIN disciplina d ON dip.idDisc = d.idDisc;


