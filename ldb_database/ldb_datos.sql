
USE ldb_db;

INSERT INTO ldb_albumes (ldb_nombre, ldb_artista, ldb_genero, ldb_portada) VALUES
('Infame', 'Babasónicos', 'Rock alternativo', 'ldb_assets/ldb_images/infame.jpg'),
('Jessico', 'Babasónicos', 'Rock alternativo', 'ldb_assets/ldb_images/jessico.jpg');

INSERT INTO ldb_canciones (ldb_titulo, ldb_album_id, ldb_duracion, ldb_archivo) VALUES
('Irresponsables', 1, '00:03:45', 'ldb_assets/ldb_audio/irresponsables.mp3'),
('Putita', 1, '00:03:20', 'ldb_assets/ldb_audio/putita.mp3'),
('Yegua', 1, '00:03:10', 'ldb_assets/ldb_audio/yegua.mp3'),
('Risa', 1, '00:03:00', 'ldb_assets/ldb_audio/risa.mp3'),
('Los Calientes', 2, '00:03:30', 'ldb_assets/ldb_audio/los_calientes.mp3'),
('El Loco', 2, '00:03:15', 'ldb_assets/ldb_audio/el_loco.mp3'),
('Deléctrico', 2, '00:03:25', 'ldb_assets/ldb_audio/delectrico.mp3'),
('Soy Rock', 2, '00:03:05', 'ldb_assets/ldb_audio/soy_rock.mp3'),
('Fizz', 2, '00:03:12', 'ldb_assets/ldb_audio/fizz.mp3'),
('La Fox', 2, '00:03:18', 'ldb_assets/ldb_audio/la_fox.mp3');
