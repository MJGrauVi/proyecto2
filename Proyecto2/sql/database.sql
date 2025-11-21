/*CREATE USER 'mariajose'@'%' IDENTIFIED BY 'gra200371';
GRANT ALL PRIVILEGES ON *.* TO 'mariajose'@'%' WITH GRANT OPTION; FLUSH PRIVILEGES;
*/
CREATE DATABASE IF NOT EXISTS proyecto2;
USE proyecto2;

CREATE TABLE libros (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        titulo VARCHAR(255),
                        autor VARCHAR(255),
                        precio DECIMAL(10,2)
);


/*drop table if exists user;

create table user(
                     uuid varchar(60),
                     username varchar(30),
                     password varchar (255),
                     email varchar (255),
                     edad integer,
                     tipo enum ('NORMAL', 'ANUNCIOS', 'ADMIN')
);

alter table user add constraint pk_user primary key (uuid);
alter table user add constraint uk_user unique (username);
alter table user add constraint uk_user_email unique (email);
*/
/*alter table user add_constraint ck_user_tipo_usuario check (tipousuario in('ADMIN', 'NORMAL', 'ANUNCIOS'));*/