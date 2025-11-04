CREATE TABLE generos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    classificacao_indicativa VARCHAR(10),
    popularidade INT DEFAULT 0
);

CREATE TABLE filmes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    diretor VARCHAR(255),
    ano_lancamento INT,
    sinopse TEXT,
    genero_id INT, 
    FOREIGN KEY (genero_id) REFERENCES generos(id)
);

INSERT INTO generos (nome, descricao, classificacao_indicativa, popularidade) VALUES
('Ficção Científica', 'Filmes com elementos futuristas e tecnologia.', 'Livre', 10),
('Comédia', 'Filmes feitos para rir.', '12 anos', 20),
('Ação', 'Filmes com cenas de luta e perseguição.', '14 anos', 30),
('Drama', 'Filmes focados na parte emocional dos personagens.', '16 anos', 5);